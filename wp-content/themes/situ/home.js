document.addEventListener('DOMContentLoaded', () => {
    const reveal = document.querySelector('.password-toggle');
    if (reveal) {
        reveal.addEventListener('click', () => {
            const field = document.getElementById('situ-password');
            const visible = field.type === 'password';
            field.type = visible ? 'text' : 'password';
            reveal.textContent = visible ? 'Hide' : 'Show';
            reveal.setAttribute('aria-pressed', visible);
        });
    }
    const toggle = document.querySelector('.menu-toggle');
    const menu = document.querySelector('#main-nav');
    if (menu && toggle) {
        const mobile = window.matchMedia('(max-width: 1199px)');
        const links = menu.querySelectorAll(':scope > li.menu-item-has-children > a');

        function setSubmenu(activeLink) {
            links.forEach(link => {
                const open = link === activeLink;
                link.parentElement.classList.toggle('open', open);
                if (mobile.matches) link.setAttribute('aria-expanded', open);
                else link.removeAttribute('aria-expanded');
            });
        }

        function setMenu(open) {
            menu.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open);
            if (!open) setSubmenu(null);
        }

        toggle.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
        links.forEach(link => link.addEventListener('click', event => {
            if (!mobile.matches) {
                if (link.getAttribute('href') === '#') event.preventDefault();
                return;
            }
            event.preventDefault();
            setSubmenu(link.parentElement.classList.contains('open') ? null : link);
        }));

        function dismissOutside(event) {
            if (!menu.classList.contains('open') || toggle.contains(event.target)) return;
            // Keep the target in place until its click fires, especially for the next menu item.
            if (!menu.contains(event.target)) setMenu(false);
        }
        document.addEventListener('pointerdown', dismissOutside);
        document.addEventListener('focusin', dismissOutside);
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || !menu.classList.contains('open')) return;
            setMenu(false);
            toggle.focus();
        });
        mobile.addEventListener('change', () => setMenu(false));
        setMenu(false);
    }

    document.querySelectorAll('[data-tm-bg-img]').forEach(el => {
        const card = el.closest('.icon-box') || el;
        const showBackground = () => {
            el.style.backgroundImage = 'url("' + el.dataset.tmBgImg + '")';
        };
        card.addEventListener('pointerenter', showBackground, {once: true});
        card.addEventListener('focusin', showBackground, {once: true});
    });
    const photos = new IntersectionObserver(entries => {
        entries.forEach(({target, isIntersecting}) => {
            if (!isIntersecting) return;
            loadPhoto(target);
            photos.unobserve(target);
        });
    }, {rootMargin: '350px'});
    document.querySelectorAll('.service-block .thumb').forEach(el => photos.observe(el));
    function initGallery(gallery) {
        const count = gallery.classList.contains('tm-owl-carousel-4col') ? 4 : 3;
        window.jQuery(gallery).owlCarousel({
            loop: gallery.children.length > count,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            dots: false,
            nav: false,
            responsive: {0: {items: 1}, 768: {items: 2}, 992: {items: count}}
        });
    }

    function loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = src;
            script.onload = resolve;
            script.onerror = reject;
            document.head.append(script);
        });
    }

    const galleries = document.querySelectorAll('.owl-carousel');
    if (galleries.length && typeof situGalleryScripts !== 'undefined') {
        let ready;
        const observer = new IntersectionObserver(entries => {
            entries.forEach(({target, isIntersecting}) => {
                if (!isIntersecting) return;
                observer.unobserve(target);
                if (!ready) {
                    ready = window.jQuery ? Promise.resolve() : loadScript(situGalleryScripts.jquery);
                    ready = ready.then(() => {
                        if (!window.jQuery.fn.owlCarousel) return loadScript(situGalleryScripts.owl);
                    });
                }
                // Keep the CSS gallery available if the scripts cannot load.
                ready.then(() => initGallery(target)).catch(() => {});
            });
        }, {rootMargin: '900px'});
        galleries.forEach(gallery => observer.observe(gallery));
    }

    const navigation = document.querySelector('.header-nav-wrapper');
    const header = navigation.parentElement;
    const backToTop = document.querySelector('.scrollToTop');
    function resizeHeader() {
        header.style.height = navigation.offsetHeight + 'px';
    }
    resizeHeader();
    window.addEventListener('scroll', () => {
        navigation.classList.toggle('fixed-top', header.getBoundingClientRect().top < 0);
        backToTop.style.display = window.scrollY > 400 ? 'block' : 'none';
    }, {passive: true});
    window.addEventListener('resize', resizeHeader);
    document.fonts.ready.then(resizeHeader);

    const hero = document.querySelector('.situ-hero');
    if (!hero || !hero.querySelector('.hero-controls')) return;
    const slides = hero.querySelectorAll('.hero-slide');
    const indicators = hero.querySelectorAll('.hero-pagination button');
    const pause = hero.querySelector('.hero-pause');
    let active = 0;
    let paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let timer;

    function schedule() {
        clearTimeout(timer);
        if (!paused && !document.hidden && !hero.matches(':hover, :focus-within')) {
            timer = setTimeout(() => {
                loadPhoto(slides[(active + 1) % slides.length]);
                timer = setTimeout(() => show(active + 1), 2000);
            }, 6000);
        }
    }
    function loadPhoto(slide) {
        const template = slide.querySelector('template');
        if (template) template.replaceWith(template.content);
    }
    function show(index) {
        active = (index + slides.length) % slides.length;
        loadPhoto(slides[active]);
        slides.forEach((slide, position) => {
            const selected = position === active;
            slide.classList.toggle('is-active', selected);
            slide.inert = !selected;
            slide.setAttribute('aria-hidden', !selected);
            indicators[position].setAttribute('aria-current', selected);
        });
        schedule();
    }
    function updatePause() {
        pause.setAttribute('aria-label', paused ? 'Play slideshow' : 'Pause slideshow');
        pause.firstElementChild.className = paused ? 'fa fa-play' : 'fa fa-pause';
        schedule();
    }
    pause.addEventListener('click', () => {
        paused = !paused;
        updatePause();
    });
    indicators.forEach((button, index) => button.addEventListener('click', () => show(index)));
    hero.querySelector('.hero-prev').addEventListener('click', () => show(active - 1));
    hero.querySelector('.hero-next').addEventListener('click', () => show(active + 1));
    hero.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') show(active - 1);
        if (event.key === 'ArrowRight') show(active + 1);
    });
    let touchStart;
    hero.addEventListener('touchstart', event => {
        touchStart = event.touches[0];
    }, {passive: true});
    hero.addEventListener('touchend', event => {
        const touch = event.changedTouches[0];
        const dx = touch.clientX - touchStart.clientX;
        const dy = touch.clientY - touchStart.clientY;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) show(active + (dx < 0 ? 1 : -1));
    }, {passive: true});
    ['mouseenter', 'mouseleave', 'focusin', 'focusout'].forEach(event => hero.addEventListener(event, schedule));
    document.addEventListener('visibilitychange', schedule);
    updatePause();
});
