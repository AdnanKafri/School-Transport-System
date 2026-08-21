function syncSelect2Validation(select) {
    if (!select || !select.classList.contains('is-invalid')) {
        return;
    }

    const container = select.nextElementSibling;
    if (container && container.classList.contains('select2-container')) {
        const selection = container.querySelector('.select2-selection');
        if (selection) {
            selection.classList.add('border-danger');
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-form-ux]').forEach((form) => {
        form.querySelectorAll('select.is-invalid').forEach(syncSelect2Validation);

        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
            const select2Container = firstInvalid.nextElementSibling;
            (select2Container && select2Container.classList.contains('select2-container')
                ? select2Container
                : firstInvalid).scrollIntoView({block: 'center', behavior: 'smooth'});
        }

        form.addEventListener('submit', () => {
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
                button.disabled = true;
                button.dataset.originalText = button.innerText;
                if (button.innerText) {
                    button.innerText = 'Saving...';
                }
            });
        });
    });
});
