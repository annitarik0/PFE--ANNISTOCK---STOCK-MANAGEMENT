import './bootstrap';
import '@fontsource-variable/inter';
import '@fontsource-variable/fraunces';

import Alpine from 'alpinejs';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

// Chart defaults in the Midnight Gold palette.
const css = (name) => `rgb(${getComputedStyle(document.documentElement).getPropertyValue(name).trim()})`;
Chart.defaults.color = css('--muted');
Chart.defaults.borderColor = 'rgba(46, 61, 94, 0.6)';
Chart.defaults.font.family = '"Inter Variable", Inter, system-ui, sans-serif';
Chart.defaults.font.size = 12;
Chart.defaults.plugins.legend.labels.boxWidth = 10;
Chart.defaults.plugins.legend.labels.boxHeight = 10;
Chart.defaults.plugins.tooltip.backgroundColor = '#0B1220';
Chart.defaults.plugins.tooltip.borderColor = 'rgba(212, 168, 75, 0.5)';
Chart.defaults.plugins.tooltip.borderWidth = 1;
Chart.defaults.plugins.tooltip.padding = 10;
Chart.defaults.plugins.tooltip.titleColor = '#F5F1E8';
Chart.defaults.plugins.tooltip.bodyColor = '#F5F1E8';
if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    Chart.defaults.animation = false;
}
window.Chart = Chart;
window.palette = { gold: '#D4A84B', cream: '#F5F1E8', muted: '#A9B1C3', info: '#7FB2F0', success: '#4FC28B', danger: '#F07A6E', warning: '#F0A35A', line: '#2E3D5E' };

// Top-bar quick search.
Alpine.data('quickSearch', () => ({
    q: '',
    results: [],
    open: false,
    active: -1,
    timer: null,
    fetch() {
        clearTimeout(this.timer);
        if (this.q.trim().length < 2) { this.results = []; this.open = false; return; }
        this.timer = setTimeout(async () => {
            const { data } = await window.axios.get('/api/search', { params: { q: this.q } });
            this.results = data.results;
            this.active = -1;
            this.open = true;
        }, 180);
    },
    move(step) {
        if (!this.results.length) return;
        this.active = (this.active + step + this.results.length) % this.results.length;
    },
    go() {
        if (this.active >= 0 && this.results[this.active]) {
            window.location = this.results[this.active].url;
        } else {
            this.$root.querySelector('form').submit();
        }
    },
}));

// Order form: lines of product + quantity with a live total.
Alpine.data('orderForm', (products, old = []) => ({
    products,
    lines: old.length ? old : [{ product: '', qty: 1 }],
    add() { this.lines.push({ product: '', qty: 1 }); },
    remove(i) { this.lines.splice(i, 1); if (!this.lines.length) this.add(); },
    find(id) { return this.products.find((p) => String(p.id) === String(id)); },
    lineTotal(line) { const p = this.find(line.product); return p ? p.price * (Number(line.qty) || 0) : 0; },
    get total() { return this.lines.reduce((sum, l) => sum + this.lineTotal(l), 0); },
    over(line) { const p = this.find(line.product); return p && Number(line.qty) > p.stock; },
    money(v) { return '$' + v.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
}));

window.Alpine = Alpine;
Alpine.start();

// Charts are described with data attributes so pages need no inline scripts.
const builders = {
    trend(el, d) {
        const ctx = el.getContext('2d');
        const fill = ctx.createLinearGradient(0, 0, 0, el.clientHeight || 260);
        fill.addColorStop(0, 'rgba(212, 168, 75, 0.9)');
        fill.addColorStop(1, 'rgba(212, 168, 75, 0.25)');
        return {
            data: {
                labels: d.labels,
                datasets: [
                    { type: 'bar', label: 'Revenue', data: d.revenue, backgroundColor: fill, borderColor: window.palette.gold, borderWidth: 1, borderRadius: 6, yAxisID: 'y', maxBarThickness: 38 },
                    { type: 'line', label: 'Orders', data: d.orders, borderColor: window.palette.cream, backgroundColor: window.palette.cream, cubicInterpolationMode: 'monotone', pointRadius: 3, pointHoverRadius: 5, borderWidth: 2, yAxisID: 'y1' },
                ],
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: { legend: { position: 'bottom', align: 'start' }, tooltip: { callbacks: { label: (c) => c.dataset.label === 'Revenue' ? ` Revenue: $${c.parsed.y.toLocaleString('en-US')}` : ` Orders: ${c.parsed.y}` } } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, ticks: { callback: (v) => '$' + Number(v).toLocaleString('en-US') }, grid: { color: 'rgba(46, 61, 94, 0.5)' } },
                    y1: { beginAtZero: true, position: 'right', grid: { display: false }, ticks: { precision: 0 } },
                },
            },
        };
    },
    doughnut(el, d) {
        const colors = ['#D4A84B', '#F5F1E8', '#7FB2F0', '#4FC28B', '#F0A35A', '#A9B1C3'];
        return {
            type: 'doughnut',
            data: { labels: d.labels, datasets: [{ data: d.values, backgroundColor: colors, borderColor: '#1E2A44', borderWidth: 3, hoverOffset: 6 }] },
            options: { maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } },
        };
    },
};

document.querySelectorAll('canvas[data-chart]').forEach((el) => {
    const build = builders[el.dataset.chart];
    if (build) new Chart(el, build(el, JSON.parse(el.dataset.values)));
});
