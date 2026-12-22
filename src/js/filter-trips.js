// Hämtar filterknappar, griden med resor och statusfältet som visar hur många resor som visas just nu
const filterButtons = document.querySelectorAll('.filter-btn');
const tripsGrid = document.getElementById('trips-grid');
const filterStatus = document.getElementById('filter-status');

// Kör bara koden på de sidor som faktiskt har knapparna och griden med resor
if (filterButtons.length && tripsGrid) {
    const tripCards = tripsGrid.querySelectorAll('.card');

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.dataset.filter;
            let visibleCount = 0;

            // Hämtar den knappen som trycktes och sätter den som aktiv samt uppdaterar aria-pressed
            filterButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-pressed', String(isActive));
            });

            // Visar enbart de kort som matchar den valda kategorin och döljer resterande
            tripCards.forEach((card) => {
                const show = filter === 'all' || card.dataset.category === filter;
                card.hidden = !show;
                if (show) visibleCount++;
            });

            // Uppdaterar statusfältet för hur många resor som visas
            if (filterStatus) {
                const label = visibleCount === 1 ? 'cykelresa' : 'cykelresor';
                filterStatus.textContent = `Visar ${visibleCount} ${label}`;
            }
        });
    });
}