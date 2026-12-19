import { Link } from '@inertiajs/react';
import {
    Bell,
    BookOpen,
    CalendarDays,
    ClipboardCheck,
    History,
    LayoutDashboard,
    Target,
    Users,
    Wallet,
    Wrench,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import type { NavGroup } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

const groups: NavGroup[] = [
    {
        label: 'Student Management',
        items: [
            { title: 'Dashboard Student', href: '/dashboard', icon: LayoutDashboard },
            { title: 'Jadwal', href: '/student/schedule', icon: CalendarDays },
            { title: 'Mata Kuliah', href: '/student/courses', icon: BookOpen },
            { title: 'Dosen', href: '/student/lecturers', icon: Users },
            { title: 'Tugas', href: '/student/assignments', icon: ClipboardCheck },
            { title: 'Riwayat Tugas', href: '/student/history', icon: History },
        ],
    },
    {
        label: 'Personal Finance',
        items: [
            { title: 'Dashboard Finance', href: '/finance', icon: LayoutDashboard },
            { title: 'Arus Kas', href: '/finance/cashflow', icon: Wallet },
            { title: 'Tujuan Tabungan', href: '/finance/savings', icon: Target },
            { title: 'Catatan Perawatan', href: '/finance/care', icon: Wrench },
        ],
    },
    {
        label: 'Umum',
        items: [{ title: 'Notifikasi', href: '/notifications', icon: Bell }],
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain groups={groups} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
