console.log('University site loaded');


// STAGE18-PUBLIC-RESPONSIVE-JS
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.site-header') || document.querySelector('header');
    const nav = document.querySelector('.site-nav') || document.querySelector('.main-nav') || document.querySelector('header nav');

    if (header && nav && !document.querySelector('.mobile-menu-toggle')) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'mobile-menu-toggle';
        button.setAttribute('aria-label', 'РћС‚РєСЂС‹С‚СЊ РјРµРЅСЋ');
        button.innerHTML = 'в°';

        header.insertBefore(button, nav);

        button.addEventListener('click', function () {
            document.body.classList.toggle('mobile-menu-open');
            button.innerHTML = document.body.classList.contains('mobile-menu-open') ? 'Г—' : 'в°';
        });

        nav.addEventListener('click', function (event) {
            if (event.target.tagName === 'A') {
                document.body.classList.remove('mobile-menu-open');
                button.innerHTML = 'в°';
            }
        });
    }

    if (!document.querySelector('.site-back-top')) {
        const backTop = document.createElement('button');
        backTop.type = 'button';
        backTop.className = 'site-back-top';
        backTop.setAttribute('aria-label', 'РќР°РІРµСЂС…');
        backTop.innerHTML = 'в†‘';

        document.body.appendChild(backTop);

        window.addEventListener('scroll', function () {
            if (window.scrollY > 500) {
                backTop.classList.add('is-visible');
            } else {
                backTop.classList.remove('is-visible');
            }
        });

        backTop.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});