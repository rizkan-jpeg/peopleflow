import './bootstrap';

// Mobile sidebar toggle (starter kit).
const sidebar = document.getElementById('sidebar');
const scrim = document.getElementById('scrim');
const toggle = (open) => {
    sidebar?.classList.toggle('-translate-x-full', !open);
    if (scrim) scrim.hidden = !open;
};
document.getElementById('menu-btn')?.addEventListener('click', () => toggle(true));
scrim?.addEventListener('click', () => toggle(false));

// Confirm destructive actions: <form data-confirm="...">
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

// <select data-autosubmit> submits its form on change.
document.addEventListener('change', (e) => {
    if (e.target.matches('[data-autosubmit]')) e.target.form.requestSubmit();
});

// Live clock on the attendance card.
document.querySelectorAll('[data-clock]').forEach((el) => {
    const tick = () => { const d = new Date(); el.textContent = String(d.getHours()).padStart(2, '0') + '.' + String(d.getMinutes()).padStart(2, '0'); };
    setInterval(tick, 10000);
});
