const themeToggle = document.querySelector('[data-theme-toggle]');

if (themeToggle) {
    const themeColor = document.querySelector('meta[name="theme-color"]');
    const applyTheme = (theme) => {
        const isLight = theme === 'light';
        document.documentElement.dataset.theme = theme;
        themeColor.content = themeColor.dataset[isLight ? 'light' : 'dark'];
        themeToggle.setAttribute('aria-pressed', String(isLight));
        themeToggle.setAttribute('aria-label', isLight ? themeToggle.dataset.darkLabel : themeToggle.dataset.lightLabel);
        themeToggle.title = themeToggle.getAttribute('aria-label');
    };

    applyTheme(document.documentElement.dataset.theme);
    themeToggle.hidden = false;
    themeToggle.addEventListener('click', () => {
        const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(theme);
        try { localStorage.setItem('portfolio-theme', theme); } catch {}
    });
    window.addEventListener('storage', (event) => {
        if (event.key === 'portfolio-theme' || event.key === null) {
            applyTheme(event.newValue === 'light' ? 'light' : 'dark');
        }
    });
}

const contactDialog = document.querySelector('#contact-dialog');

if (contactDialog) {
    const opener = document.querySelector('[data-contact-open]');

    const openContact = () => {
        if (contactDialog.open) return;
        contactDialog.showModal();
        (contactDialog.querySelector('[aria-invalid="true"]') ?? contactDialog.querySelector('#contact-name'))?.focus();
    };

    opener?.addEventListener('click', openContact);
    contactDialog.querySelector('[data-contact-close]')?.addEventListener('click', () => contactDialog.close());
    contactDialog.addEventListener('click', (event) => {
        if (event.target !== contactDialog) return;
        const bounds = contactDialog.getBoundingClientRect();
        if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
            contactDialog.close();
        }
    });
    contactDialog.addEventListener('close', () => {
        opener?.focus();
    });

    if (contactDialog.hasAttribute('data-auto-open')) openContact();
}

const homeHeader = document.querySelector('[data-home-header]');
const homeMenu = document.querySelector('#home-menu');

if (homeHeader && homeMenu) {
    const menuButton = homeHeader.querySelector('[data-home-menu-open]');
    const desktop = matchMedia('(min-width: 992px)');
    let previousY = Math.max(0, window.scrollY);
    let pendingScroll = false;
    homeHeader.toggleAttribute('data-scrolled', previousY > 8);

    window.addEventListener('scroll', () => {
        if (pendingScroll) return;
        pendingScroll = true;
        requestAnimationFrame(() => {
            pendingScroll = false;
            const currentY = Math.max(0, window.scrollY);
            homeHeader.toggleAttribute('data-scrolled', currentY > 8);
            if (currentY <= homeHeader.offsetHeight || homeMenu.open) {
                homeHeader.removeAttribute('data-scroll-hidden');
            } else if (Math.abs(currentY - previousY) < 6) {
                return;
            } else {
                homeHeader.toggleAttribute('data-scroll-hidden', currentY > previousY);
            }
            previousY = currentY;
        });
    }, { passive: true });

    menuButton.addEventListener('click', () => {
        homeHeader.removeAttribute('data-scroll-hidden');
        homeMenu.showModal();
        menuButton.setAttribute('aria-expanded', 'true');
    });
    homeMenu.addEventListener('click', (event) => {
        const bounds = homeMenu.getBoundingClientRect();
        if (event.target === homeMenu && (event.clientX < bounds.left || event.clientX > bounds.right)) {
            homeMenu.close();
        }
        if (event.target.closest('a')) homeMenu.close();
    });
    homeMenu.addEventListener('close', () => {
        menuButton.setAttribute('aria-expanded', 'false');
        if (!desktop.matches) menuButton.focus({ preventScroll: true });
    });
    desktop.addEventListener('change', () => {
        if (desktop.matches && homeMenu.open) homeMenu.close();
    });

    const navGroup = homeHeader.querySelector('[data-home-nav-group]');
    if (navGroup) {
        const disclosure = navGroup.querySelector('[data-home-nav-disclosure]');
        navGroup.addEventListener('pointerenter', (event) => {
            if (event.pointerType === 'mouse') disclosure.open = true;
        });
        navGroup.addEventListener('pointerleave', () => {
            if (!navGroup.contains(document.activeElement)) disclosure.open = false;
        });
        navGroup.addEventListener('focusout', (event) => {
            if (!navGroup.contains(event.relatedTarget) && !navGroup.matches(':hover')) disclosure.open = false;
        });
        navGroup.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !disclosure.open) return;
            event.preventDefault();
            disclosure.open = false;
            disclosure.querySelector('summary').focus();
        });
    }
}

const featuredProjects = document.querySelector('[data-featured-projects]');

if (featuredProjects) {
    const cards = [...featuredProjects.children];
    const updateSticky = () => {
        const availableHeight = window.innerHeight - (homeHeader?.offsetHeight ?? 0) - 48;
        featuredProjects.toggleAttribute('data-stack', cards.every((card) => card.offsetHeight <= availableHeight));
    };
    const projectObserver = new ResizeObserver(updateSticky);
    cards.forEach((card) => projectObserver.observe(card));
    window.addEventListener('resize', updateSticky, { passive: true });
    updateSticky();
}

if (homeHeader) {
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const gallery = document.querySelector('[data-home-gallery]');
    const pauseButton = document.querySelector('[data-gallery-pause]');
    const about = document.querySelector('[data-about-reveal]');
    const tracks = [...(gallery?.querySelectorAll('[data-gallery-track]') ?? [])];
    const words = [];
    let galleryMotion = [];
    let galleryPaused = false;
    let pending = false;
    let lastLit = 0;

    // Keep Persian letters joined and preserve both whitespace and existing emphasis.
    const walker = document.createTreeWalker(about, NodeFilter.SHOW_TEXT);
    const textNodes = [];
    while (walker.nextNode()) {
        if (walker.currentNode.textContent.trim()) textNodes.push(walker.currentNode);
    }
    for (const node of textNodes) {
        const fragment = document.createDocumentFragment();
        for (const part of node.textContent.split(/(\s+)/)) {
            if (!part) continue;
            if (/^\s+$/.test(part)) {
                fragment.append(part);
            } else {
                const word = document.createElement('span');
                word.textContent = part;
                word.dataset.revealWord = '';
                fragment.append(word);
                words.push(word);
            }
        }
        node.replaceWith(fragment);
    }

    const fraction = (element, start, end) => {
        const { top, height } = element.getBoundingClientRect();
        return Math.max(0, Math.min(1, (window.innerHeight * start - top) / (window.innerHeight * (start - end) + height)));
    };
    const syncScroll = () => {
        pending = false;
        const lit = reducedMotion.matches ? words.length : Math.floor(fraction(about, .88, .3) * words.length);
        for (let i = Math.min(lit, lastLit); i < Math.max(lit, lastLit); i++) {
            words[i].toggleAttribute('data-lit', i < lit);
        }
        lastLit = lit;
        if (!galleryPaused && galleryMotion.length) {
            const progress = fraction(gallery, 1, 0);
            galleryMotion.forEach((animation) => { animation.currentTime = progress * 1000; });
        }
    };
    const scheduleScroll = () => {
        if (pending) return;
        pending = true;
        requestAnimationFrame(syncScroll);
    };
    const updateMotion = () => {
        galleryMotion.forEach((animation) => animation.cancel());
        galleryMotion = reducedMotion.matches ? [] : tracks.map((track) => {
            const positions = ['translateX(0)', 'translateX(-50%)'];
            if (track.hasAttribute('data-gallery-reverse')) positions.reverse();
            const animation = track.animate({ transform: positions }, { duration: 1000, fill: 'both' });
            animation.pause();
            return animation;
        });
        if (pauseButton) pauseButton.hidden = !galleryMotion.length;
        syncScroll();
    };
    pauseButton?.addEventListener('click', () => {
        galleryPaused = !galleryPaused;
        pauseButton.setAttribute('aria-pressed', String(galleryPaused));
        syncScroll();
    });
    window.addEventListener('scroll', scheduleScroll, { passive: true });
    window.addEventListener('resize', scheduleScroll, { passive: true });
    reducedMotion.addEventListener('change', updateMotion);
    updateMotion();

    const timelineObserver = new IntersectionObserver((entries) => {
        for (const { intersectionRatio, target } of entries) {
            if (intersectionRatio < .12) continue;
            timelineObserver.unobserve(target);
            if (reducedMotion.matches) continue;
            target.animate(
                [{ opacity: 0, transform: 'translateY(40px)' }, { opacity: 1, transform: 'translateY(0)' }],
                { duration: 700, easing: 'cubic-bezier(0.2, 0.9, 0.4, 1)' },
            );
        }
    }, { threshold: .12 });
    document.querySelectorAll('[data-home-reveal]').forEach((section) => timelineObserver.observe(section));

    const typewriter = document.querySelector('[data-home-typewriter]');
    const output = typewriter.querySelector('[data-typewriter-text]');
    const segmenter = Intl.Segmenter ? new Intl.Segmenter(document.documentElement.lang) : null;
    const phrases = [...typewriter.querySelectorAll('[data-typewriter-topic]')].map((item) =>
        segmenter ? [...segmenter.segment(item.textContent)].map(({ segment }) => segment) : [...item.textContent],
    );
    let phraseIndex = 0;
    let length = phrases[0].length;
    let deleting = true;
    let timer;
    let typewriterVisible = false;

    const type = () => {
        let delay = deleting ? 38 : 65;
        if (deleting && length === 0) {
            phraseIndex = (phraseIndex + 1) % phrases.length;
            deleting = false;
            delay = 300;
        } else {
            length += deleting ? -1 : 1;
            output.textContent = phrases[phraseIndex].slice(0, length).join('');
            if (length === phrases[phraseIndex].length) {
                deleting = true;
                delay = 1550;
            }
        }
        timer = setTimeout(type, delay);
    };
    const syncTypewriter = () => {
        clearTimeout(timer);
        if (reducedMotion.matches) {
            phraseIndex = 0;
            length = phrases[0].length;
            deleting = true;
            output.textContent = phrases[0].join('');
        } else if (typewriterVisible && !document.hidden) {
            timer = setTimeout(type, 700);
        }
    };
    const typewriterObserver = new IntersectionObserver(([entry]) => {
        typewriterVisible = entry.isIntersecting;
        syncTypewriter();
    });
    typewriterObserver.observe(typewriter);
    reducedMotion.addEventListener('change', syncTypewriter);
    document.addEventListener('visibilitychange', syncTypewriter);
}

const socialCarousel = document.querySelector('[data-social-carousel]');
if (socialCarousel) {
    const track = socialCarousel.querySelector('[data-social-track]');
    const cards = [...track.querySelectorAll('[data-social-card]')];
    const follow = socialCarousel.querySelector('[data-social-follow]');
    const previous = socialCarousel.querySelector('[data-social-prev]');
    const next = socialCarousel.querySelector('[data-social-next]');

    if (previous && next) {
        const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
        let current = cards.findIndex((card) => card.hasAttribute('data-current'));
        let frame = 0;
        let cardMotion = [];

        const activate = (index) => {
            cards[current].removeAttribute('data-current');
            current = index;
            cards[current].setAttribute('data-current', '');
            follow.href = cards[current].href;
            previous.disabled = current === 0;
            next.disabled = current === cards.length - 1;
        };
        const move = (offset, instant = false) => {
            const index = Math.max(0, Math.min(cards.length - 1, current + offset));
            const card = cards[index];
            const trackBounds = track.getBoundingClientRect();
            const cardBounds = card.getBoundingClientRect();
            const shift = cardBounds.left + cardBounds.width / 2 - trackBounds.left - trackBounds.width / 2;
            track.scrollBy({ left: shift, behavior: instant || reducedMotion.matches ? 'instant' : 'smooth' });
        };
        const syncCards = () => {
            frame = 0;
            const bounds = track.getBoundingClientRect();
            const center = bounds.left + bounds.width / 2;
            const distances = cards.map((card) => {
                const rect = card.getBoundingClientRect();
                return Math.abs(rect.left + rect.width / 2 - center);
            });
            const spacing = cards[0].offsetWidth + parseFloat(getComputedStyle(track).columnGap);
            let closest = 0;
            distances.forEach((distance, index) => {
                const animation = cardMotion[index];
                const time = 1000 * Math.max(0, 1 - distance / spacing);
                if (animation && animation.currentTime !== time) animation.currentTime = time;
                if (distance < distances[closest]) closest = index;
            });
            if (closest !== current) activate(closest);
        };
        const scheduleCards = () => {
            if (!frame) frame = requestAnimationFrame(syncCards);
        };
        const syncMotion = () => {
            cardMotion.forEach((animation) => animation.cancel());
            cardMotion = reducedMotion.matches ? [] : cards.map((card) => {
                const animation = card.animate(
                    [{ scale: 0.9, opacity: 0.65, filter: 'blur(1.4px)' }, { scale: 1, opacity: 1, filter: 'blur(0px)' }],
                    { fill: 'both', duration: 1000 },
                );
                animation.pause();
                return animation;
            });
            scheduleCards();
        };
        previous.hidden = false;
        next.hidden = false;
        previous.addEventListener('click', () => move(-1));
        next.addEventListener('click', () => move(1));
        track.addEventListener('scroll', scheduleCards, { passive: true });
        new ResizeObserver(scheduleCards).observe(track);
        reducedMotion.addEventListener('change', syncMotion);
        activate(current);
        move(0, true);
        syncMotion();
    }
}

const footerBubbles = document.querySelector('[data-footer-bubbles]');
if (footerBubbles) {
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const bubbles = [...footerBubbles.children];
    let animations = [];
    let visible = false;

    const syncBubbles = () => {
        if (reducedMotion.matches) {
            animations.forEach((animation) => animation.cancel());
            animations = [];
            return;
        }
        if (visible && !animations.length) {
            animations = bubbles.map((bubble) => bubble.animate([
                { offset: 0, transform: 'translateY(0) scale(0.4)', opacity: 0 },
                { offset: 0.2, opacity: 0.85 },
                { offset: 0.75, opacity: 0.85 },
                { offset: 1, transform: 'translateY(-60px) scale(1)', opacity: 0 },
            ], {
                duration: Number(bubble.dataset.duration),
                delay: Number(bubble.dataset.delay),
                iterations: Infinity,
            }));
        }
        animations.forEach((animation) => {
            if (visible) animation.play();
            else animation.pause();
        });
    };

    const bubbleObserver = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        syncBubbles();
    }, { rootMargin: '60px 0px' });
    bubbleObserver.observe(footerBubbles);
    reducedMotion.addEventListener('change', syncBubbles);
}

const footerSocials = document.querySelector('[data-footer-socials]');
const footerButtons = [...(footerSocials?.querySelectorAll('a') ?? [])];
if (footerButtons.length > 1) {
    let active = footerButtons[0];
    let hovered;
    const show = (button) => {
        if (button === active) return;
        active.removeAttribute('data-active');
        button.setAttribute('data-active', '');
        active = button;
    };
    const select = (focused) => show(hovered ?? (footerButtons.includes(focused) ? focused : footerButtons[0]));

    footerButtons.forEach((button) => {
        button.addEventListener('pointerenter', (event) => {
            if (event.pointerType !== 'mouse') return;
            hovered = button;
            show(button);
        });
    });
    footerSocials.addEventListener('pointerleave', () => {
        hovered = null;
        select(document.activeElement);
    });
    footerSocials.addEventListener('focusin', (event) => {
        hovered = null;
        select(event.target);
    });
    footerSocials.addEventListener('focusout', (event) => select(event.relatedTarget));
}

const homeFaqs = [...document.querySelectorAll('[data-home-faq-item]')];
if (homeFaqs.length && typeof Element.prototype.animate === 'function') {
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const items = homeFaqs.map((details) => ({
        details,
        summary: details.querySelector('summary'),
        panel: details.querySelector('[data-home-faq-answer]'),
        expanded: details.open,
        animation: null,
    }));

    const settle = (item) => {
        item.details.open = item.expanded;
        item.details.removeAttribute('data-closing');
        item.animation?.cancel();
        item.animation = null;
    };

    const setExpanded = (item, expanded) => {
        const { details, summary, panel } = item;
        const startHeight = details.open ? panel.getBoundingClientRect().height : 0;
        const reversing = item.animation !== null;
        item.animation?.cancel();
        item.animation = null;
        item.expanded = expanded;

        // Keep the native disclosure open until its closing panel reaches zero height.
        details.toggleAttribute('data-closing', !expanded);
        summary.setAttribute('aria-expanded', String(expanded));
        panel.inert = !expanded;
        if (expanded) details.open = true;

        const fullHeight = panel.firstElementChild.getBoundingClientRect().height;
        const endHeight = expanded ? fullHeight : 0;
        const distance = Math.abs(endHeight - startHeight);
        if (reducedMotion.matches || distance < 1) {
            settle(item);
            return;
        }

        const duration = reversing ? Math.max(100, 300 * Math.min(distance / fullHeight, 1)) : 300;
        const animation = panel.animate(
            [{ height: `${startHeight}px` }, { height: `${endHeight}px` }],
            { duration, easing: 'cubic-bezier(.37, 0, .63, 1)', fill: 'both' },
        );
        animation.startTime = document.timeline.currentTime;
        item.animation = animation;
        animation.onfinish = () => {
            if (item.animation === animation) settle(item);
        };
    };

    items.forEach((item) => {
        // Native grouping remains available when the animation enhancement cannot load.
        item.details.removeAttribute('name');
        item.summary.setAttribute('aria-expanded', String(item.expanded));
        item.panel.inert = !item.expanded;
        item.summary.addEventListener('click', (event) => {
            event.preventDefault();
            const expanded = !item.expanded;
            if (expanded) {
                items.filter((other) => other !== item && other.expanded).forEach((other) => setExpanded(other, false));
            }
            setExpanded(item, expanded);
        });
    });

    reducedMotion.addEventListener('change', () => {
        if (reducedMotion.matches) items.filter((item) => item.animation).forEach(settle);
    });
}

const faqSearch = document.querySelector('[data-faq-search]');
if (faqSearch) {
    const input = faqSearch.querySelector('input[type="search"]');
    const items = [...faqSearch.querySelectorAll('[data-faq-item]')];
    const normalize = (value) => value.normalize('NFKC').toLocaleLowerCase()
        .replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/[\u064B-\u065F\u0670]/g, '')
        .replace(/\u200c/g, ' ').replace(/\s+/g, ' ').trim();
    const searchable = items.map((item) => ({ item, text: normalize(item.textContent) }));
    faqSearch.querySelector('[data-faq-search-controls]').hidden = false;
    input.addEventListener('input', () => {
        const terms = normalize(input.value).split(' ').filter(Boolean);
        let count = 0;
        searchable.forEach(({ item, text }) => {
            item.hidden = !terms.every((term) => text.includes(term));
            if (!item.hidden) count++;
        });
        faqSearch.querySelector('[data-faq-no-results]').hidden = count > 0 || items.length === 0;
    });
}
