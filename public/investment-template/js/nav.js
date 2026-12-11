document.querySelectorAll('.nav-burger').forEach((button) => {
    button.addEventListener('click', () => {
        const links = button.parentElement.querySelector('.nav-links');
        const open = links.classList.toggle('is-open');

        button.setAttribute('aria-expanded', open ? 'true' : 'false');
        button.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    });
});
