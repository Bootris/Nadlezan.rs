import { Head } from '@inertiajs/react';
import Layout from '../components/Layout';

const LEVELS = [
    {
        badge: 'Potvrđeno propisom',
        cls: 'bg-emerald-100 text-emerald-800 border-emerald-300',
        text: 'Pravilo je provereno u objavljenim propisima. Odgovor nosi punu listu normi — zakon, gradsku odluku, osnivački akt — svaku sa tačnim članom, citatom odredbe i linkom ka izvoru.',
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
                    <p>
                        Jedno pravilo se najčešće oslanja na više akata odjednom: zakon definiše
                        komunalnu delatnost, gradska odluka je uređuje i poverava konkretnoj
                        instituciji, a osnivački akt to potvrđuje. Zato uz odgovor prikazujemo ceo
                        lanac propisa, ne samo jedan dokument.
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
                </div>

                <h2 className="mt-10 font-display text-xl font-bold">Procena sigurnosti (%)</h2>
                <div className="mt-3 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Uz svaki odgovor stoji procenat — poštena procena koliko smo sigurni da je to
                        prava adresa. Formula je javna: pravilo potvrđeno propisom kreće od 90%,
                        potvrđeno u praksi od 75%, neprovereno od 50%. Odatle se oduzima kada na istom
                        nivou postoje suparničke institucije ili otvoren „vruć krompir" spor, a dodaje
                        kada odobrene prijave građana potvrđuju istu instituciju i kada je pravilo
                        vezano baš za tvoju ulicu ili opštinu. Sto posto ne dajemo nikad — ovo je ipak
                        javna uprava.
                    </p>
                </div>

                <h2 className="mt-10 font-display text-xl font-bold">Ulica ispred zone, zona ispred grada</h2>
                <div className="mt-3 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Pravilo može da važi za ceo grad, za jednu gradsku opštinu ili za konkretnu
                        ulicu — i uže uvek pobeđuje šire. Tako rupa na ulici koja je deo državnog puta
                        može da vodi kod „Puteva Srbije", iako je za ostale ulice nadležna gradska
                        Direkcija.
                    </p>
                </div>

                <h2 className="mt-10 font-display text-xl font-bold">Nadležnost iz prakse</h2>
                <div className="mt-3 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Papir trpi svašta, a šalteri imaju svoju logiku. Zato uz svaki odgovor postoji
                        „Prijavi svoje iskustvo": upišeš ceo lanac — koga si zvao, ko te je gde
                        uputio, ko je na kraju rešio — i priložiš dokaz (mejl, broj predmeta,
                        fotografiju). Svaku prijavu ručno proverimo pre objave; odobrene se prikazuju
                        uz odgovor, ulaze u procenat sigurnosti i mogu da stvore pravilo „potvrđeno u
                        praksi".
                    </p>
                    <p>
                        Kada se praksa i propis ne slažu, ne krijemo to: odgovor prikaže obe
                        institucije, sa oba broja telefona — „praksa je pokazala X, ali propis kaže Y —
                        proveri oba". Takva neslaganja su tačno ono što ovaj sajt postoji da izvuče na
                        svetlo.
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
