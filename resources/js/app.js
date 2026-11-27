import Chart from 'chart.js/auto';
import {
    createIcons,
    LayoutDashboard,
    UserRound,
    UsersRound,
    Building2,
    BriefcaseBusiness,
    BadgeCheck,
    Tags,
    Wallet,
    Heart,
    FileWarning,
    ArrowUpRight,
    Hospital,
    ReceiptText,
    ChartNoAxesColumnIncreasing,
    LogOut,
    Circle,
} from 'lucide';

createIcons({
    icons: {
        LayoutDashboard,
        UserRound,
        UsersRound,
        Building2,
        BriefcaseBusiness,
        BadgeCheck,
        Tags,
        Wallet,
        Heart,
        FileWarning,
        ArrowUpRight,
        Hospital,
        ReceiptText,
        ChartNoAxesColumnIncreasing,
        LogOut,
        Circle,
    },
});

const closeNavigation = () => {
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const trigger = document.querySelector('[data-menu-open]');

    sidebar?.classList.remove('is-open');
    backdrop?.classList.remove('is-visible');
    trigger?.setAttribute('aria-expanded', 'false');
};

document.querySelector('[data-menu-open]')?.addEventListener('click', (event) => {
    const trigger = event.currentTarget;
    const sidebar = document.querySelector('.sidebar');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const isOpen = sidebar?.classList.toggle('is-open') ?? false;

    backdrop?.classList.toggle('is-visible', isOpen);
    trigger.setAttribute('aria-expanded', String(isOpen));
});

document.querySelector('[data-menu-close]')?.addEventListener('click', closeNavigation);
document.querySelectorAll('.sidebar a').forEach((link) => link.addEventListener('click', closeNavigation));
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeNavigation();
    }
});

document.querySelector('[data-password-toggle]')?.addEventListener('click', (event) => {
    const button = event.currentTarget;
    const input = document.querySelector('#password');
    const showingPassword = input.type === 'password';

    input.type = showingPassword ? 'text' : 'password';
    button.textContent = showingPassword ? 'Sembunyikan' : 'Lihat';
    button.setAttribute('aria-label', showingPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi');
});

const confirmDialog = document.querySelector('[data-confirm-dialog]');
let pendingDeleteForm;

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        pendingDeleteForm = form;
        confirmDialog?.showModal();
    });
});

confirmDialog?.addEventListener('close', () => {
    if (confirmDialog.returnValue === 'confirm' && pendingDeleteForm) {
        pendingDeleteForm.dataset.confirmed = 'true';
        pendingDeleteForm.requestSubmit();
    }

    pendingDeleteForm = null;
});

document.querySelector('[data-motion-toggle]')?.addEventListener('click', (event) => {
    const button = event.currentTarget;
    const paused = document.body.classList.toggle('motion-paused');

    button.setAttribute('aria-pressed', String(paused));
    button.textContent = paused ? 'Lanjutkan animasi' : 'Jeda animasi';
});

document.querySelector('[data-print]')?.addEventListener('click', () => window.print());

document.querySelector('[data-export-csv]')?.addEventListener('click', () => {
    const table = document.querySelector('[data-export-table] table');
    if (!table) return;

    const rows = [...table.rows].map((row) => [...row.cells]
        .map((cell) => {
            const value = cell.innerText.trim();
            const safeValue = /^[=+\-@\t\r]/.test(value) ? `'${value}` : value;

            return `"${safeValue.replaceAll('"', '""')}"`;
        }).join(','));
    const blob = new Blob([`\ufeff${rows.join('\r\n')}`], { type: 'text/csv;charset=utf-8' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${document.querySelector('.report-code')?.textContent.trim() || 'laporan'}-${new Date().toISOString().slice(0, 7)}.csv`;
    link.click();
    URL.revokeObjectURL(link.href);
});

const divisionData = document.querySelector('[data-chart="divisions"]');
if (divisionData) {
    const { labels, values } = JSON.parse(divisionData.textContent);
    const chartCanvas = document.querySelector('#division-chart');

    new Chart(chartCanvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Premi rutin (Rp)',
                data: values,
                backgroundColor: ['#0f766e', '#6ee7b7', '#318f87', '#a4d8cb'],
                borderRadius: 5,
                maxBarThickness: 46,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (item) => `Rp ${new Intl.NumberFormat('id-ID').format(item.raw)}` } },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#718792' } },
                y: { beginAtZero: true, grid: { color: '#edf1f2' }, border: { display: false }, ticks: { color: '#718792', callback: (value) => new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value) } },
            },
        },
    });
}

const splitCanvas = document.querySelector('#split-chart');
if (splitCanvas) {
    new Chart(splitCanvas, {
        type: 'doughnut',
        data: {
            labels: ['Perusahaan 60%', 'Pegawai 40%'],
            datasets: [{ data: [60, 40], backgroundColor: ['#0f766e', '#6ee7b7'], borderWidth: 0, hoverOffset: 3 }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '68%',
            plugins: { legend: { display: false } },
        },
    });
}
