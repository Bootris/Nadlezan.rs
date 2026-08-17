import { Link } from '@inertiajs/react';

const nav = [
    { href: '/statistika', label: 'Statistika' },
    { href: '/metodologija', label: 'Metodologija' },
    { href: '/o-projektu', label: 'O projektu' },
];

export default function Layout({ children }) {
    return (
        <div className="min-h-screen flex flex-col">
            <header className="border-b border-kulisa-2/60">
                <div className="mx-auto max-w-6xl px-4 py-4 flex items-center justify-between gap-4">
                    <Link href="/" className="group flex items-baseline gap-2">
                        <span className="font-display font-extrabold text-2xl tracking-tight text-marquee">
                            nadležan<span className="text-svetlo">.rs</span>
                        </span>
                        <span className="hidden sm:inline text-xs text-sivo group-hover:text-svetlo transition-colors">
                            ko je bre nadležan?!
                        </span>
                    </Link>
                    <nav className="flex items-center gap-5 text-sm">
                        {nav.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className="text-sivo hover:text-marquee transition-colors"
                            >
                                {item.label}
                            </Link>
                        ))}
                    </nav>
                </div>
            </header>

            <main className="flex-1">{children}</main>

            <footer className="border-t border-kulisa-2/60 mt-16">
                <div className="mx-auto max-w-6xl px-4 py-6 flex flex-wrap items-center justify-between gap-3 text-xs text-sivo">
                    <p>
                        Nadlezan.rs — građanski projekat. Pilot: <span className="text-svetlo">Niš</span>.
                    </p>
                    <p>
                        Odgovori sa oznakom „neprovereno" nisu pravni savet —{' '}
                        <Link href="/disclaimer" className="underline hover:text-marquee">
                            pročitaj disclaimer
                        </Link>
                        .
                    </p>
                </div>
            </footer>
        </div>
    );
}
