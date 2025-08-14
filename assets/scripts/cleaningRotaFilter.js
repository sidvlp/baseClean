document.addEventListener('DOMContentLoaded', () => {
    const cleaningRotas = document.querySelectorAll('.rota-card');
    const checkbox = document.getElementById('filter-active');

    checkbox.addEventListener('change', function() {
        const today = new Date().toISOString().split('T')[0];

        cleaningRotas.forEach(card => {
            const validUntil = card.dataset.validUntil;
            const isActive = validUntil >= today;

            if (checkbox.checked && !isActive) {
                card.style.display = 'none';
            } else {
                card.style.display = '';
            }
        });
    });

    cleaningRotas.forEach(card => {
        card.style.display = '';
    });
});
