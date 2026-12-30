const toast = document.querySelector('[data-toast]');
const toastText = toast.querySelector('[data-toast-text]');
const toastLink = toast.querySelector('a');
let hideTimer;

function showToast(message, { withCartLink = false } = {}) {
    toastText.textContent = message;
    toastLink.hidden = !withCartLink;
    toast.classList.remove('invisible', 'opacity-0');
    clearTimeout(hideTimer);
    hideTimer = setTimeout(() => toast.classList.add('invisible', 'opacity-0'), 4000);
}

// Add to cart without a page reload. Without JavaScript the forms post normally.
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('form[data-add-to-cart]');
    if (!form) return;

    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: new FormData(form),
        });
        if (!response.ok) throw new Error(`Cart request failed (${response.status})`);

        const { count } = await response.json();
        document.querySelectorAll('[data-cart-count]').forEach((element) => {
            element.textContent = count;
        });
        showToast(`${form.dataset.addToCart} added to cart`, { withCartLink: true });
    } catch {
        showToast('Could not add to cart. Please try again.');
    } finally {
        button.disabled = false;
    }
});

// Switch store in place, keeping the hero out of view. Without JavaScript the toggles are normal links.
let shownPath = location.pathname;
let storeRequest;

async function showStore(url, toggle) {
    storeRequest?.abort();
    const request = (storeRequest = new AbortController());

    try {
        const response = await fetch(url, { signal: request.signal });
        if (!response.ok) throw new Error(`Store request failed (${response.status})`);

        const page = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (request.signal.aborted) return;

        // Keep the hero already on screen so its image does not flicker.
        page.querySelector('[data-hero]').replaceWith(document.querySelector('[data-hero]'));
        ['body > header', 'main', 'body > footer'].forEach((selector) => {
            document.querySelector(selector).replaceWith(page.querySelector(selector));
        });
        document.title = page.title;
        shownPath = new URL(url).pathname;

        if (toggle) {
            history.pushState(null, '', url);
            document.querySelector(`[data-store-toggle="${toggle}"][aria-current]`).focus({ preventScroll: true });
        }
        document.querySelector('#departments').scrollIntoView();
    } catch {
        if (request.signal.aborted) return;
        if (toggle) location.assign(url);
        else location.reload();
    }
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[data-store-toggle]');
    const opensElsewhere = event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey;
    if (!link || opensElsewhere || !document.querySelector('#departments')) return;

    if (link.pathname === shownPath) {
        storeRequest?.abort(); // The browser scrolls to the tabs by itself.
        return;
    }

    event.preventDefault();
    showStore(link.href, link.dataset.storeToggle);
});

window.addEventListener('popstate', () => {
    if (location.pathname !== shownPath) showStore(location.href);
});

// Links whose page does not exist yet say so instead of jumping to the top.
document.addEventListener('click', (event) => {
    if (event.target.closest('a[href="#"]')) {
        event.preventDefault();
        showToast('This page is coming soon');
    }
});
