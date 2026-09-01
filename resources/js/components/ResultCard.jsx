import { useState } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import ConfidenceBadge from './ConfidenceBadge';
import PracticeReportForm from './PracticeReportForm';

const OUTCOME_LABELS = {
    resili: '✓ rešili',
    uputili_dalje: '→ uputili dalje',
    odbili: '✗ odbili nadležnost',
    bez_odgovora: '… bez odgovora',
};

export default function ResultCard({ result, onReset, photoPreview }) {
    const [feedback, setFeedback] = useState(null);
    const [shared, setShared] = useState(false);
    const reducedMotion = useReducedMotion();

    const sendFeedback = async (value) => {
        setFeedback(value);
        try {
            await window.axios.post(`/api/lookups/${result.lookup_id}/feedback`, { feedback: value });
        } catch {
            // feedback is best-effort
        }
    };

    const share = async () => {
        const where = result.address ? ` (${result.address})` : '';
        const text = `🎡 Točak kaže: za "${result.object_type.name_sr}"${where} nadležan je ${result.institution.name}. Proveri i ti na nadlezan.rs`;
        try {
            if (navigator.share) {
                await navigator.share({ text, url: window.location.origin });
            } else {
                await navigator.clipboard.writeText(text);
                setShared(true);
                setTimeout(() => setShared(false), 2500);
            }
        } catch {
            // user closed the share sheet
        }
    };

    const { institution, contact } = result;
    const legalNorms = result.legal_norms ?? [];
    const practiceReports = result.practice_reports ?? [];

    // One-click complaint mail: recipient, subject and a polite body are prefilled.
    const mailtoHref = () => {
        const subject = `Prijava: ${result.object_type.name_sr}${result.address ? ` — ${result.address}` : ''}`;
        const body = [
            'Poštovani,',
            '',
            `Prijavljujem sledeći problem: ${result.object_type.name_sr.toLowerCase()}.`,
            `Lokacija: ${result.address ?? '(upišite adresu ili opis lokacije)'}`,
            'Opis problema: ',
            '',
            'Ukoliko imam, fotografiju problema šaljem u prilogu.',
            '',
            'Molim vas za povratnu informaciju o postupanju po ovoj prijavi.',
            '',
            'S poštovanjem,',
        ].join('\n');

        return `mailto:${contact.email}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    };

    return (
        <motion.div
            initial={reducedMotion ? { opacity: 0 } : { opacity: 0, y: 44, rotate: -0.6 }}
            animate={{ opacity: 1, y: 0, rotate: 0 }}
            transition={{ duration: 0.5, ease: 'easeOut' }}
            className="papir papir-receipt relative mx-auto w-full max-w-xl rounded-b-lg p-6 sm:p-8"
        >
            {/* the stamp thunks in after the paper settles */}
            <motion.div
                className="pecat absolute -right-3 -top-6 sm:-right-6"
                initial={reducedMotion ? { opacity: 0.85, rotate: -12 } : { opacity: 0, scale: 2.4, rotate: 10 }}
                animate={{ opacity: 0.85, scale: 1, rotate: -12 }}
                transition={
                    reducedMotion
                        ? { duration: 0 }
                        : { delay: 0.4, type: 'spring', stiffness: 380, damping: 19 }
                }
            >
                <span>
                    NADLEŽAN
                    <br />
                    ✦ nadlezan.rs ✦
                </span>
            </motion.div>

            <p className="font-mono text-xs uppercase tracking-widest text-tinta/60">
                Rešenje br. {result.lookup_id}/{new Date().getFullYear()}
                {result.zone ? ` · ${result.zone}` : ''}
            </p>

            <h2 className="mt-4 font-display text-sm font-semibold uppercase tracking-widest text-tinta/70">
                Nadležan je:
            </h2>
            <p className="font-display text-3xl font-extrabold leading-tight text-tinta sm:text-4xl">
                {institution.name}
            </p>
            <p className="mt-1 text-sm text-tinta/70">{institution.type_label}</p>

            {typeof result.certainty === 'number' && (
                <div className="mt-3">
                    <div className="flex items-center justify-between text-xs text-tinta/70">
                        <span>Procena sigurnosti</span>
                        <span className="font-mono font-semibold text-tinta">~{result.certainty}%</span>
                    </div>
                    <div
                        className="mt-1 h-1.5 overflow-hidden rounded-full bg-tinta/10"
                        role="meter"
                        aria-valuenow={result.certainty}
                        aria-valuemin={0}
                        aria-valuemax={100}
                        aria-label="Procena sigurnosti odgovora"
                    >
                        <div
                            className={`h-full rounded-full ${
                                result.certainty >= 80
                                    ? 'bg-emerald-500'
                                    : result.certainty >= 60
                                      ? 'bg-sky-500'
                                      : 'bg-amber-500'
                            }`}
                            style={{ width: `${result.certainty}%` }}
                        />
                    </div>
                </div>
            )}

            {result.views_disagree && result.legal_says && result.practice_says && (
                <div className="mt-4 rounded-xl border-2 border-dashed border-amber-400 bg-amber-50 p-3 text-sm">
                    <p className="font-semibold">⚠️ Zakon i praksa se ovde ne slažu — proveri oba broja:</p>
                    <div className="mt-2 grid gap-2 sm:grid-cols-2">
                        <div className="rounded-lg bg-white/70 p-2.5">
                            <p className="text-xs font-semibold uppercase tracking-wide text-tinta/60">
                                📘 Propis kaže
                            </p>
                            <p className="font-semibold">{result.legal_says.institution.short_name}</p>
                            {result.legal_says.basis && (
                                <p className="mt-1 text-xs text-tinta/70">{result.legal_says.basis}</p>
                            )}
                            {result.legal_says.phone && (
                                <a href={`tel:${result.legal_says.phone}`} className="mt-1 inline-block font-mono text-xs text-sky-700 underline">
                                    📞 {result.legal_says.phone}
                                </a>
                            )}
                        </div>
                        <div className="rounded-lg bg-white/70 p-2.5">
                            <p className="text-xs font-semibold uppercase tracking-wide text-tinta/60">
                                🔧 Praksa je pokazala
                            </p>
                            <p className="font-semibold">{result.practice_says.institution.short_name}</p>
                            {result.practice_says.basis && (
                                <p className="mt-1 text-xs text-tinta/70">{result.practice_says.basis}</p>
                            )}
                            {result.practice_says.phone && (
                                <a href={`tel:${result.practice_says.phone}`} className="mt-1 inline-block font-mono text-xs text-sky-700 underline">
                                    📞 {result.practice_says.phone}
                                </a>
                            )}
                        </div>
                    </div>
                    <p className="mt-2 text-xs text-tinta/70">
                        Zabeleži ko te je gde poslao i javi nam kroz „Prijavi svoje iskustvo" ispod — tako se baza ispravlja.
                    </p>
                </div>
            )}

            <div className="mt-5 space-y-2.5 border-t border-tinta/15 pt-4 text-sm">
                <div className="flex items-start justify-between gap-3">
                    <div className="space-y-1">
                        <p>
                            <span className="font-semibold">Predmet:</span> {result.object_type.icon}{' '}
                            {result.object_type.name_sr}
                        </p>
                        {result.address && (
                            <p>
                                <span className="font-semibold">Adresa:</span> 📍 {result.address}
                            </p>
                        )}
                    </div>
                    {photoPreview && (
                        <img
                            src={photoPreview}
                            alt="Fotografija prijavljenog objekta"
                            className="h-20 w-20 shrink-0 rotate-2 rounded border-4 border-white object-cover shadow-md"
                        />
                    )}
                </div>

                {result.rule_hint && (
                    <p className="text-tinta/80">
                        <span className="font-semibold">{institution.short_name || institution.name}</span> —{' '}
                        {result.rule_hint.toLowerCase()}.
                    </p>
                )}

                <p>
                    <span className="font-semibold">Pravni osnov:</span>{' '}
                    {result.legal_basis ?? 'u postupku utvrđivanja'}
                </p>
                {result.practice_basis && (
                    <p>
                        <span className="font-semibold">Iz prakse:</span> {result.practice_basis}
                    </p>
                )}
                {legalNorms.length > 0 ? (
                    <details>
                        <summary className="cursor-pointer select-none font-mono text-xs text-sky-800 underline decoration-dotted">
                            § Propisi ({legalNorms.length}) — prikaži
                        </summary>
                        <ul className="mt-2 space-y-2.5 border-l-2 border-tinta/15 pl-3">
                            {legalNorms.map((norm, i) => (
                                <li key={i} className="text-xs">
                                    <p>
                                        <span className="font-semibold">{norm.type_label}:</span> {norm.name}
                                        {norm.article ? `, ${norm.article}` : ''}
                                    </p>
                                    {norm.gazette_ref && (
                                        <p className="font-mono text-tinta/70">{norm.gazette_ref}</p>
                                    )}
                                    {norm.excerpt && <p className="italic text-tinta/70">{norm.excerpt}</p>}
                                    {norm.note && <p className="text-tinta/70">{norm.note}</p>}
                                    {norm.url && (
                                        <a
                                            href={norm.url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="font-mono text-sky-700 underline"
                                        >
                                            → izvor (akt)
                                        </a>
                                    )}
                                </li>
                            ))}
                        </ul>
                    </details>
                ) : (
                    <>
                        {result.legal_source_ref && (
                            <p className="font-mono text-xs text-tinta/80">{result.legal_source_ref}</p>
                        )}
                        {result.legal_source_url && (
                            <a
                                href={result.legal_source_url}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="inline-block font-mono text-xs text-sky-700 underline"
                            >
                                → izvor (akt)
                            </a>
                        )}
                    </>
                )}
                {practiceReports.length > 0 && (
                    <details>
                        <summary className="cursor-pointer select-none font-mono text-xs text-sky-800 underline decoration-dotted">
                            🧾 Iskustva građana ({practiceReports.length}) — prikaži
                        </summary>
                        <ul className="mt-2 space-y-3 border-l-2 border-tinta/15 pl-3">
                            {practiceReports.map((report, i) => (
                                <li key={i} className="text-xs">
                                    <p className="font-mono text-tinta/60">
                                        {report.date}
                                        {report.address ? ` · ${report.address}` : ''}
                                        {report.has_evidence ? ' · sa dokazom' : ''}
                                    </p>
                                    {report.steps.length > 0 && (
                                        <p className="mt-0.5">
                                            {report.steps.map((step, j) => (
                                                <span key={j}>
                                                    {j > 0 && ' → '}
                                                    <span className="font-semibold">{step.institution_name}</span>{' '}
                                                    <span className="text-tinta/70">
                                                        ({OUTCOME_LABELS[step.outcome] ?? step.outcome})
                                                    </span>
                                                </span>
                                            ))}
                                        </p>
                                    )}
                                    <p className="mt-0.5 italic text-tinta/70">{report.description}</p>
                                    {report.resolved_by && (
                                        <p className="mt-0.5">
                                            Na kraju rešio: <span className="font-semibold">{report.resolved_by}</span>
                                        </p>
                                    )}
                                </li>
                            ))}
                        </ul>
                    </details>
                )}
                <div className="pt-1">
                    <ConfidenceBadge confidence={result.confidence} label={result.confidence_label} />
                </div>
                {result.used_ai && result.ai_reasoning && (
                    <p className="rounded bg-tinta/5 px-3 py-2 text-xs italic text-tinta/70">
                        🤖 {result.ai_reasoning}
                    </p>
                )}
            </div>

            {(contact.phone || contact.email || contact.report_url || contact.director_name) ? (
                <div className="mt-5 space-y-3">
                    {(contact.director_name || contact.contacts_checked_at) && (
                        <p className="text-xs text-tinta/70">
                            {contact.director_name && (
                                <>
                                    Na čelu:{' '}
                                    <span className="font-semibold">{contact.director_name}</span>
                                    {contact.director_title ? ` (${contact.director_title})` : ''}
                                </>
                            )}
                            {contact.director_name && contact.contacts_checked_at ? ' · ' : ''}
                            {contact.contacts_checked_at && `kontakt proveren ${contact.contacts_checked_at}`}
                        </p>
                    )}
                    <div className="flex flex-wrap gap-2">
                        {contact.email && (
                            <a href={mailtoHref()} className="rounded-lg bg-cinnabar px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                                ✉️ Pošalji mail
                            </a>
                        )}
                        {contact.phone && (
                            <a href={`tel:${contact.phone}`} className="rounded-lg bg-tinta px-4 py-2 text-sm font-semibold text-papir hover:opacity-90">
                                📞 Pozovi
                            </a>
                        )}
                        {contact.report_url && (
                            <a href={contact.report_url} target="_blank" rel="noopener noreferrer" className="rounded-lg bg-tinta px-4 py-2 text-sm font-semibold text-papir hover:opacity-90">
                                📝 Prijavi online
                            </a>
                        )}
                    </div>
                </div>
            ) : (
                <p className="mt-5 text-xs text-tinta/60">
                    Kontakte ove institucije još proveravamo — dodajemo ih čim budu potvrđeni.
                </p>
            )}

            <details className="mt-5 rounded-xl border border-tinta/15 p-3">
                <summary className="cursor-pointer select-none text-sm font-semibold">
                    🧾 Prijavi svoje iskustvo — napuni bazu praksom
                </summary>
                <div className="mt-3">
                    <PracticeReportForm
                        objectType={result.object_type}
                        lookupId={result.lookup_id}
                        address={result.address}
                    />
                </div>
            </details>

            <div className="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-tinta/15 pt-4">
                <div className="flex items-center gap-2 text-sm">
                    {feedback ? (
                        <span className="text-tinta/70">Hvala! Ovo pomaže da baza bude tačnija. 🙏</span>
                    ) : (
                        <>
                            <span className="text-tinta/70">Da li je ovo tačno?</span>
                            <button
                                type="button"
                                onClick={() => sendFeedback('correct')}
                                className="rounded-lg border border-tinta/20 px-3 py-1.5 hover:bg-emerald-100"
                                aria-label="Odgovor je tačan"
                            >
                                👍
                            </button>
                            <button
                                type="button"
                                onClick={() => sendFeedback('wrong')}
                                className="rounded-lg border border-tinta/20 px-3 py-1.5 hover:bg-red-100"
                                aria-label="Odgovor je pogrešan"
                            >
                                👎
                            </button>
                        </>
                    )}
                </div>
                <div className="flex gap-2">
                    <button
                        type="button"
                        onClick={share}
                        className="rounded-lg border border-tinta/20 px-3 py-1.5 text-sm font-medium hover:bg-tinta/5"
                    >
                        {shared ? 'Kopirano ✓' : '📣 Podeli'}
                    </button>
                    <button
                        type="button"
                        onClick={onReset}
                        className="rounded-lg border border-tinta/20 px-3 py-1.5 text-sm font-medium hover:bg-tinta/5"
                    >
                        ↺ Novi upit
                    </button>
                </div>
            </div>
        </motion.div>
    );
}
