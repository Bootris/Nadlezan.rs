import { Link, usePage } from '@inertiajs/react';

const nav = [
    { href: '/statistika', label: 'Statistika' },
    { href: '/metodologija', label: 'Metodologija' },
    { href: '/o-projektu', label: 'O projektu' },
];

export default function Layout({ children }) {
    const { url } = usePage();

    return (
        <div className="flex min-h-screen flex-col">
            <header>
                <div className="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
                    <Link href="/" className="group flex items-baseline gap-2">
                        <span className="font-display text-2xl font-extrabold tracking-tight text-marquee">
                            nadležan<span className="text-svetlo">.rs</span>
                        </span>
                        <span className="hidden text-xs text-sivo transition-colors group-hover:text-svetlo sm:inline">
                            ko je bre nadležan?!
                        </span>
                    </Link>
                    <nav className="flex items-center gap-5 text-sm">
                        {nav.map((item) => (
                            <Link
                                key={item.href}
                                href={item.href}
                                className={`transition-colors hover:text-marquee ${
                                    url === item.href
                                        ? 'text-marquee underline decoration-2 underline-offset-8'
                                        : 'text-sivo'
                                }`}
                            >
                                {item.label}
                            </Link>
                        ))}
                    </nav>
                </div>
                <div className="h-px bg-linear-to-r from-transparent via-marquee/50 to-transparent" />
            </header>

            <main className="flex-1">{children}</main>

            <footer className="mt-16">
                <div className="h-px bg-linear-to-r from-transparent via-kulisa-2 to-transparent" />
                <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-6 text-xs text-sivo">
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
