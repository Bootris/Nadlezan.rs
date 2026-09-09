export default function ObjectTypeGrid({ types, selected, onSelect, disabled }) {
    return (
        <div className="grid grid-cols-3 gap-2 min-[420px]:grid-cols-4 sm:grid-cols-5">
            {types.map((type) => {
                const isActive = selected?.id === type.id;
                return (
                    <button
                        key={type.id}
                        type="button"
                        disabled={disabled}
                        onClick={() => onSelect(isActive ? null : type)}
                        aria-pressed={isActive}
                        className={`flex min-h-[5.25rem] flex-col items-center justify-center gap-1.5 rounded-xl border px-1.5 py-3 text-center transition-all duration-150 sm:px-2
                            focus-visible:outline-2 focus-visible:outline-marquee disabled:opacity-40
                            ${
                                isActive
                                    ? '-rotate-1 border-marquee bg-marquee/15 text-marquee shadow-[0_0_24px_rgb(255_197_61/0.3)]'
                                    : 'border-kulisa-2 bg-kulisa text-svetlo hover:-translate-y-0.5 hover:border-sivo'
                            }`}
                    >
                        <span className="text-2xl" aria-hidden="true">
                            {type.icon}
                        </span>
                        <span className="text-[11px] font-medium leading-tight sm:text-xs">{type.name_sr}</span>
                    </button>
                );
            })}
        </div>
    );
}
