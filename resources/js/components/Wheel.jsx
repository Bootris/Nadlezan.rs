import { useEffect, useRef } from 'react';
import { animate, motion, useMotionValue, useReducedMotion } from 'motion/react';

const COLORS = ['#ffc53d', '#e4572e', '#3aafb9', '#7768ae', '#76b041', '#f18701'];
const SIZE = 340;
const CX = SIZE / 2;
const R = SIZE / 2 - 6;
const LABEL_R = R * 0.62;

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

function truncate(name, max = 16) {
    return name.length > max ? `${name.slice(0, max - 1)}…` : name;
}

export default function Wheel({ segments, spinning, targetId, onLanded }) {
    const rotation = useMotionValue(0);
    const controlsRef = useRef(null);
    const audioRef = useRef(null);
    const lastTickIndex = useRef(0);
    const reducedMotion = useReducedMotion();

    const count = Math.max(segments.length, 1);
    const segAngle = 360 / count;

    const tick = () => {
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

        if (targetIndex >= 0) {
            const targetMid = targetIndex * segAngle + segAngle / 2;
            const current = rotation.get();

            if (reducedMotion) {
                rotation.set(((-targetMid % 360) + 360) % 360);
                onLanded?.();
                return;
            }

            const delta = ((((-targetMid - current) % 360) + 360) % 360) + 4 * 360;
            controlsRef.current = animate(rotation, current + delta, {
                duration: 3.4,
                ease: [0.12, 0.8, 0.15, 1],
                onUpdate: (value) => {
                    const idx = Math.floor((((-value % 360) + 360) % 360) / segAngle);
                    if (idx !== lastTickIndex.current) {
                        lastTickIndex.current = idx;
                        tick();
                    }
                },
                onComplete: () => onLanded?.(),
            });
        } else if (spinning && !reducedMotion) {
            controlsRef.current = animate(rotation, rotation.get() + 360, {
                duration: 0.65,
                ease: 'linear',
                repeat: Infinity,
            });
        } else if (!spinning) {
            const current = rotation.get();
            if (current % 360 !== 0 && !reducedMotion) {
                controlsRef.current = animate(rotation, current + 40, { duration: 0.6, ease: 'easeOut' });
            }
        }

        return () => controlsRef.current?.stop();
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [spinning, targetId, segments]);

    return (
        <div className="relative mx-auto w-full max-w-[380px]" role="img" aria-label="Točak sreće nadležnosti">
            {/* marquee bulbs */}
            <div className="absolute inset-0" aria-hidden="true">
                {Array.from({ length: 12 }).map((_, i) => (
                    <span
                        key={i}
                        className="bulb absolute left-1/2 top-1/2 h-2.5 w-2.5 rounded-full bg-marquee shadow-[0_0_10px_rgb(255_197_61/0.9)]"
                        style={{
                            transform: `translate(-50%, -50%) rotate(${i * 30}deg) translateY(calc(-50% - 174px))`,
                            animationDelay: `${(i % 4) * 0.27}s`,
                        }}
                    />
                ))}
            </div>

            {/* pointer */}
            <div
                className="absolute left-1/2 -top-1 z-10 h-7 w-7 -translate-x-1/2 bg-cinnabar drop-shadow-lg"
                style={{ clipPath: 'polygon(0 0, 100% 0, 50% 100%)' }}
                aria-hidden="true"
            />

            <motion.div style={{ rotate: rotation }} className="aspect-square w-full p-3">
                <svg viewBox={`0 0 ${SIZE} ${SIZE}`} className="h-full w-full">
                    <circle cx={CX} cy={CX} r={R + 4} fill="#171331" />
                    {segments.map((segment, i) => {
                        const start = i * segAngle;
                        const end = (i + 1) * segAngle;
                        const mid = start + segAngle / 2;
                        const [lx, ly] = point(mid, LABEL_R);
                        const flip = mid > 90 && mid < 270 ? 180 : 0;
                        return (
                            <g key={`${segment.id}-${i}`}>
                                <path
                                    d={segmentPath(start, end)}
                                    fill={COLORS[i % COLORS.length]}
                                    stroke="#171331"
                                    strokeWidth="2"
                                />
                                <text
                                    x={lx}
                                    y={ly}
                                    transform={`rotate(${mid + flip} ${lx} ${ly})`}
                                    textAnchor="middle"
                                    dominantBaseline="middle"
                                    fill="#171331"
                                    fontSize={count > 8 ? 10 : 12}
                                    fontWeight="700"
                                    fontFamily="var(--font-sans)"
                                >
                                    {truncate(segment.short_name || segment.name)}
                                </text>
                            </g>
                        );
                    })}
                    <circle cx={CX} cy={CX} r={26} fill="#171331" stroke="#ffc53d" strokeWidth="3" />
                    <text
                        x={CX}
                        y={CX + 1}
                        textAnchor="middle"
                        dominantBaseline="middle"
                        fontSize="16"
                        aria-hidden="true"
                    >
                        🎡
                    </text>
                </svg>
            </motion.div>
        </div>
    );
}
