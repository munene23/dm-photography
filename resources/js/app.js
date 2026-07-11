document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.tab-btn');
    const cards = document.querySelectorAll('.photo-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const selected = tab.dataset.category;

            // Filter cards
            cards.forEach(card => {
                const match = selected === 'all' || card.dataset.category === selected;
                card.classList.toggle('hidden', !match);
            });
        });
    });
});
