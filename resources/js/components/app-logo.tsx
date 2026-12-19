import AppLogoIcon from '@/components/app-logo-icon';

export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square size-8 items-center justify-center rounded-lg bg-[#E8A83A] text-[#17352C]">
                <AppLogoIcon className="size-5 fill-current" />
            </div>
            <div className="ml-1 grid flex-1 text-left text-sm leading-tight">
                <span className="truncate font-semibold">Personal Life</span>
                <span className="truncate text-xs text-sidebar-foreground/70">
                    Management System
                </span>
            </div>
        </>
    );
}
