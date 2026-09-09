import { Link, usePage } from '@inertiajs/react';

const nav = [
    { href: '/o-projektu', label: 'O projektu' },
    { href: '/metodologija', label: 'Metodologija' },
];

export default function Layout({ children }) {
    const { url } = usePage();

    const linkClass = (href) =>
        `transition-colors hover:text-marquee ${
            url === href ? 'text-marquee underline decoration-2 underline-offset-8' : 'text-sivo'
        }`;

    return (
        <div className="flex min-h-screen flex-col">
            <header>
                <div className="mx-auto flex max-w-6xl flex-wrap items-baseline gap-x-4 gap-y-2 px-4 py-3 sm:gap-x-6 sm:py-4">
                    <Link href="/" className="group flex items-baseline gap-2">
                        <span className="font-display text-xl font-extrabold tracking-tight text-marquee sm:text-2xl">
                            nadležan<span className="text-svetlo">.rs</span>
                        </span>
                    </Link>
                    <nav className="flex flex-wrap items-baseline gap-x-4 gap-y-1 text-sm sm:gap-x-5">
                        {nav.map((item) => (
                            <Link key={item.href} href={item.href} className={linkClass(item.href)}>
                                {item.label}
                            </Link>
                        ))}
                    </nav>
                    <span className="ml-auto hidden text-xs text-sivo lg:inline">ko je bre nadležan?!</span>
                </div>
                <div className="h-px bg-linear-to-r from-transparent via-marquee/50 to-transparent" />
            </header>

            <main className="flex-1">{children}</main>

            <footer className="mt-16">
                <div className="h-px bg-linear-to-r from-transparent via-kulisa-2 to-transparent" />
                <div className="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-6 text-xs text-sivo sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                    <p>
                        Nadlezan.rs — građanski projekat. Pilot: <span className="text-svetlo">Niš</span>.
                    </p>
                    <p className="flex flex-wrap items-center gap-x-4 gap-y-2">
                        <Link href="/statistika" className={linkClass('/statistika')}>
                            📊 Statistika točka
                        </Link>
                        <span>
                            Odgovori sa oznakom „neprovereno" nisu pravni savet —{' '}
                            <Link href="/disclaimer" className="underline hover:text-marquee">
                                pročitaj disclaimer
                            </Link>
                            .
                        </span>
                    </p>
                </div>
            </footer>
        </div>
    );
}
