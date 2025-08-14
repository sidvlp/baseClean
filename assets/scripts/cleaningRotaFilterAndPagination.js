document.addEventListener('DOMContentLoaded', () => {

    const cleaningRotas = document.querySelectorAll('.rota-card');
    const perPage = 10;
    let currentPage = 1;
    const paginationContainer = document.getElementById('pagination');

    function showPage(page) {
        currentPage = page;
        const visibleCards = getVisibleCards();
        const start = (page - 1) * perPage;
        const end = start + perPage;

        cleaningRotas.forEach(card => {
            card.style.display = 'none';
        });

        visibleCards.slice(start, end).forEach(card => {
            card.style.display = '';
        });

        updatePaginationButtons();
    }

    function getVisibleCards() {
        return Array.from(cleaningRotas).filter(card => {
            return card.dataset.visible !== 'false';
        });
    }

    function updatePaginationButtons() {
        paginationContainer.innerHTML = '';
        const visibleCards = getVisibleCards();
        const totalPages = Math.ceil(visibleCards.length / perPage);

        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.className =
                'px-3 py-1 rounded ' +
                (i === currentPage
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300');

            button.addEventListener('click', () => showPage(i));
            paginationContainer.appendChild(button);
        }
    }

    const checkbox = document.getElementById('filter-active');
    checkbox.addEventListener('change', function() {
        const today = new Date().toISOString().split('T')[0];

        cleaningRotas.forEach(card => {
            const validUntil = card.dataset.validUntil;
            const isActive = validUntil >= today;

            if (checkbox.checked && !isActive) {
                card.dataset.visible = 'false';
            } else {
                card.dataset.visible = 'true';
            }
        });

        currentPage = 1;
        showPage(currentPage);
    });

    cleaningRotas.forEach(card => {
        card.dataset.visible = 'true';
    });
    showPage(currentPage);
});
