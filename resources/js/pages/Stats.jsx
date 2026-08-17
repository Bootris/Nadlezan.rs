import { Head } from '@inertiajs/react';
import Layout from '../components/Layout';

export default function Stats({ winners, totalLookups, aiLookups, institutionCount }) {
    const max = winners.length ? winners[0].wins : 0;

    return (
        <Layout>
            <Head title="Statistika" />
            <section className="mx-auto max-w-3xl px-4 pt-10 sm:pt-16">
                <h1 className="font-display text-3xl sm:text-5xl font-extrabold tracking-tight">
                    Najčešći <span className="text-marquee">dobitnici točka</span>
                </h1>
                <p className="mt-3 text-sivo">
                    Koga točak najčešće proziva. {totalLookups} upita do sada
                    {totalLookups > 0 && aiLookups > 0 ? `, ${aiLookups} rešeno uz pomoć AI klasifikacije` : ''}.
                </p>

                {winners.length === 0 ? (
                    <div className="mt-10 rounded-xl border border-kulisa-2 bg-kulisa p-8 text-center">
                        <p className="text-4xl" aria-hidden="true">🎡</p>
                        <p className="mt-3 text-svetlo">Točak se još nije zavrteo.</p>
                        <p className="mt-1 text-sm text-sivo">
                            Prvi upit na početnoj strani puni ovu tabelu — {institutionCount} institucija čeka.
                        </p>
                    </div>
                ) : (
                    <ol className="mt-10 space-y-3">
                        {winners.map((winner, i) => (
                            <li key={winner.id} className="rounded-xl border border-kulisa-2 bg-kulisa p-4">
                                <div className="flex items-baseline justify-between gap-3">
                                    <p className="font-semibold text-svetlo">
                                        <span className="mr-2 font-mono text-xs text-sivo">{i + 1}.</span>
                                        {winner.short_name || winner.name}
                                    </p>
                                    <p className="font-display font-extrabold text-marquee">{winner.wins}</p>
                                </div>
                                <div className="mt-2 h-2 overflow-hidden rounded-full bg-studio">
                                    <div
                                        className="h-full rounded-full bg-marquee"
                                        style={{ width: `${Math.max((winner.wins / max) * 100, 4)}%` }}
                                    />
                                </div>
                            </li>
                        ))}
                    </ol>
                )}
            </section>
        </Layout>
    );
}
