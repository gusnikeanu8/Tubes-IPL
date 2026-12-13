const SIDEBAR_STORAGE_KEY = 'jm_sidebar_collapsed';

const initSidebarDrawer = () => {
    const shell = document.querySelector('.app-shell');
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.querySelector('[data-sidebar-toggle]');
    const desktopToggleBtn = document.querySelector('[data-desktop-sidebar-toggle]');
    const backdrop = document.querySelector('[data-sidebar-close]');

    if (!sidebar) {
        return;
    }

    if (toggleBtn && backdrop) {
        const setMobileOpen = (isOpen) => {
            sidebar.classList.toggle('is-open', isOpen);
            backdrop.classList.toggle('is-open', isOpen);
            toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        };

        toggleBtn.addEventListener('click', () => {
            setMobileOpen(!sidebar.classList.contains('is-open'));
        });

        backdrop.addEventListener('click', () => setMobileOpen(false));
    }

    if (shell && desktopToggleBtn) {
        const applyCollapsed = (collapsed) => {
            shell.classList.toggle('is-sidebar-collapsed', collapsed);
            desktopToggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        };

        try {
            if (window.localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1') {
                applyCollapsed(true);
            }
        } catch {
            // Abaikan jika storage diblokir
        }

        desktopToggleBtn.addEventListener('click', () => {
            const nextCollapsed = !shell.classList.contains('is-sidebar-collapsed');
            applyCollapsed(nextCollapsed);
            try {
                window.localStorage.setItem(SIDEBAR_STORAGE_KEY, nextCollapsed ? '1' : '0');
            } catch {
                // Abaikan jika storage diblokir
            }
        });
    }
};

const initDonutChart = () => {
    const container = document.querySelector('[data-donut-chart]');
    if (!container) {
        return;
    }

    const centerValue = container.querySelector('[data-donut-center-value]');
    const centerLabel = container.querySelector('[data-donut-center-label]');
    const segments = container.querySelectorAll('[data-donut-segment]');
    const legends = container.querySelectorAll('[data-donut-legend]');

    if (!centerValue || !centerLabel) {
        return;
    }

    const defaultValue = centerValue.dataset.defaultValue || centerValue.textContent;
    const defaultLabel = centerLabel.dataset.defaultLabel || centerLabel.textContent;

    const activate = (key) => {
        segments.forEach((seg) => {
            const match = seg.dataset.donutSegment === key;
            seg.classList.toggle('is-active', match);
            seg.style.opacity = key && !match ? '0.45' : '1';
        });

        legends.forEach((item) => {
            const match = item.dataset.donutLegend === key;
            item.classList.toggle('is-active', match);
            if (match) {
                centerValue.textContent = item.dataset.value || defaultValue;
                centerLabel.textContent = item.dataset.label || defaultLabel;
            }
        });

        if (!key) {
            centerValue.textContent = defaultValue;
            centerLabel.textContent = defaultLabel;
        }
    };

    [...segments, ...legends].forEach((el) => {
        const key = el.dataset.donutSegment || el.dataset.donutLegend;
        el.addEventListener('mouseenter', () => activate(key));
        el.addEventListener('mouseleave', () => activate(''));
    });
};

const initTrendChart = () => {
    const container = document.querySelector('[data-trend-chart]');
    if (!container) {
        return;
    }

    const tooltipValue = container.querySelector('[data-trend-tooltip-value]');
    const tooltipLabel = container.querySelector('[data-trend-tooltip-label]');
    const points = container.querySelectorAll('[data-trend-point]');

    if (!tooltipValue || !tooltipLabel || points.length === 0) {
        return;
    }

    const selectPoint = (activePoint) => {
        points.forEach((pt) => pt.classList.toggle('is-active', pt === activePoint));
        tooltipValue.textContent = activePoint.dataset.value || '';
        tooltipLabel.textContent = activePoint.dataset.label || '';
    };

    points.forEach((pt) => {
        pt.addEventListener('mouseenter', () => selectPoint(pt));
        pt.addEventListener('focus', () => selectPoint(pt));
    });
};

export const initDashboard = () => {
    initSidebarDrawer();
    initDonutChart();
    initTrendChart();
};
