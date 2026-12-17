// "MVP Project" signature: the studio that built Nadležan. Quiet on purpose
// (small, half opacity, inherits the footer color); a link only once
// VITE_MVP_PROJECT_URL is set, with ?ref= so the portfolio knows the source.
const STUDIO_URL = import.meta.env.VITE_MVP_PROJECT_URL || '';

export default function StudioMark({ className = '' }) {
    const classes = `group inline-flex items-center gap-1.5 text-[11px] tracking-wide opacity-50 transition-opacity duration-300 hover:opacity-100 focus-visible:opacity-100 ${className}`;
    const body = (
        <>
            <svg viewBox="0 0 16 16" width="11" height="11" fill="currentColor" aria-hidden="true" className="shrink-0">
                <rect x="1" y="9" width="4" height="6" rx="1" />
                <rect x="6" y="5" width="4" height="10" rx="1" className="transition-transform duration-300 group-hover:-translate-y-px" />
                <rect x="11" y="1" width="4" height="14" rx="1" className="transition-transform duration-300 group-hover:-translate-y-0.5" />
            </svg>
            <span>
                Izrada: <span className="font-semibold">MVP Project</span>
            </span>
        </>
    );

    if (!STUDIO_URL) return <span className={classes}>{body}</span>;

    const href = `${STUDIO_URL}${STUDIO_URL.includes('?') ? '&' : '?'}ref=nadlezan`;
    return (
        <a href={href} target="_blank" rel="noopener" className={classes}>
            {body}
        </a>
    );
}
