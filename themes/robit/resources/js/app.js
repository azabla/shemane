// Everything here improves markup that already works without it.

const menu = document.getElementById('site-menu');
const opener = document.querySelector('[data-menu-open]');

if (menu?.showModal && opener) {
    // Without JavaScript this is a link to the same navigation in the footer.
    opener.setAttribute('role', 'button');
    opener.setAttribute('aria-haspopup', 'dialog');
    opener.addEventListener('click', (event) => {
        event.preventDefault();
        menu.showModal();
    });
    opener.addEventListener('keydown', (event) => {
        if (event.key === ' ') {
            event.preventDefault();
            menu.showModal();
        }
    });
    menu.addEventListener('click', (event) => {
        if (event.target === menu) menu.close();
    });
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (query) => {
        if (query.matches) menu.close();
    });
}

const account = document.querySelector('[data-account-menu]');

if (account) {
    document.addEventListener('click', (event) => {
        if (!account.contains(event.target)) account.open = false;
    });
    account.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && account.open) {
            account.open = false;
            account.querySelector('summary').focus();
        }
    });
}

document.addEventListener('click', (event) => {
    event.target.closest('[data-dismiss-flash]')?.closest('.alert').remove();
});

// A film that cannot play becomes its still. The last source failing means they all have.
document.addEventListener(
    'error',
    (event) => {
        const video = event.target.closest?.('video[data-still-on-error]');
        if (!video || event.target !== [...video.querySelectorAll('source')].at(-1)) return;

        const still = video.querySelector('img');
        still.loading = 'eager';
        video.replaceWith(still);
    },
    true,
);

// Guard against double submission. Livewire forms never navigate, so theirs would stay locked.
document.addEventListener('submit', (event) => {
    const form = event.target;
    const handledInPlace =
        event.defaultPrevented ||
        form.method === 'dialog' ||
        Array.from(form.attributes).some((attribute) => attribute.name.startsWith('wire:submit'));

    if (handledInPlace) return;

    const button = form.querySelector('button[type="submit"]');
    if (button) {
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
        button.classList.add('loading');
    }
});

// The back button can restore the page exactly as it was left: locked button, open menu.
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    if (menu?.open) menu.close();
    document.querySelectorAll('button[aria-busy="true"]').forEach((button) => {
        button.disabled = false;
        button.removeAttribute('aria-busy');
        button.classList.remove('loading');
    });
});
