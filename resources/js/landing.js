const demo = document.querySelector('.demo-box');

if (demo) {
    const chapters = [...demo.querySelectorAll('[data-chapter]')];
    const next = demo.querySelector('[data-next]');
    const later = demo.querySelector('#later .letters');

    function showChapter(event) {
        if (event && ['#top', '#folders', '#landing-content'].includes(location.hash)) return;
        const active = chapters.find(section => '#' + section.id === location.hash) ?? chapters[0];
        chapters.forEach(section => {
            section.hidden = section !== active;
            demo.querySelector('nav a[href="#' + section.id + '"]').setAttribute('aria-current', section === active ? 'page' : 'false');
        });
        const following = chapters[chapters.indexOf(active) + 1];
        next.href = following ? '#' + following.id : '/';
        next.textContent = following ? following.querySelector('h2').textContent + ' ←' : 'بازگشت به صفحهٔ اصلی';
        if (location.hash === '#' + active.id) {
            demo.scrollIntoView({ block: 'start' });
        }
    }

    window.addEventListener('hashchange', showChapter);
    showChapter();

    demo.addEventListener('click', event => {
        if (event.target.closest('[data-reset]')) {
            history.replaceState(null, '', location.pathname);
            location.reload();
            return;
        }
        const defer = event.target.closest('[data-defer]');
        if (!defer) return;

        const message = defer.closest('details');
        defer.remove();
        message.querySelector('form').hidden = false;
        later.prepend(message);
        location.hash = 'later';
        showChapter();
        message.querySelector('summary').focus({ preventScroll: true });
    });

    demo.addEventListener('submit', event => {
        event.preventDefault();
        const reply = event.target.querySelector('textarea').value.trim();
        if (!reply) return;
        const result = document.createElement('p');
        result.setAttribute('role', 'status');
        result.textContent = 'پاسخ آزمایشی شما: ' + reply;
        event.target.replaceWith(result);
    });
}
