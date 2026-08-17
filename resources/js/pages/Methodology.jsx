import { Head } from '@inertiajs/react';
import Layout from '../components/Layout';

const LEVELS = [
    {
        badge: 'Potvrđeno propisom',
        cls: 'bg-emerald-100 text-emerald-800 border-emerald-300',
        text: 'Pravilo je provereno u objavljenom aktu — odluci, statutu ili ugovoru. Odgovor nosi citat (službeni list, član) i link ka izvoru.',
    },
    {
        badge: 'Potvrđeno u praksi',
        cls: 'bg-sky-100 text-sky-800 border-sky-300',
        text: 'Institucija je na ovakvu prijavu zaista reagovala (ili pisano potvrdila nadležnost), ali akt još nismo pribavili.',
    },
    {
        badge: 'Neprovereno',
        cls: 'bg-amber-100 text-amber-900 border-amber-300',
        text: 'Najbolja procena na osnovu opisa delatnosti. Za ova pravila su po pravilu već poslati zahtevi za informacije od javnog značaja.',
    },
];

export default function Methodology() {
    return (
        <Layout>
            <Head title="Metodologija" />
            <section className="mx-auto max-w-2xl px-4 pt-10 sm:pt-16">
                <h1 className="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Kako <span className="text-marquee">proveravamo</span> nadležnost
                </h1>

                <div className="mt-6 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Svaki odgovor točka dolazi iz baze ručno unetih pravila: tip objekta → institucija,
                        po mogućstvu vezan za konkretan propis. Odgovore ne izmišlja AI — on sme jedino da
                        prepozna tip objekta iz tvog opisa i da bira između postojećih pravila kada se
                        više njih preklapa.
                    </p>
                    <p>Svako pravilo nosi jednu od tri oznake pouzdanosti:</p>
                </div>

                <ul className="mt-6 space-y-4">
                    {LEVELS.map((level) => (
                        <li key={level.badge} className="rounded-xl border border-kulisa-2 bg-kulisa p-4">
                            <span className={`inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold ${level.cls}`}>
                                {level.badge}
                            </span>
                            <p className="mt-2 text-sm text-sivo">{level.text}</p>
                        </li>
                    ))}
                </ul>

                <div className="mt-6 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Tvoj 👍 ili 👎 posle svakog odgovora je deo metodologije: dovoljno potvrda iz prakse
                        podiže pravilo na viši nivo, a prigovori ga vraćaju na proveru.
                    </p>
                    <p>
                        Našao si grešku ili imaš akt koji nama fali? Piši — baza je živa i javna joj je
                        svrha.
                    </p>
                </div>
            </section>
        </Layout>
    );
}
