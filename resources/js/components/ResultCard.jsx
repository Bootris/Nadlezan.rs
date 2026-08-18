import { useState } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import ConfidenceBadge from './ConfidenceBadge';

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
                <div className="pt-1">
                    <ConfidenceBadge confidence={result.confidence} label={result.confidence_label} />
                </div>
                {result.used_ai && result.ai_reasoning && (
                    <p className="rounded bg-tinta/5 px-3 py-2 text-xs italic text-tinta/70">
                        🤖 {result.ai_reasoning}
                    </p>
                )}
            </div>

            {(contact.phone || contact.email || contact.report_url) ? (
                <div className="mt-5 flex flex-wrap gap-2">
                    {contact.phone && (
                        <a href={`tel:${contact.phone}`} className="rounded-lg bg-tinta px-4 py-2 text-sm font-semibold text-papir hover:opacity-90">
                            📞 Pozovi
                        </a>
                    )}
                    {contact.email && (
                        <a href={`mailto:${contact.email}`} className="rounded-lg bg-tinta px-4 py-2 text-sm font-semibold text-papir hover:opacity-90">
                            ✉️ Piši
                        </a>
                    )}
                    {contact.report_url && (
                        <a href={contact.report_url} target="_blank" rel="noopener noreferrer" className="rounded-lg bg-cinnabar px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                            📝 Prijavi problem
                        </a>
                    )}
                </div>
            ) : (
                <p className="mt-5 text-xs text-tinta/60">
                    Kontakte ove institucije još proveravamo — dodajemo ih čim budu potvrđeni.
                </p>
            )}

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
