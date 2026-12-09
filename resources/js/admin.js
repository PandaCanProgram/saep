const menu = document.querySelector('[data-admin-menu]');
const sidebar = document.querySelector('#admin-sidebar');
if (menu && sidebar) {
    const narrow = window.matchMedia('(max-width: 1000px)');
    const updateMenu = () => {
        menu.hidden = !narrow.matches;
        sidebar.classList.remove('is-open');
        menu.setAttribute('aria-expanded', String(!narrow.matches));
    };
    updateMenu();
    narrow.addEventListener('change', updateMenu);
    menu.addEventListener('click', () => {
        const open = sidebar.classList.toggle('is-open');
        menu.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && narrow.matches && sidebar.classList.contains('is-open')) {
            sidebar.classList.remove('is-open');
            menu.setAttribute('aria-expanded', 'false');
            menu.focus();
        }
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle);
    if (!input) return;
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.textContent = show ? 'Hide' : 'Show';
        button.setAttribute('aria-pressed', String(show));
    });
});

const title = document.querySelector('[data-slug-source]');
const slug = document.querySelector('[data-slug-input]');
if (title && slug) {
    let automatic = slug.value === '';
    slug.addEventListener('input', () => { automatic = slug.value === ''; });
    title.addEventListener('input', () => {
        if (!automatic) return;
        slug.value = title.value.normalize('NFKD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 220).replace(/-$/, '');
    });
}

document.querySelectorAll('[data-image-field]').forEach((field) => {
    const input = field.querySelector('[data-image-input]');
    const preview = field.querySelector('[data-image-preview]');
    const avatar = field.querySelector('[data-current-avatar]');
    if (!input || !preview) return;
    const original = preview.getAttribute('src');
    let objectUrl;
    input.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = input.files?.[0];
        if (file && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.hidden = false;
            if (avatar) avatar.hidden = true;
        } else {
            if (original) preview.src = original;
            else preview.removeAttribute('src');
            preview.hidden = !original;
            if (avatar) avatar.hidden = false;
        }
    });
});

document.querySelectorAll('[data-insert-heading]').forEach((button) => {
    const textarea = document.getElementById(button.dataset.insertHeading);
    if (!textarea) return;
    button.hidden = false;
    button.addEventListener('click', () => {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.slice(start, end) || 'Section heading';
        const prefix = start > 0 ? '\n\n' : '';
        textarea.setRangeText(`${prefix}## ${selected}\n\n`, start, end, 'end');
        textarea.focus();
        textarea.dispatchEvent(new Event('input', { bubbles: true }));
    });
});

const dialog = document.querySelector('[data-delete-dialog]');
let pendingDelete;
document.querySelectorAll('[data-delete-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!dialog || typeof dialog.showModal !== 'function') {
            if (window.confirm(`Delete “${form.dataset.itemTitle}”? This cannot be undone.`)) HTMLFormElement.prototype.submit.call(form);
            return;
        }
        pendingDelete = form;
        dialog.querySelector('[data-delete-title]').textContent = form.dataset.itemTitle;
        dialog.showModal();
        dialog.querySelector('[data-delete-cancel]').focus();
    });
});
dialog?.querySelector('[data-delete-cancel]')?.addEventListener('click', () => dialog.close());
dialog?.querySelector('[data-delete-confirm]')?.addEventListener('click', () => {
    if (!pendingDelete) return;
    HTMLFormElement.prototype.submit.call(pendingDelete);
    dialog.querySelector('[data-delete-confirm]').disabled = true;
});
dialog?.addEventListener('close', () => { pendingDelete = null; });

document.querySelector('[data-form-errors]')?.focus();
