import { useEffect, useRef } from 'react';
import { animate, motion, useMotionValue, useReducedMotion, useSpring } from 'motion/react';

const COLORS = ['#ffc53d', '#e4572e', '#3aafb9', '#7768ae', '#76b041', '#f18701'];
const SIZE = 360;
const CX = SIZE / 2;
const RIM = SIZE / 2 - 4; // brass ring center line
const R = SIZE / 2 - 16; // segment radius
const LABEL_R = R * 0.63;
const BULBS = 16;

const point = (angleDeg, radius) => {
    const rad = (angleDeg * Math.PI) / 180;
    return [CX + radius * Math.sin(rad), CX - radius * Math.cos(rad)];
};

function segmentPath(startAngle, endAngle) {
    const [x1, y1] = point(startAngle, R);
    const [x2, y2] = point(endAngle, R);
    const largeArc = endAngle - startAngle > 180 ? 1 : 0;
    return `M ${CX} ${CX} L ${x1} ${y1} A ${R} ${R} 0 ${largeArc} 1 ${x2} ${y2} Z`;
}

function truncate(name, max) {
    return name.length > max ? `${name.slice(0, max - 1)}…` : name;
}

export default function Wheel({ segments, spinning, targetId, onLanded, className = 'w-full max-w-[530px]' }) {
    const rotation = useMotionValue(0);
    const scale = useMotionValue(1);
    const pointerRaw = useMotionValue(0);
    const pointerAngle = useSpring(pointerRaw, { stiffness: 650, damping: 13 });
    const controlsRef = useRef(null);
    const audioRef = useRef(null);
    const lastTickIndex = useRef(0);
    const doneTarget = useRef(null); // landing already played for this target — don't re-spin on prop churn
    const reducedMotion = useReducedMotion();

    const count = Math.max(segments.length, 1);
    const segAngle = 360 / count;

    const tick = () => {
        pointerRaw.set(-17);
        setTimeout(() => pointerRaw.set(0), 45);
        try {
            audioRef.current ??= new (window.AudioContext || window.webkitAudioContext)();
            const ctx = audioRef.current;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'square';
            osc.frequency.value = 720;
            gain.gain.setValueAtTime(0.06, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.04);
            osc.connect(gain).connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.05);
        } catch {
            // sound is a garnish — never let it break the wheel
        }
    };

    useEffect(() => {
        controlsRef.current?.stop();

        const targetIndex = targetId != null ? segments.findIndex((s) => s.id === targetId) : -1;

        if (targetId == null) {
            doneTarget.current = null;
        }

        if (targetIndex >= 0 && doneTarget.current !== targetId) {
            const targetMid = targetIndex * segAngle + segAngle / 2;
            const current = rotation.get();

            if (reducedMotion) {
                rotation.set(((-targetMid % 360) + 360) % 360);
                doneTarget.current = targetId;
                onLanded?.();
                return;
            }

            const delta = ((((-targetMid - current) % 360) + 360) % 360) + 4 * 360;
            controlsRef.current = animate(rotation, current + delta, {
                duration: 3.6,
                ease: [0.12, 0.8, 0.15, 1],
                onUpdate: (value) => {
                    const idx = Math.floor((((-value % 360) + 360) % 360) / segAngle);
                    if (idx !== lastTickIndex.current) {
                        lastTickIndex.current = idx;
                        tick();
                    }
                },
                onComplete: () => {
                    // landing pop — the wheel "wins"
                    doneTarget.current = targetId;
                    animate(scale, [1.06, 1.13, 1], { duration: 0.55, ease: 'easeOut' });
                    onLanded?.();
                },
            });
        } else if (targetIndex >= 0) {
            // already landed on this target — hold position, no re-spin
        } else if (spinning && !reducedMotion) {
            animate(scale, 1.06, { duration: 0.5, ease: 'easeOut' });
            controlsRef.current = animate(rotation, rotation.get() + 360, {
                duration: 0.65,
                ease: 'linear',
                repeat: Infinity,
            });
        } else if (!spinning) {
            animate(scale, 1, { duration: 0.4, ease: 'easeOut' });
            const current = rotation.get();
            if (current % 360 !== 0 && !reducedMotion) {
                controlsRef.current = animate(rotation, current + 40, { duration: 0.6, ease: 'easeOut' });
            }
        }

        return () => controlsRef.current?.stop();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [spinning, targetId, segments]);

    return (
        <div className={`relative mx-auto ${className}`} role="img" aria-label="Točak sreće nadležnosti">
            {/* stage glow behind the prop */}
            <div
                className="absolute inset-[-12%] rounded-full transition-opacity duration-500"
                style={{
                    background: 'radial-gradient(circle, rgb(255 197 61 / 0.16), transparent 62%)',
                    opacity: spinning ? 1 : 0.55,
                }}
                aria-hidden="true"
            />

            {/* rotating disc */}
            <motion.div style={{ rotate: rotation, scale }} className="aspect-square w-full p-[7%]">
                <svg viewBox={`0 0 ${SIZE} ${SIZE}`} className="h-full w-full drop-shadow-[0_16px_30px_rgb(0_0_0/0.45)]">
                    <circle cx={CX} cy={CX} r={R + 5} fill="#120e26" />
                    {segments.map((segment, i) => {
                        const start = i * segAngle;
                        const end = (i + 1) * segAngle;
                        const mid = start + segAngle / 2;
                        const [lx, ly] = point(mid, LABEL_R);
                        // with many thin segments the label lies along the radius instead of across it
                        const radial = count > 10;
                        const labelRotate = radial
                            ? mid + (mid > 180 ? 90 : -90)
                            : mid + (mid > 90 && mid < 270 ? 180 : 0);
                        return (
                            <g key={`${segment.id}-${i}`}>
                                <path
                                    d={segmentPath(start, end)}
                                    fill={COLORS[i % COLORS.length]}
                                    stroke="#120e26"
                                    strokeWidth="2"
                                />
                                <text
                                    x={lx}
                                    y={ly}
                                    transform={`rotate(${labelRotate} ${lx} ${ly})`}
                                    textAnchor="middle"
                                    dominantBaseline="middle"
                                    fill="#120e26"
                                    fontSize={count > 14 ? 9.5 : count > 8 ? 10 : 11.5}
                                    fontWeight="700"
                                    fontFamily="var(--font-sans)"
                                >
                                    {truncate(segment.short_name || segment.name, radial ? 20 : 15)}
                                </text>
                            </g>
                        );
                    })}
                    <circle cx={CX} cy={CX} r={30} fill="#120e26" stroke="var(--color-marquee)" strokeWidth="3" />
                    <text
                        x={CX}
                        y={CX + 2}
                        textAnchor="middle"
                        dominantBaseline="middle"
                        fontSize="22"
                        fontWeight="800"
                        fontFamily="var(--font-display)"
                        fill="var(--color-marquee)"
                        aria-hidden="true"
                    >
                        ?!
                    </text>
                </svg>
            </motion.div>

            {/* static brass rim + marquee bulbs (do not rotate) */}
            <svg viewBox={`0 0 ${SIZE} ${SIZE}`} className="pointer-events-none absolute inset-0 h-full w-full" aria-hidden="true">
                <defs>
                    <linearGradient id="brass" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stopColor="#e8b64c" />
                        <stop offset="0.5" stopColor="#c9922a" />
                        <stop offset="1" stopColor="#8f6314" />
                    </linearGradient>
                </defs>
                <circle cx={CX} cy={CX} r={RIM - 5} fill="none" stroke="url(#brass)" strokeWidth="11" />
                <circle cx={CX} cy={CX} r={RIM - 10.5} fill="none" stroke="rgb(0 0 0 / 0.35)" strokeWidth="1" />
                {Array.from({ length: BULBS }).map((_, i) => {
                    const [bx, by] = point((i * 360) / BULBS, RIM - 5);
                    return (
                        <circle
                            key={i}
                            className={spinning ? 'bulb bulb-fast' : 'bulb'}
                            style={{ animationDelay: `${(i % 4) * 0.26}s` }}
                            cx={bx}
                            cy={by}
                            r="4"
                            fill="#ffe9a8"
                            filter="drop-shadow(0 0 6px rgb(255 197 61 / 0.9))"
                        />
                    );
                })}
            </svg>

            {/* flapper pointer — a proper game-show teardrop, pivoting on its rivet, kicks on every segment */}
            <motion.div
                className="absolute left-1/2 z-10"
                style={{
                    rotate: pointerAngle,
                    width: '13%', // scales with the wheel
                    marginLeft: '-6.5%',
                    top: '-0.5%',
                    transformOrigin: '50% 27%', // pivot on the rivet
                }}
                aria-hidden="true"
            >
                <svg width="100%" viewBox="0 0 44 66" className="drop-shadow-[0_5px_8px_rgb(0_0_0/0.55)]">
                    <defs>
                        <linearGradient id="flapper" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stopColor="#ff8a5c" />
                            <stop offset="0.45" stopColor="#e4572e" />
                            <stop offset="1" stopColor="#a83318" />
                        </linearGradient>
                    </defs>
                    <path
                        d="M22 64 C15 45 4 31 4 18.5 A18 18 0 1 1 40 18.5 C40 31 29 45 22 64 Z"
                        fill="url(#flapper)"
                        stroke="#120e26"
                        strokeWidth="2.5"
                        strokeLinejoin="round"
                    />
                    <circle cx="22" cy="18" r="6.5" fill="#120e26" />
                    <circle cx="19.5" cy="11.5" r="3.5" fill="rgb(255 255 255 / 0.35)" />
                </svg>
            </motion.div>
        </div>
    );
}
