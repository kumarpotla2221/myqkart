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
document.querySelectorAll('form[data-add-to-cart]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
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
});

// Links whose page does not exist yet say so instead of jumping to the top.
document.addEventListener('click', (event) => {
    if (event.target.closest('a[href="#"]')) {
        event.preventDefault();
        showToast('This page is coming soon');
    }
});
