import { useEffect, useRef, useState } from 'react';
import { Head } from '@inertiajs/react';
import { AnimatePresence, motion } from 'motion/react';
import confetti from 'canvas-confetti';
import Layout from '../components/Layout';
import ObjectTypeGrid from '../components/ObjectTypeGrid';
import LocationPicker from '../components/LocationPicker';
import Wheel from '../components/Wheel';
import ResultCard from '../components/ResultCard';

const PLACEHOLDER_SEGMENTS = Array.from({ length: 6 }, (_, i) => ({ id: -(i + 1), short_name: '???' }));

export default function Home({ objectTypes, institutions = [], institutionCount }) {
    const [mode, setMode] = useState('picker');
    const [selectedType, setSelectedType] = useState(null);
    const [text, setText] = useState('');
    const [address, setAddress] = useState('');
    const [photo, setPhoto] = useState(null);
    const [photoPreview, setPhotoPreview] = useState(null);
    const [position, setPosition] = useState(null);
    const [phase, setPhase] = useState('idle'); // idle | spinning | landed | norule
    const [result, setResult] = useState(null);
    const [error, setError] = useState(null);
    const [overlayOpen, setOverlayOpen] = useState(false);
    const [revealCard, setRevealCard] = useState(false);
    const resultRef = useRef(null);
    const fileInputRef = useRef(null);

    const busy = phase === 'spinning';
    const canSubmit = mode === 'picker' ? selectedType !== null : text.trim().length > 2 || photo !== null;

    const idleSegments = institutions.length >= 4 ? institutions : PLACEHOLDER_SEGMENTS;

    useEffect(() => () => photoPreview && URL.revokeObjectURL(photoPreview), [photoPreview]);

    // lock page scroll while the full-screen wheel is on stage
    useEffect(() => {
        document.body.style.overflow = overlayOpen ? 'hidden' : '';
        return () => {
            document.body.style.overflow = '';
        };
    }, [overlayOpen]);

    const pickPhoto = (file) => {
        if (photoPreview) URL.revokeObjectURL(photoPreview);
        setPhoto(file ?? null);
        setPhotoPreview(file ? URL.createObjectURL(file) : null);
    };

    const fireConfetti = () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const opts = { particleCount: 90, spread: 65, zIndex: 1300, colors: ['#ffc53d', '#e4572e', '#3aafb9', '#7768ae', '#76b041'] };
        confetti({ ...opts, angle: 60, origin: { x: 0, y: 0.7 } });
        confetti({ ...opts, angle: 120, origin: { x: 1, y: 0.7 } });
    };

    const spin = async () => {
        if (!canSubmit || busy) return;
        setError(null);
        setResult(null);
        setRevealCard(false);
        setOverlayOpen(true);
        setPhase('spinning');

        try {
            const payload = new FormData();
            if (mode === 'picker' && selectedType) payload.append('object_type_slug', selectedType.slug);
            if (mode === 'text' && text.trim()) payload.append('text', text.trim());
            if (mode === 'text' && photo) payload.append('photo', photo);
            if (address.trim()) payload.append('address', address.trim());
            if (position) {
                payload.append('lat', position[0]);
                payload.append('lng', position[1]);
            }

            const { data } = await window.axios.post('/api/resolve', payload);

            setResult(data);
            if (!data.resolved) setPhase('norule');
        } catch (err) {
            const messages = err.response?.data?.errors;
            setError(
                messages ? Object.values(messages).flat()[0] : 'Točak se zaglavio — probaj ponovo za koji sekund.',
            );
            setPhase('idle');
            setOverlayOpen(false);
        }
    };

    const onLanded = () => {
        setPhase('landed');
        fireConfetti();
        // let the landing pop breathe, then reveal the rešenje on stage
        setTimeout(() => setRevealCard(true), 1100);
    };

    const closeOverlay = () => {
        setOverlayOpen(false);
        setRevealCard(false);
        setTimeout(() => resultRef.current?.scrollIntoView({ behavior: 'smooth', block: 'nearest' }), 200);
    };

    const reset = () => {
        setPhase('idle');
        setResult(null);
        setSelectedType(null);
        setText('');
        pickPhoto(null);
        setError(null);
        setOverlayOpen(false);
        setRevealCard(false);
    };

    return (
        <Layout>
            <Head title="Ko je bre nadležan?!" />

            <section className="mx-auto max-w-6xl px-4 pt-10 sm:pt-16">
                <p className="polje mb-4">Javni servis · pilot: Niš</p>
                <h1 className="naslov text-5xl leading-[1.02] sm:text-7xl">
                    KO JE BRE
                    <br />
                    <span className="plate">NADLEŽAN?!</span>
                </h1>
                <p className="mt-6 max-w-xl text-lg text-sivo">
                    Polomljena klupa, mrak na banderi, rupa do centra Zemlje? Prijavi šta je pokvareno —
                    točak sreće kaže <span className="text-svetlo">koja od {institutionCount} institucija</span>{' '}
                    to popravlja, i po kom propisu.
                </p>
            </section>

            <section className="mx-auto mt-12 grid max-w-6xl gap-10 px-4 lg:grid-cols-[1fr_530px] lg:items-start">
                {/* the prop comes first on mobile — it IS the show */}
                <div className="order-first lg:order-last lg:sticky lg:top-8">
                    {!overlayOpen && (
                        <>
                            <Wheel
                                segments={result?.wheel?.segments ?? idleSegments}
                                spinning={false}
                                targetId={null}
                                onLanded={null}
                            />
                            <p className="mt-4 text-center font-mono text-xs tracking-widest text-sivo uppercase">
                                {phase === 'idle' ? 'Točak čeka tvoj problem' : ' '}
                            </p>
                        </>
                    )}
                </div>

                <div className={busy ? 'pointer-events-none opacity-60 transition-opacity' : 'transition-opacity'}>
                    {/* POLJE 01 — predmet */}
                    <p className="polje mb-3">Polje 01 — Šta je pokvareno?</p>
                    <div className="mb-4 flex gap-2 text-sm" role="tablist" aria-label="Način unosa">
                        {[
                            ['picker', 'Izaberi tip'],
                            ['text', 'Opiši ili slikaj'],
                        ].map(([value, label]) => (
                            <button
                                key={value}
                                type="button"
                                role="tab"
                                aria-selected={mode === value}
                                onClick={() => setMode(value)}
                                className={`rounded-lg px-4 py-2 font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-marquee ${
                                    mode === value ? 'bg-marquee text-studio' : 'bg-kulisa text-sivo hover:text-svetlo'
                                }`}
                            >
                                {label}
                            </button>
                        ))}
                    </div>

                    {mode === 'picker' ? (
                        <ObjectTypeGrid
                            types={objectTypes}
                            selected={selectedType}
                            onSelect={setSelectedType}
                            disabled={busy}
                        />
                    ) : (
                        <div className="space-y-3">
                            <textarea
                                value={text}
                                onChange={(e) => setText(e.target.value)}
                                rows={3}
                                maxLength={500}
                                placeholder="npr. „česma na bulevaru tri dana ne radi“"
                                className="salter w-full p-4 text-svetlo placeholder:text-sivo/60 focus:outline-none"
                            />
                            <div className="flex items-center gap-3">
                                <input
                                    ref={fileInputRef}
                                    type="file"
                                    accept="image/*"
                                    className="hidden"
                                    onChange={(e) => pickPhoto(e.target.files?.[0])}
                                />
                                <button
                                    type="button"
                                    onClick={() => fileInputRef.current?.click()}
                                    className="salter px-4 py-2 text-sm text-svetlo hover:border-marquee transition-colors"
                                >
                                    📷 {photo ? 'Promeni sliku' : 'Dodaj sliku objekta'}
                                </button>
                                {photoPreview && (
                                    <span className="relative">
                                        <img
                                            src={photoPreview}
                                            alt="Pregled priložene fotografije"
                                            className="h-14 w-14 rounded-lg border border-kulisa-2 object-cover"
                                        />
                                        <button
                                            type="button"
                                            onClick={() => pickPhoto(null)}
                                            aria-label="Ukloni sliku"
                                            className="absolute -right-2 -top-2 grid h-5 w-5 place-items-center rounded-full bg-cinnabar text-[10px] font-bold text-white"
                                        >
                                            ✕
                                        </button>
                                    </span>
                                )}
                            </div>
                        </div>
                    )}

                    {/* POLJE 02 — lokacija */}
                    <p className="polje mb-3 mt-8">Polje 02 — Gde se nalazi?</p>
                    <input
                        type="text"
                        value={address}
                        onChange={(e) => setAddress(e.target.value)}
                        maxLength={255}
                        placeholder="Adresa, npr. „Bulevar Nemanjića 25“ (nije obavezno)"
                        className="salter mb-3 w-full px-4 py-3 text-svetlo placeholder:text-sivo/60 focus:outline-none"
                    />
                    <LocationPicker position={position} onChange={setPosition} disabled={busy} />

                    {error && (
                        <p className="mt-4 rounded-lg border border-cinnabar/50 bg-cinnabar/10 px-4 py-3 text-sm text-[#ffb4a0]">
                            {error}
                        </p>
                    )}

                    <button
                        type="button"
                        onClick={spin}
                        disabled={!canSubmit || busy}
                        className="mt-8 w-full rounded-xl bg-marquee px-6 py-4 font-display text-xl font-extrabold uppercase tracking-wide text-studio shadow-[0_8px_30px_rgb(255_197_61/0.35)] transition-transform hover:scale-[1.01] active:scale-[0.99] disabled:bg-kulisa disabled:text-sivo disabled:shadow-none disabled:hover:scale-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-marquee"
                    >
                        {busy ? 'Točak se vrti…' : '🎡 Zavrti točak'}
                    </button>
                </div>
            </section>

            {/* full-screen stage: the wheel spins over everything, then the rešenje takes the spotlight */}
            <AnimatePresence>
                {overlayOpen && (
                    <motion.div
                        style={{ zIndex: 1200 }} // above Leaflet panes/controls (z-index up to 1000)
                        className="fixed inset-0 overflow-y-auto bg-studio/95 backdrop-blur-sm"
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        exit={{ opacity: 0 }}
                        transition={{ duration: 0.25 }}
                    >
                        <div className="flex min-h-full flex-col items-center justify-center px-4 py-10">
                            {!revealCard && phase !== 'norule' ? (
                                <motion.div
                                    key="stage-wheel"
                                    className="w-full"
                                    exit={{ scale: 0.85, opacity: 0 }}
                                    transition={{ duration: 0.3 }}
                                >
                                    {/* inline width so the wheel always FITS the screen, on any viewport */}
                                    <div className="mx-auto" style={{ width: 'min(82vw, 62vh, 520px)' }}>
                                        <Wheel
                                            segments={result?.wheel?.segments ?? idleSegments}
                                            spinning={phase === 'spinning'}
                                            targetId={result?.wheel?.target_segment_id ?? null}
                                            onLanded={onLanded}
                                            className="w-full max-w-none"
                                        />
                                    </div>
                                    <p className="mt-8 animate-pulse text-center font-mono text-sm uppercase tracking-[0.3em] text-marquee">
                                        {phase === 'spinning' ? 'Točak odlučuje…' : '🎉'}
                                    </p>
                                </motion.div>
                            ) : (
                                <div key="stage-card" className="w-full py-6">
                                    {phase === 'landed' && result && (
                                        <ResultCard result={result} onReset={reset} photoPreview={photoPreview} />
                                    )}
                                    {phase === 'norule' && result && (
                                        <div className="papir papir-receipt mx-auto max-w-xl rounded-b-lg p-6 sm:p-8">
                                            <p className="font-mono text-xs uppercase tracking-widest text-tinta/60">
                                                Zabeleženo br. {result.lookup_id}
                                            </p>
                                            <h2 className="naslov mt-2 text-2xl text-tinta" style={{ textShadow: 'none' }}>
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
                                    <p className="mt-6 text-center">
                                        <button
                                            type="button"
                                            onClick={closeOverlay}
                                            className="font-mono text-xs uppercase tracking-widest text-sivo underline underline-offset-4 hover:text-marquee"
                                        >
                                            ✕ Zatvori i vrati se na stranu
                                        </button>
                                    </p>
                                </div>
                            )}
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>

            <section ref={resultRef} className="mx-auto max-w-6xl px-4 pt-12">
                {!overlayOpen && phase === 'landed' && result && (
                    <ResultCard result={result} onReset={reset} photoPreview={photoPreview} />
                )}

                {!overlayOpen && phase === 'norule' && result && (
                    <div className="papir papir-receipt mx-auto max-w-xl rounded-b-lg p-6 sm:p-8">
                        <p className="font-mono text-xs uppercase tracking-widest text-tinta/60">
                            Zabeleženo br. {result.lookup_id}
                        </p>
                        <h2 className="naslov mt-2 text-2xl text-tinta" style={{ textShadow: 'none' }}>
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
