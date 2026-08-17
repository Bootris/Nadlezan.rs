export default function ObjectTypeGrid({ types, selected, onSelect, disabled }) {
    return (
        <div className="grid grid-cols-3 sm:grid-cols-5 gap-2">
            {types.map((type) => {
                const isActive = selected?.id === type.id;
                return (
                    <button
                        key={type.id}
                        type="button"
                        disabled={disabled}
                        onClick={() => onSelect(isActive ? null : type)}
                        aria-pressed={isActive}
                        className={`flex flex-col items-center gap-1.5 rounded-xl border px-2 py-3 text-center transition-all
                            focus-visible:outline-2 focus-visible:outline-marquee disabled:opacity-40
                            ${
                                isActive
                                    ? 'border-marquee bg-marquee/15 text-marquee shadow-[0_0_20px_rgb(255_197_61/0.25)]'
                                    : 'border-kulisa-2 bg-kulisa hover:border-sivo text-svetlo'
                            }`}
                    >
                        <span className="text-2xl" aria-hidden="true">
                            {type.icon}
                        </span>
                        <span className="text-[11px] leading-tight font-medium">{type.name_sr}</span>
                    </button>
                );
            })}
        </div>
    );
}
