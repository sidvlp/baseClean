document.addEventListener('DOMContentLoaded', () => {
    function removeGeneralTask(element) {
        element.closest('.generalTaskEntry')?.remove();
    }

    function addGeneralTask(e) {
        const collectionHolder = document.querySelector('.' + e.currentTarget.dataset.collectionHolderClass);
        const item = document.createElement('div');

        item.innerHTML = collectionHolder.dataset.prototype.replace(/__name__/g, collectionHolder.dataset.index);

        item.querySelector('.remove_task_btn')?.addEventListener('click', (e) => {
            removeGeneralTask(e.currentTarget);
        });

        collectionHolder.appendChild(item);
        collectionHolder.dataset.index++;
    }

    // Event-Handler für vorhandene Remove-Buttons
    document.querySelectorAll('.remove_task_btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            removeGeneralTask(e.currentTarget);
        });
    });

    // Event-Handler für Add-Buttons
    document.querySelectorAll('.add_task_btn').forEach(btn => {
        btn.addEventListener('click', addGeneralTask);
    });
});
