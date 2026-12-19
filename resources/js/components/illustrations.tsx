type Props = { className?: string };

export function StudyIllustration({ className }: Props) {
    return (
        <svg
            className={className}
            viewBox="0 0 260 170"
            role="img"
            aria-label="Ilustrasi meja belajar dengan buku, laptop, dan kalender"
        >
            <rect x="10" y="130" width="240" height="9" rx="4.5" fill="#0F241D" />
            <rect x="24" y="114" width="76" height="16" rx="4" fill="#E8A83A" />
            <rect x="32" y="98" width="64" height="16" rx="4" fill="#D9774F" />
            <rect x="28" y="82" width="70" height="16" rx="4" fill="#CFE5DC" />
            <path d="M60 78 90 48l8 8-30 30-11 3z" fill="#E8A83A" />
            <rect x="118" y="64" width="104" height="54" rx="7" fill="#F6F4EF" />
            <rect x="108" y="118" width="124" height="12" rx="5" fill="#CFE5DC" />
            <rect x="130" y="76" width="44" height="7" rx="3" fill="#1F6F5C" />
            <rect x="130" y="90" width="72" height="5" rx="2.5" fill="#B9C9C2" />
            <rect x="130" y="100" width="58" height="5" rx="2.5" fill="#B9C9C2" />
            <rect x="190" y="10" width="52" height="46" rx="8" fill="#fff" />
            <path d="M190 18a8 8 0 0 1 8-8h36a8 8 0 0 1 8 8v8h-52z" fill="#D9774F" />
            <path
                d="m204 42 7 7 13-14"
                stroke="#1F6F5C"
                strokeWidth="4"
                fill="none"
                strokeLinecap="round"
                strokeLinejoin="round"
            />
        </svg>
    );
}

const coins: [number, number][] = [
    [22, 118], [22, 106], [22, 94],
    [74, 118], [74, 106], [74, 94], [74, 82], [74, 70],
];

export function FinanceIllustration({ className }: Props) {
    return (
        <svg
            className={className}
            viewBox="0 0 260 170"
            role="img"
            aria-label="Ilustrasi celengan dan tumpukan koin"
        >
            <rect x="10" y="130" width="240" height="9" rx="4.5" fill="#2B2112" />
            {coins.map(([x, y]) => (
                <rect
                    key={`${x}-${y}`}
                    x={x}
                    y={y}
                    width="46"
                    height="12"
                    rx="6"
                    fill="#E8A83A"
                    stroke="#B87D14"
                    strokeWidth="2"
                />
            ))}
            <ellipse cx="192" cy="96" rx="46" ry="33" fill="#F2B8A2" />
            <path d="M170 68l-4-16 18 8z" fill="#E59A82" />
            <ellipse cx="236" cy="100" rx="9" ry="12" fill="#E59A82" />
            <circle cx="216" cy="88" r="3" fill="#2B2112" />
            <rect x="166" y="118" width="12" height="12" rx="4" fill="#E59A82" />
            <rect x="206" y="118" width="12" height="12" rx="4" fill="#E59A82" />
            <path d="M180 68h24" stroke="#B8604A" strokeWidth="4" strokeLinecap="round" />
            <path
                d="M146 92c-10-4-12 6-4 8"
                stroke="#E59A82"
                strokeWidth="3"
                fill="none"
                strokeLinecap="round"
            />
            <circle cx="192" cy="40" r="12" fill="#E8A83A" stroke="#B87D14" strokeWidth="2" />
        </svg>
    );
}
