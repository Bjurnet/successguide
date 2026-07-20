document.addEventListener('click', (event) => {
    document.querySelectorAll('[data-mobile-menu][open]').forEach((mobileMenu) => {
        if (!event.composedPath().includes(mobileMenu)) {
            mobileMenu.removeAttribute('open');
        }
    });
});
