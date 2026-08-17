const STYLES = {
    verified_legal: { cls: 'bg-emerald-100 text-emerald-800 border-emerald-300', icon: '✓' },
    verified_practice: { cls: 'bg-sky-100 text-sky-800 border-sky-300', icon: '◆' },
    unverified: { cls: 'bg-amber-100 text-amber-900 border-amber-300', icon: '⚠' },
};

export default function ConfidenceBadge({ confidence, label }) {
    const style = STYLES[confidence] ?? STYLES.unverified;
    return (
        <span
            className={`inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold ${style.cls}`}
        >
            <span aria-hidden="true">{style.icon}</span>
            {label}
        </span>
    );
}
