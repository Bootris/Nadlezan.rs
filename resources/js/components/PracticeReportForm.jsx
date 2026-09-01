import { useState } from 'react';

const OUTCOMES = [
    { value: 'uputili_dalje', label: 'Uputili me na drugu instituciju' },
    { value: 'odbili', label: 'Odbili nadležnost' },
    { value: 'bez_odgovora', label: 'Bez odgovora' },
    { value: 'resili', label: 'Rešili problem' },
];

const emptyStep = () => ({ institution_name: '', outcome: 'uputili_dalje', note: '' });

/**
 * "Nadležnost iz prakse" submission: the citizen describes the chain of
 * institutions they were bounced between, attaches evidence, and the report
 * goes into moderation. Approved reports are shown publicly and feed the
 * certainty score.
 */
export default function PracticeReportForm({ objectType, lookupId, address }) {
    const [steps, setSteps] = useState([emptyStep()]);
    const [description, setDescription] = useState('');
    const [reporterName, setReporterName] = useState('');
    const [reporterContact, setReporterContact] = useState('');
    const [files, setFiles] = useState([]);
    const [state, setState] = useState('idle'); // idle | sending | sent | error
    const [error, setError] = useState(null);

    const setStep = (index, field, value) =>
        setSteps((prev) => prev.map((s, i) => (i === index ? { ...s, [field]: value } : s)));

    const submit = async (e) => {
        e.preventDefault();
        setState('sending');
        setError(null);

        const form = new FormData();
        form.append('object_type_slug', objectType.slug);
        if (lookupId) form.append('lookup_id', lookupId);
        if (address) form.append('address', address);
        form.append('description', description);
        form.append(
            'steps',
            JSON.stringify(steps.filter((s) => s.institution_name.trim() !== '')),
        );
        if (reporterName) form.append('reporter_name', reporterName);
        if (reporterContact) form.append('reporter_contact', reporterContact);
        files.slice(0, 5).forEach((file) => form.append('evidence[]', file));

        try {
            await window.axios.post('/api/practice-reports', form);
            setState('sent');
        } catch (err) {
            const messages = err.response?.data?.errors;
            setError(
                messages ? Object.values(messages).flat()[0] : 'Slanje nije uspelo — probaj ponovo.',
            );
            setState('error');
        }
    };

    if (state === 'sent') {
        return (
            <p className="rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                🙏 Hvala! Prijava je primljena i čeka proveru. Kad je odobrimo, postaje deo baze
                „nadležnost iz prakse" i pomaže sledećem građaninu sa istim problemom.
            </p>
        );
    }

    return (
        <form onSubmit={submit} className="space-y-4 text-sm">
            <p className="text-tinta/70">
                Zvao/la si, pa su te prebacivali od šaltera do šaltera? Upiši ceo lanac — ko te je
                gde poslao i ko je na kraju rešio. Uz dokaz (mejl, broj predmeta, fotografija), tvoje
                iskustvo postaje <span className="font-semibold">nadležnost iz prakse</span> u našoj bazi.
            </p>

            <div className="space-y-2">
                <p className="font-semibold">Koraci — redom kako se dešavalo:</p>
                {steps.map((step, i) => (
                    <div key={i} className="flex flex-wrap items-center gap-2 rounded-lg border border-tinta/15 p-2">
                        <span className="font-mono text-xs text-tinta/50">{i + 1}.</span>
                        <input
                            type="text"
                            value={step.institution_name}
                            onChange={(e) => setStep(i, 'institution_name', e.target.value)}
                            placeholder="Institucija (npr. JKP Mediana)"
                            className="min-w-40 flex-1 rounded border border-tinta/20 px-2 py-1.5"
                            required={i === 0}
                        />
                        <select
                            value={step.outcome}
                            onChange={(e) => setStep(i, 'outcome', e.target.value)}
                            className="rounded border border-tinta/20 px-2 py-1.5"
                        >
                            {OUTCOMES.map((o) => (
                                <option key={o.value} value={o.value}>
                                    {o.label}
                                </option>
                            ))}
                        </select>
                        {steps.length > 1 && (
                            <button
                                type="button"
                                onClick={() => setSteps((prev) => prev.filter((_, j) => j !== i))}
                                className="px-1 text-tinta/50 hover:text-red-600"
                                aria-label={`Ukloni korak ${i + 1}`}
                            >
                                ✕
                            </button>
                        )}
                    </div>
                ))}
                {steps.length < 10 && (
                    <button
                        type="button"
                        onClick={() => setSteps((prev) => [...prev, emptyStep()])}
                        className="rounded-lg border border-dashed border-tinta/30 px-3 py-1.5 text-tinta/70 hover:bg-tinta/5"
                    >
                        + Dodaj korak
                    </button>
                )}
            </div>

            <label className="block">
                <span className="font-semibold">Šta se tačno desilo?</span>
                <textarea
                    value={description}
                    onChange={(e) => setDescription(e.target.value)}
                    rows={3}
                    minLength={20}
                    required
                    placeholder="Npr: Prijavio sam polomljenu klupu Gorici, rekli su da nisu nadležni i da zovem Medianu. Mediana je izašla za tri dana i zamenila dasku. Imam broj predmeta i mejl."
                    className="mt-1 w-full rounded border border-tinta/20 px-2 py-1.5"
                />
            </label>

            <label className="block">
                <span className="font-semibold">Dokazi</span>{' '}
                <span className="text-tinta/60">(mejl, screenshot, broj predmeta, fotografija — do 5 fajlova)</span>
                <input
                    type="file"
                    multiple
                    accept="image/*,.pdf"
                    onChange={(e) => setFiles(Array.from(e.target.files ?? []))}
                    className="mt-1 block w-full text-xs"
                />
            </label>

            <div className="grid gap-2 sm:grid-cols-2">
                <input
                    type="text"
                    value={reporterName}
                    onChange={(e) => setReporterName(e.target.value)}
                    placeholder="Ime (opciono, ne objavljuje se)"
                    className="rounded border border-tinta/20 px-2 py-1.5"
                />
                <input
                    type="text"
                    value={reporterContact}
                    onChange={(e) => setReporterContact(e.target.value)}
                    placeholder="Kontakt (opciono, samo za proveru)"
                    className="rounded border border-tinta/20 px-2 py-1.5"
                />
            </div>

            {error && <p className="text-sm text-red-700">{error}</p>}

            <button
                type="submit"
                disabled={state === 'sending'}
                className="rounded-lg bg-tinta px-4 py-2 font-semibold text-papir hover:opacity-90 disabled:opacity-50"
            >
                {state === 'sending' ? 'Šaljem…' : '📨 Pošalji iskustvo'}
            </button>
        </form>
    );
}
