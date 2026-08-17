import { Head } from '@inertiajs/react';
import Layout from '../components/Layout';

export default function Disclaimer() {
    return (
        <Layout>
            <Head title="Disclaimer" />
            <section className="mx-auto max-w-2xl px-4 pt-10 sm:pt-16">
                <h1 className="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">
                    Disclaimer <span className="text-marquee">(ono sitno na dnu ugovora)</span>
                </h1>
                <div className="mt-6 space-y-4 text-sivo leading-relaxed">
                    <p>
                        Nadlezan.rs je informativni alat, ne pravni savet. Odgovori označeni kao{' '}
                        <em>neprovereno</em> su najbolja procena do provere propisa — pre zvaničnog postupka
                        proveri nadležnost kod same institucije.
                    </p>
                    <p>
                        Podaci o institucijama i propisima se menjaju; trudimo se da baza prati stvarnost, a
                        svaka ispravka je dobrodošla. Za sadržaj spoljnih sajtova na koje linkujemo ne
                        odgovaramo.
                    </p>
                    <p>
                        Upiti se čuvaju anonimno (tip objekta, lokacija, tekst opisa) i koriste isključivo za
                        popravljanje baze nadležnosti i javnu statistiku. Ne tražimo i ne čuvamo lične podatke.
                    </p>
                    <p className="text-svetlo">
                        Točak je predstava. Baza je ozbiljna. Ako te institucija pošalje kod druge institucije
                        — javi nam, to je tačno onaj podatak koji skupljamo.
                    </p>
                </div>
            </section>
        </Layout>
    );
}
