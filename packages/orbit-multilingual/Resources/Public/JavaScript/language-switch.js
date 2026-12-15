// Remember an explicit language choice for one year; the language detection prefers it on the next visit to the site root.
document.querySelectorAll('[data-orbit-language-switch]').forEach((nav) => {
    const cookieName = nav.dataset.cookieName;
    if (!cookieName) {
        return;
    }
    nav.querySelectorAll('a[data-lang]').forEach((link) => {
        link.addEventListener('click', () => {
            const secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = `${encodeURIComponent(cookieName)}=${encodeURIComponent(link.dataset.lang)}; Max-Age=31536000; Path=/; SameSite=Lax${secure}`;
        });
    });
});
