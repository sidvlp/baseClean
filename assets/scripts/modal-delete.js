document.addEventListener('DOMContentLoaded', () => {
    const deleteButtons = document.querySelectorAll('.delete-btn');
    const modal = document.getElementById('delete-modal');
    const confirmBtn = document.getElementById('confirm-delete');
    const cancelBtn = document.getElementById('cancel-delete');

    let currentForm = null;

    deleteButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const formId = button.getAttribute('data-form-id');
            currentForm = document.getElementById(formId);
            modal.classList.remove('hidden');
        });
    });

    confirmBtn.addEventListener('click', () => {
        currentForm.submit();
        modal.classList.add('hidden');
    });

    cancelBtn.addEventListener('click', () => {
        modal.classList.add('hidden');
        currentForm = null;
    });
});
