import { useRef, useState } from 'react';
import { Head } from '@inertiajs/react';
import confetti from 'canvas-confetti';
import Layout from '../components/Layout';
import ObjectTypeGrid from '../components/ObjectTypeGrid';
import LocationPicker from '../components/LocationPicker';
import Wheel from '../components/Wheel';
import ResultCard from '../components/ResultCard';

const PLACEHOLDER_SEGMENTS = Array.from({ length: 6 }, (_, i) => ({ id: -(i + 1), short_name: '???' }));

export default function Home({ objectTypes, institutionCount }) {
    const [mode, setMode] = useState('picker');
    const [selectedType, setSelectedType] = useState(null);
    const [text, setText] = useState('');
    const [position, setPosition] = useState(null);
    const [phase, setPhase] = useState('idle'); // idle | spinning | landed | norule
    const [result, setResult] = useState(null);
    const [error, setError] = useState(null);
    const resultRef = useRef(null);

    const busy = phase === 'spinning';
    const canSubmit = mode === 'picker' ? selectedType !== null : text.trim().length > 2;

    const fireConfetti = () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const opts = { particleCount: 90, spread: 65, colors: ['#ffc53d', '#e4572e', '#3aafb9', '#7768ae', '#76b041'] };
        confetti({ ...opts, angle: 60, origin: { x: 0, y: 0.7 } });
        confetti({ ...opts, angle: 120, origin: { x: 1, y: 0.7 } });
    };

    const spin = async () => {
        if (!canSubmit || busy) return;
        setError(null);
        setResult(null);
        setPhase('spinning');

        try {
            const { data } = await window.axios.post('/api/resolve', {
                object_type_slug: mode === 'picker' ? selectedType.slug : null,
                text: mode === 'text' ? text : null,
                lat: position?.[0] ?? null,
                lng: position?.[1] ?? null,
            });

            if (data.resolved) {
                setResult(data); // wheel decelerates onto the target, onLanded flips the phase
            } else {
                setResult(data);
                setPhase('norule');
            }
        } catch (err) {
            const messages = err.response?.data?.errors;
            setError(
                messages ? Object.values(messages).flat()[0] : 'Točak se zaglavio — probaj ponovo za koji sekund.',
            );
            setPhase('idle');
        }
    };

    const onLanded = () => {
        setPhase('landed');
        fireConfetti();
        setTimeout(() => resultRef.current?.scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 150);
    };

    const reset = () => {
        setPhase('idle');
        setResult(null);
        setSelectedType(null);
        setText('');
        setError(null);
    };

    return (
        <Layout>
            <Head title="Ko je bre nadležan?!" />

            <section className="mx-auto max-w-6xl px-4 pt-10 sm:pt-16">
                <h1 className="font-display text-4xl sm:text-6xl font-extrabold leading-[1.05] tracking-tight">
                    KO JE BRE
                    <br />
                    <span className="text-marquee">NADLEŽAN?!</span>
                </h1>
                <p className="mt-4 max-w-xl text-sivo">
                    Polomljena klupa, mrak na banderi, rupa do centra Zemlje? Izaberi šta je pokvareno —
                    točak sreće ti kaže <span className="text-svetlo">koja od {institutionCount} institucija</span>{' '}
                    to treba da popravi, i po kom propisu.
                </p>
            </section>

            <section className="mx-auto mt-10 grid max-w-6xl gap-10 px-4 lg:grid-cols-[1fr_400px] lg:items-start">
                <div className={busy ? 'pointer-events-none opacity-60 transition-opacity' : 'transition-opacity'}>
                    <div className="mb-4 flex gap-2 text-sm" role="tablist" aria-label="Način unosa">
                        <button
                            type="button"
                            role="tab"
                            aria-selected={mode === 'picker'}
                            onClick={() => setMode('picker')}
                            className={`rounded-lg px-4 py-2 font-semibold transition-colors ${
                                mode === 'picker' ? 'bg-marquee text-studio' : 'bg-kulisa text-sivo hover:text-svetlo'
                            }`}
                        >
                            Izaberi tip
                        </button>
                        <button
                            type="button"
                            role="tab"
                            aria-selected={mode === 'text'}
                            onClick={() => setMode('text')}
                            className={`rounded-lg px-4 py-2 font-semibold transition-colors ${
                                mode === 'text' ? 'bg-marquee text-studio' : 'bg-kulisa text-sivo hover:text-svetlo'
                            }`}
                        >
                            Opiši svojim rečima
                        </button>
                    </div>

                    {mode === 'picker' ? (
                        <ObjectTypeGrid
                            types={objectTypes}
                            selected={selectedType}
                            onSelect={setSelectedType}
                            disabled={busy}
                        />
                    ) : (
                        <textarea
                            value={text}
                            onChange={(e) => setText(e.target.value)}
                            rows={3}
                            maxLength={500}
                            placeholder="npr. „kod mene u ulici tri dana ne radi sijalica na banderi“"
                            className="w-full rounded-xl border border-kulisa-2 bg-kulisa p-4 text-svetlo placeholder:text-sivo/60 focus:border-marquee focus:outline-none"
                        />
                    )}

                    <div className="mt-5">
                        <p className="mb-2 text-sm font-semibold text-svetlo">Gde je problem?</p>
                        <LocationPicker position={position} onChange={setPosition} disabled={busy} />
                    </div>

                    {error && (
                        <p className="mt-4 rounded-lg border border-cinnabar/50 bg-cinnabar/10 px-4 py-3 text-sm text-[#ffb4a0]">
                            {error}
                        </p>
                    )}

                    <button
                        type="button"
                        onClick={spin}
                        disabled={!canSubmit || busy}
                        className="mt-6 w-full rounded-xl bg-marquee px-6 py-4 font-display text-xl font-extrabold uppercase tracking-wide text-studio shadow-[0_8px_30px_rgb(255_197_61/0.35)] transition-transform hover:scale-[1.01] active:scale-[0.99] disabled:opacity-40 disabled:shadow-none disabled:hover:scale-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marquee"
                    >
                        {busy ? 'Točak se vrti…' : '🎡 Zavrti točak'}
                    </button>
                </div>

                <div>
                    <Wheel
                        segments={result?.wheel?.segments ?? PLACEHOLDER_SEGMENTS}
                        spinning={phase === 'spinning'}
                        targetId={phase !== 'norule' ? (result?.wheel?.target_segment_id ?? null) : null}
                        onLanded={onLanded}
                    />
                    {phase === 'idle' && (
                        <p className="mt-3 text-center text-xs text-sivo">Točak čeka tvoj problem.</p>
                    )}
                </div>
            </section>

            <section ref={resultRef} className="mx-auto max-w-6xl px-4 pt-10">
                {phase === 'landed' && result && <ResultCard result={result} onReset={reset} />}

                {phase === 'norule' && result && (
                    <div className="papir mx-auto max-w-xl rounded-lg p-6 sm:p-8">
                        <p className="font-mono text-xs uppercase tracking-widest text-tinta/60">
                            Zabeleženo br. {result.lookup_id}
                        </p>
                        <h2 className="mt-2 font-display text-2xl font-extrabold text-tinta">
                            Ni točak još ne zna. 🫠
                        </h2>
                        <p className="mt-2 text-sm text-tinta/80">{result.message}</p>
                        <button
                            type="button"
                            onClick={reset}
                            className="mt-5 rounded-lg border border-tinta/20 px-4 py-2 text-sm font-medium text-tinta hover:bg-tinta/5"
                        >
                            ↺ Novi upit
                        </button>
                    </div>
                )}
            </section>
        </Layout>
    );
}
