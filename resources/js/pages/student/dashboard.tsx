import { Head } from '@inertiajs/react';
import { CheckCircle2, ClipboardList, Clock } from 'lucide-react';
import { StudyIllustration } from '@/components/illustrations';
import { greeting, timeLeft } from '@/lib/format';

type Props = {
    stats: { open: number; done: number; overdue: number };
    today: {
        id: number;
        course: string | null;
        lecturer: string | null;
        start: string;
        end: string;
        room: string | null;
        color: string | null;
    }[];
    upcoming: {
        id: number;
        title: string;
        course: string | null;
        due_at: string;
        overdue: boolean;
    }[];
};

const card = 'rounded-2xl border border-black/10 bg-card p-5 dark:border-white/10';

export default function StudentDashboard({ stats, today, upcoming }: Props) {
    const summary =
        stats.open === 0
            ? 'Tidak ada tugas yang menunggu. Nikmati harimu.'
            : `${stats.open} tugas belum selesai${stats.overdue > 0 ? `, ${stats.overdue} sudah terlambat` : ''}.`;

    const cards = [
        { label: 'Belum selesai', value: stats.open, Icon: ClipboardList, bad: false },
        { label: 'Selesai', value: stats.done, Icon: CheckCircle2, bad: false },
        { label: 'Terlambat', value: stats.overdue, Icon: Clock, bad: stats.overdue > 0 },
    ];

    return (
        <>
            <Head title="Dashboard Student" />
            <div className="flex flex-col gap-4 p-4">
                <section className="flex items-center justify-between gap-6 overflow-hidden rounded-2xl bg-[#1F6F5C] px-8 py-7 text-white">
                    <div>
                        <h1 className="text-3xl font-extrabold">{greeting()}</h1>
                        <p className="mt-2 max-w-md text-white/90">{summary}</p>
                    </div>
                    <StudyIllustration className="hidden w-60 shrink-0 md:block" />
                </section>

                <div className="grid gap-4 md:grid-cols-3">
                    {cards.map(({ label, value, Icon, bad }) => (
                        <div key={label} className={`${card} flex items-center gap-4`}>
                            <div
                                className={`flex size-11 items-center justify-center rounded-xl ${bad ? 'bg-[#F8DEDA] text-[#8F2B1F]' : 'bg-[#E3F0EB] text-[#14513F]'}`}
                            >
                                <Icon className="size-5" />
                            </div>
                            <div>
                                <div className="text-sm font-semibold text-muted-foreground">{label}</div>
                                <div className="text-2xl font-extrabold">{value}</div>
                            </div>
                        </div>
                    ))}
                </div>

                <div className="grid gap-4 lg:grid-cols-[2fr_1fr]">
                    <section className={card}>
                        <h2 className="mb-3 font-bold">Jadwal hari ini</h2>
                        {today.length === 0 && (
                            <p className="py-6 text-center text-sm text-muted-foreground">
                                Tidak ada kelas hari ini.
                            </p>
                        )}
                        {today.map((s) => (
                            <div key={s.id} className="flex items-center gap-4 border-t border-black/5 py-3 first:border-0 dark:border-white/10">
                                <div className="w-14 text-sm font-bold text-[#1F6F5C]">
                                    {s.start}
                                    <br />
                                    {s.end}
                                </div>
                                <span className="h-9 w-1 rounded" style={{ background: s.color ?? '#1F6F5C' }} />
                                <div>
                                    <div className="font-semibold">{s.course}</div>
                                    <div className="text-sm text-muted-foreground">
                                        {[s.lecturer, s.room].filter(Boolean).join(' · ')}
                                    </div>
                                </div>
                            </div>
                        ))}
                    </section>

                    <section className={card}>
                        <h2 className="mb-3 font-bold">Deadline terdekat</h2>
                        {upcoming.length === 0 && (
                            <p className="py-6 text-center text-sm text-muted-foreground">
                                Belum ada tugas.
                            </p>
                        )}
                        {upcoming.map((a) => (
                            <div key={a.id} className="flex items-center justify-between gap-3 border-t border-black/5 py-3 first:border-0 dark:border-white/10">
                                <div className="min-w-0">
                                    <div className="truncate font-semibold">{a.title}</div>
                                    <div className="truncate text-sm text-muted-foreground">{a.course}</div>
                                </div>
                                <span
                                    className={`shrink-0 rounded-full px-3 py-1 text-xs font-bold ${a.overdue ? 'bg-[#F8DEDA] text-[#8F2B1F]' : 'bg-[#FBEBD2] text-[#7A4A0B]'}`}
                                >
                                    {timeLeft(a.due_at)}
                                </span>
                            </div>
                        ))}
                    </section>
                </div>
            </div>
        </>
    );
}

StudentDashboard.layout = {
    breadcrumbs: [{ title: 'Dashboard Student', href: '/dashboard' }],
};
