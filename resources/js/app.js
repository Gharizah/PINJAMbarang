// PINJAMbarang — vanilla JS (tanpa Alpine) + Chart.js.

import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', function () {
    // Sidebar responsif
    const shell = document.getElementById('app-shell');
    const overlay = document.getElementById('sidebar-overlay');

    function openSidebar() {
        shell?.classList.add('sidebar-open');
        if (overlay) { overlay.hidden = false; }
    }
    function closeSidebar() {
        shell?.classList.remove('sidebar-open');
        if (overlay) { overlay.hidden = true; }
    }

    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            shell?.classList.contains('sidebar-open') ? closeSidebar() : openSidebar();
        });
    });
    overlay?.addEventListener('click', closeSidebar);

    // Notifikasi dropdown
    document.querySelectorAll('[data-notif-toggle]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const menu = btn.parentElement?.querySelector('[data-notif-menu]');
            if (menu) { menu.hidden = !menu.hidden; }
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('[data-notif-menu]').forEach((menu) => { menu.hidden = true; });
    });

    // Modal konfirmasi
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) { modal.style.display = 'flex'; modal.hidden = false; }
    }
    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) { modal.style.display = 'none'; modal.hidden = true; }
    }

    document.querySelectorAll('[data-dialog-open]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.getAttribute('data-dialog-open')));
    });
    document.querySelectorAll('[data-dialog-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.getAttribute('data-dialog-close')));
    });
    document.querySelectorAll('[data-confirm-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => { if (event.target === modal) { modal.style.display = 'none'; modal.hidden = true; } });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-confirm-modal]').forEach((modal) => { modal.style.display = 'none'; modal.hidden = true; });
            closeSidebar();
        }
    });

    // ============================================================
    // Chart.js — render chart pada canvas dengan data-* (dashboard admin)
    // ============================================================
    document.querySelectorAll('[data-chart]').forEach((canvas) => {
        let labels = [];
        let values = [];
        try { labels = JSON.parse(canvas.dataset.labels || '[]'); } catch (e) { labels = []; }
        try { values = JSON.parse(canvas.dataset.values || '[]'); } catch (e) { values = []; }

        const type = canvas.dataset.chart || 'doughnut';
        const palette = ['#2563EB', '#D97706', '#16A34A', '#DC2626', '#0F214D', '#64748B'];

        new Chart(canvas, {
            type,
            data: {
                labels,
                datasets: [{
                    label: canvas.dataset.title || '',
                    data: values,
                    backgroundColor: type === 'bar' ? palette[0] : palette,
                    borderWidth: type === 'doughnut' || type === 'pie' ? 0 : 1,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } } },
                scales: type === 'bar' ? { y: { beginAtZero: true, ticks: { precision: 0 } } } : {},
            },
        });
    });
});
