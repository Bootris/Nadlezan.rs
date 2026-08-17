import { Head, Link } from '@inertiajs/react';
import Layout from '../components/Layout';

export default function About() {
    return (
        <Layout>
            <Head title="O projektu" />
            <section className="mx-auto max-w-2xl px-4 pt-10 sm:pt-16">
                <h1 className="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">
                    O <span className="text-marquee">projektu</span>
                </h1>
                <div className="prose-invert mt-6 space-y-4 text-sivo leading-relaxed">
                    <p>
                        „Ko je bre nadležan?!“ — pitanje koje je svako u Srbiji postavio bar jednom, obično
                        pored polomljene klupe ili otvorenog šahta. Odgovor se po pravilu krije u odlukama,
                        statutima i ugovorima koje niko živ ne čita.
                    </p>
                    <p className="text-svetlo">
                        Nadlezan.rs daje taj odgovor za par sekundi — uz točak sreće, jer je dodeljivanje
                        nadležnosti u ovoj zemlji ionako često igra na sreću.
                    </p>
                    <p>
                        Ispod šale stoji ozbiljna baza: pravila nadležnosti vezana za konkretne propise, sa
                        citatom i linkom ka izvoru gde god postoji. Kada propis još nemamo, odgovor je jasno
                        označen kao <em>neprovereno</em> — kako se to proverava piše u{' '}
                        <Link href="/metodologija" className="text-marquee underline">
                            metodologiji
                        </Link>
                        .
                    </p>
                    <p>
                        Pilot pokriva <span className="text-svetlo">Niš</span>. Svaki upit i svaki 👍/👎 na
                        odgovor pomažu da se baza širi i ispravlja. Sledeće na redu: mapa spornih nadležnosti —
                        javni spisak slučajeva u kojima se institucije dobacuju problemom kao vrućim krompirom.
                    </p>
                </div>
            </section>
        </Layout>
    );
}
