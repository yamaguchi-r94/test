document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.js-delete-btn');
    const modal = document.getElementById('delete-modal');
    const okBtn = document.getElementById('modal-ok');
    const cancelBtn = document.getElementById('modal-cancel');
    let currentForm = null;

    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            currentForm = this.closest('form');
            modal.classList.remove('hidden');
        });
    });

    cancelBtn.addEventListener('click', function () {
        modal.classList.add('hidden');
    });

    okBtn.addEventListener('click', function () {
        if (currentForm) {
            currentForm.submit();
        }
    });
});
