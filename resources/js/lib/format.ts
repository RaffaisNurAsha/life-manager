export function rupiah(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
}

export function greeting(): string {
    const hour = new Date().getHours();

    if (hour < 11) return 'Selamat pagi';
    if (hour < 15) return 'Selamat siang';
    if (hour < 19) return 'Selamat sore';

    return 'Selamat malam';
}

export function timeLeft(iso: string): string {
    const diff = new Date(iso).getTime() - Date.now();
    const abs = Math.abs(diff);
    const days = Math.floor(abs / 86_400_000);
    const hours = Math.floor((abs % 86_400_000) / 3_600_000);
    const text =
        days > 0
            ? `${days} hari${hours ? ` ${hours} jam` : ''}`
            : `${Math.max(hours, 1)} jam`;

    return diff < 0 ? `Terlambat ${text}` : `Sisa ${text}`;
}
