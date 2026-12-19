import { Head } from '@inertiajs/react';

export default function ComingSoon({ title }: { title: string }) {
    return (
        <>
            <Head title={title} />
            <div className="flex flex-1 flex-col items-center justify-center gap-2 p-10 text-center">
                <h1 className="text-2xl font-bold">{title}</h1>
                <p className="max-w-sm text-muted-foreground">
                    Halaman ini sedang disiapkan dan akan dibangun pada tahap
                    berikutnya.
                </p>
            </div>
        </>
    );
}

ComingSoon.layout = {
    breadcrumbs: [{ title: 'Segera hadir', href: '/dashboard' }],
};
