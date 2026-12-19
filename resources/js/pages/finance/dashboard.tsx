import { Head } from '@inertiajs/react';
import { FinanceIllustration } from '@/components/illustrations';
import { rupiah } from '@/lib/format';

type Props = {
    month: string;
    summary: { income: number; expense: number; net: number; savings: number };
    byCategory: { name: string; total: number }[];
    goals: { id: number; name: string; target: number; balance: number }[];
    care: { id: number; name: string; category: string | null; when: string }[];
};

const card = 'rounded-2xl border border-black/10 bg-card p-5 dark:border-white/10';

function Bar({ value, max }: { value: number; max: number }) {
    const width = max > 0 ? Math.min(100, Math.round((value / max) * 100)) : 0;

    return (
        <div className="h-2 overflow-hidden rounded-full bg-black/10 dark:bg-white/15">
            <div className="h-full rounded-full bg-[#1F6F5C]" style={{ width: `${width}%` }} />
        </div>
    );
}

export default function FinanceDashboard({ month, summary, byCategory, goals, care }: Props) {
    const maxCategory = Math.max(0, ...byCategory.map((c) => c.total));

    const cards = [
        { label: 'Pemasukan', value: summary.income },
        { label: 'Pengeluaran', value: summary.expense },
        { label: 'Total tabungan', value: summary.savings },
    ];

    return (
        <>
            <Head title="Dashboard Finance" />
            <div className="flex flex-col gap-4 p-4">
                <section className="flex items-center justify-between gap-6 overflow-hidden rounded-2xl bg-[#F1DFB8] px-8 py-7 text-[#2B2112]">
                    <div>
                        <div className="text-sm font-semibold text-[#5A4A2A]">Bersih bulan ini · {month}</div>
                        <h1 className="mt-1 text-4xl font-extrabold">{rupiah(summary.net)}</h1>
                        <p className="mt-2 max-w-md">
                            Pemasukan {rupiah(summary.income)} dikurangi pengeluaran {rupiah(summary.expense)}.
                        </p>
                    </div>
                    <FinanceIllustration className="hidden w-60 shrink-0 md:block" />
                </section>

                <div className="grid gap-4 md:grid-cols-3">
                    {cards.map((c) => (
                        <div key={c.label} className={card}>
                            <div className="text-sm font-semibold text-muted-foreground">{c.label}</div>
                            <div className="mt-1 text-2xl font-extrabold">{rupiah(c.value)}</div>
                        </div>
                    ))}
                </div>

                <div className="grid gap-4 lg:grid-cols-3">
                    <section className={card}>
                        <h2 className="mb-3 font-bold">Pengeluaran per kategori</h2>
                        {byCategory.length === 0 && (
                            <p className="py-6 text-center text-sm text-muted-foreground">Belum ada pengeluaran bulan ini.</p>
                        )}
                        {byCategory.map((c) => (
                            <div key={c.name} className="mb-3">
                                <div className="mb-1 flex justify-between text-sm">
                                    <span>{c.name}</span>
                                    <b>{rupiah(c.total)}</b>
                                </div>
                                <Bar value={c.total} max={maxCategory} />
                            </div>
                        ))}
                    </section>

                    <section className={card}>
                        <h2 className="mb-3 font-bold">Tujuan tabungan</h2>
                        {goals.length === 0 && (
                            <p className="py-6 text-center text-sm text-muted-foreground">Belum ada tujuan tabungan.</p>
                        )}
                        {goals.map((g) => (
                            <div key={g.id} className="mb-3">
                                <div className="mb-1 flex justify-between text-sm">
                                    <span>{g.name}</span>
                                    <b>{rupiah(g.balance)}</b>
                                </div>
                                <Bar value={g.balance} max={g.target} />
                            </div>
                        ))}
                    </section>

                    <section className={card}>
                        <h2 className="mb-3 font-bold">Catatan perawatan</h2>
                        {care.length === 0 && (
                            <p className="py-6 text-center text-sm text-muted-foreground">Belum ada catatan.</p>
                        )}
                        {care.map((r) => (
                            <div key={r.id} className="flex items-center justify-between gap-3 border-t border-black/5 py-3 first:border-0 dark:border-white/10">
                                <div>
                                    <div className="font-semibold">{r.name}</div>
                                    <div className="text-sm text-muted-foreground">{r.category}</div>
                                </div>
                                <span className="shrink-0 rounded-full bg-[#ECEAE3] px-3 py-1 text-xs font-bold text-[#3B423D]">
                                    {r.when}
                                </span>
                            </div>
                        ))}
                    </section>
                </div>
            </div>
        </>
    );
}

FinanceDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard Finance', href: '/finance' }],
};
