import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('adminLayout', () => ({
    mobileOpen: false,
    desktopCollapsed: document.documentElement.dataset.adminSidebarCollapsed === 'true',
    isDesktop: window.matchMedia('(min-width: 1024px)').matches,
    theme: document.documentElement.dataset.adminTheme,
    sidebarLabel: null,

    updateViewport() {
        this.isDesktop = window.matchMedia('(min-width: 1024px)').matches;
        this.sidebarLabel = null;

        if (this.isDesktop) {
            this.mobileOpen = false;
        }
    },

    toggleNavigation() {
        if (this.isDesktop) {
            this.desktopCollapsed = !this.desktopCollapsed;
            document.documentElement.dataset.adminSidebarCollapsed = String(this.desktopCollapsed);
            this.sidebarLabel = null;

            try {
                localStorage.setItem('strokedetect-admin-sidebar-collapsed', String(this.desktopCollapsed));
            } catch {
                // Keep the current sidebar mode when storage is unavailable.
            }
        } else {
            this.mobileOpen = !this.mobileOpen;
        }
    },

    showSidebarLabel(item) {
        if (this.isDesktop && this.desktopCollapsed) {
            const { top, height } = item.getBoundingClientRect();
            this.sidebarLabel = { text: item.dataset.sidebarLabel, center: top + height / 2 };
        }
    },

    closeMobileNavigation() {
        if (this.mobileOpen) {
            this.mobileOpen = false;
            this.$refs.navigationToggle.focus();
        }
    },

    toggleTheme() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.adminTheme = this.theme;

        try {
            localStorage.setItem('strokedetect-admin-theme', this.theme);
        } catch {
            // Keep the current theme when storage is unavailable.
        }
    },
}));

Alpine.start();
