/**
 * Warraq — the magic library.
 *
 * Plain JavaScript only (SRS constraint): the reading-mode switch, opening and closing the book,
 * the page-flip, the ink that writes each quote, the little rewards on the page actions, the
 * character counter, and re-opening the share form after a validation error.
 * Everything here is an enhancement; the forms and links work without it (NFR-15).
 */

const html = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- The ink: the words of a quote appear one after another (FR-17) ---------- */

function writeQuote(sheet) {
    const quote = sheet?.querySelector('[data-ink]');
    if (!quote || reduceMotion) return;

    // Split the text into words once; each word gets a slightly later start.
    if (!quote.dataset.inkReady) {
        const words = quote.textContent.trim().split(/\s+/);
        quote.replaceChildren();

        words.forEach((word, index) => {
            const span = document.createElement('span');
            span.className = 'ink-word';
            span.textContent = word;
            span.style.animationDelay = `${Math.min(index * 60, 1500)}ms`;
            quote.append(span);
            if (index < words.length - 1) quote.append(' ');
        });

        quote.dataset.inkReady = '1';
    }

    // Removing and re-adding the class restarts the animation when the reader comes back to the page;
    // once the last word has landed the class goes again so no filter is left on the text (keeps it crisp).
    quote.classList.remove('is-writing');
    void quote.offsetWidth;
    quote.classList.add('is-writing');
    quote.lastElementChild?.addEventListener('animationend', () => quote.classList.remove('is-writing'), { once: true });
}

/* ---------- Reading mode: Day / Night (FR-19) ---------- */

const THEME_KEY = 'quoteit-theme';

function applyTheme(theme) {
    html.dataset.theme = theme;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const night = theme === 'night';
        button.setAttribute('aria-pressed', String(night));
        button.querySelector('[data-theme-icon]').textContent = night ? '☀️' : '🕯️';
        button.querySelector('[data-theme-label]').textContent = night ? 'Day' : 'Night';
    });
}

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const next = html.dataset.theme === 'night' ? 'day' : 'night';
        applyTheme(next);

        try {
            localStorage.setItem(THEME_KEY, next);
        } catch (error) {
            // Private browsing or blocked storage: the choice simply lasts for this page.
        }
    });
});

applyTheme(html.dataset.theme === 'night' ? 'night' : 'day');

/* ---------- The cover: open and close the book ---------- */

const book = document.getElementById('book');

if (book) {
    // The book is closed whenever the site is opened; only a link into a chapter, a page or the edit box
    // (handled by the server) or a press on the cover opens it. Opening writes ?page= into the address so
    // that a form round-trip (save, mark, edit) brings the reader back to an open book.
    const setOpen = (open) => {
        book.classList.toggle('is-open', open);
        book.classList.remove('is-landing');
        if (open) book.dispatchEvent(new CustomEvent('book:open'));

        const url = new URL(window.location.href);
        if (open) {
            url.searchParams.set('page', document.querySelector('[data-page-current]')?.textContent.trim() || '1');
        } else {
            url.searchParams.delete('page');
            url.searchParams.delete('quote');
        }
        window.history.replaceState(null, '', url);
    };

    document.querySelectorAll('[data-book-open]').forEach((button) => {
        button.addEventListener('click', () => setOpen(true));
    });

    // The landing animation starts the book invisible; drop the class once it is over so that a browser that
    // never ran the animation (hidden tab, throttled renderer) still shows the book.
    setTimeout(() => book.classList.remove('is-landing'), 1600);

    document.querySelectorAll('[data-book-close]').forEach((button) => {
        button.addEventListener('click', () => {
            setOpen(false);
            button.closest('[popover]')?.hidePopover();
        });
    });
}

const bookIsOpen = () => !book || book.classList.contains('is-open');

/* ---------- The pages: one quote per page, flip to move (FR-17, FR-18) ---------- */

const sheetsElement = document.getElementById('sheets');

if (sheetsElement) {
    const sheets = Array.from(sheetsElement.querySelectorAll('.sheet'));
    const total = sheets.length;
    const counter = document.querySelector('[data-page-current]');
    const previousButton = document.querySelector('[data-page-prev]');
    const nextButton = document.querySelector('[data-page-next]');
    const corner = document.querySelector('[data-page-corner]');

    const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

    let current = clamp(parseInt(sheetsElement.dataset.open, 10) || 1, 1, Math.max(total, 1)) - 1;

    function render(syncUrl = true) {
        sheets.forEach((sheet, index) => {
            const isCurrent = index === current;
            sheet.classList.toggle('is-turned', index < current);
            sheet.setAttribute('aria-hidden', String(!isCurrent));
            sheet.inert = !isCurrent;

            if (isCurrent && bookIsOpen()) writeQuote(sheet);
        });

        if (counter) counter.textContent = total ? String(current + 1) : '0';
        if (previousButton) previousButton.disabled = current <= 0;
        if (nextButton) nextButton.disabled = current >= total - 1;
        if (corner) corner.hidden = current >= total - 1;

        if (syncUrl) {
            // Keep ?page= in the address so "back()" redirects and reloads reopen this page.
            const url = new URL(window.location.href);
            url.searchParams.set('page', String(current + 1));
            url.searchParams.delete('quote');
            window.history.replaceState(null, '', url);
        }
    }

    function go(index) {
        if (total === 0) return;

        const target = clamp(index, 0, total - 1);
        if (target === current) return;

        current = target;
        render();
    }

    previousButton?.addEventListener('click', () => go(current - 1));
    nextButton?.addEventListener('click', () => go(current + 1));
    corner?.addEventListener('click', () => go(current + 1));

    // The cover opens over 1.1 s; the first page starts writing itself halfway through.
    book?.addEventListener('book:open', () => setTimeout(() => writeQuote(sheets[current]), 500));

    document.addEventListener('keydown', (event) => {
        if (event.defaultPrevented || !bookIsOpen()) return;
        if (event.target instanceof Element && event.target.closest('input, textarea, select, [contenteditable]')) return;

        if (event.key === 'ArrowRight') go(current + 1);
        if (event.key === 'ArrowLeft') go(current - 1);
    });

    let touchStartX = null;

    sheetsElement.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0].clientX;
    }, { passive: true });

    sheetsElement.addEventListener('touchend', (event) => {
        if (touchStartX === null) return;

        const deltaX = event.changedTouches[0].clientX - touchStartX;
        touchStartX = null;

        if (Math.abs(deltaX) < 50) return;
        go(deltaX < 0 ? current + 1 : current - 1);
    }, { passive: true });

    // "Pick one for me" flips locally when the chapter is already loaded; the href still works without JS (FR-11).
    document.querySelectorAll('[data-random]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (total < 2) return;

            event.preventDefault();

            let target;
            do {
                target = Math.floor(Math.random() * total);
            } while (target === current);

            book?.classList.add('is-open');
            go(target);
            link.closest('[popover]')?.hidePopover();
        });
    });

    // Leaving the book for the library card (log in / sign up): the pages turn back to the start first.
    document.querySelectorAll('a[data-book-leave]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (!bookIsOpen() || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            event.preventDefault();

            const turned = sheets.filter((sheet) => sheet.classList.contains('is-turned')).reverse();
            turned.forEach((sheet, index) => setTimeout(() => sheet.classList.remove('is-turned'), index * 60));

            const page = sheetsElement.closest('.page-right');
            setTimeout(() => page?.classList.add('is-leaving'), turned.length * 60);

            setTimeout(() => { window.location.href = link.href; }, Math.min(1100, turned.length * 60 + 520));
        });
    });

    // A link to a quote that is already in this chapter flips to it instead of reloading.
    document.querySelectorAll('[data-quote-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const index = sheets.findIndex((sheet) => sheet.dataset.id === link.dataset.quoteLink);
            if (index === -1) return;

            event.preventDefault();
            go(index);
            link.closest('[popover]')?.hidePopover();
        });
    });

    render(false);
}

/* ---------- Small rewards: the spark bursts and the ribbon drops, then the form is sent (FR-12, FR-15) ---------- */

// Plays a class animation on the button and submits its form a moment later. Returns false when it cannot.
function submitAfter(button, className, delay) {
    const form = button.closest('form');
    if (!form || reduceMotion || button.dataset.sending) return false;

    button.dataset.sending = '1';
    button.classList.add(className);
    setTimeout(() => form.requestSubmit(), delay);

    return true;
}

document.querySelectorAll('form .icon-btn[aria-pressed="false"]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (!submitAfter(button, 'is-bursting', 450)) return;

        event.preventDefault();

        for (let angle = 0; angle < 360; angle += 45) {
            const bit = document.createElement('i');
            bit.className = 'spark-bit';
            bit.style.setProperty('--a', `${angle}deg`);
            button.append(bit);
        }
    });
});

document.querySelectorAll('form .bookmark-tab[aria-pressed="false"]').forEach((button) => {
    button.addEventListener('click', (event) => {
        if (submitAfter(button, 'is-dropping', 400)) event.preventDefault();
    });
});

/* ---------- Phones: frame the room on the window and the lantern instead of a bare wall ---------- */

const room = document.querySelector('.scene-room');

if (room) {
    const phone = window.matchMedia('(max-width: 47.98rem)');
    const tablet = window.matchMedia('(max-width: 63.98rem)');
    const frame = () => room.setAttribute('viewBox', phone.matches ? '330 0 640 900' : (tablet.matches ? '200 0 1000 900' : '0 0 1600 900'));

    phone.addEventListener('change', frame);
    tablet.addEventListener('change', frame);
    frame();
}

/* ---------- The room drifts a little against the pointer (NFR-06) ---------- */

const scene = document.querySelector('.scene');

if (scene && !reduceMotion && window.matchMedia('(hover: hover)').matches) {
    let frame = null;

    window.addEventListener('pointermove', (event) => {
        if (frame) return;

        frame = requestAnimationFrame(() => {
            frame = null;
            scene.style.setProperty('--px', ((event.clientX / window.innerWidth) * 2 - 1).toFixed(3));
            scene.style.setProperty('--py', ((event.clientY / window.innerHeight) * 2 - 1).toFixed(3));
        });
    }, { passive: true });
}

/* ---------- Forms ---------- */

// Live "12/155" counter under each quote textarea (NFR-05).
document.querySelectorAll('textarea[data-counter]').forEach((textarea) => {
    const output = document.getElementById(textarea.dataset.counter);
    if (!output) return;

    const update = () => {
        output.textContent = `${textarea.value.length}/${textarea.maxLength}`;
    };

    textarea.addEventListener('input', update);
    update();
});

/* ---------- The mug: a coffee quote for coffee lovers ---------- */

const coffeeNote = document.getElementById('coffee-note');

if (coffeeNote) {
    const coffeeQuotes = [
        'القهوة ليست مجرد مشروب، إنها صديق يوقظك بلطف.',
        'Life begins after coffee.',
        'ما أجمل فنجان قهوة في صباح هادئ.',
        'Coffee first. Schemes later.',
        'القهوة هي الفاصل الجميل بين تعبٍ وتعب.',
        'A yawn is a silent scream for coffee.',
        'كل فنجان قهوة قصة لم تُحكَ بعد.',
        'Adventure in life is good; consistency in coffee even better.',
        'رائحة القهوة وحدها كافية لتبدأ اليوم.',
        'Behind every great quote there is a cup of coffee.',
    ];
    const text = coffeeNote.querySelector('[data-coffee-text]');
    let lastIndex = -1;
    let hideTimer = null;

    document.querySelectorAll('[data-coffee]').forEach((mug) => {
        mug.addEventListener('click', () => {
            let index;
            do {
                index = Math.floor(Math.random() * coffeeQuotes.length);
            } while (index === lastIndex && coffeeQuotes.length > 1);
            lastIndex = index;

            text.textContent = coffeeQuotes[index];
            coffeeNote.hidden = false;
            requestAnimationFrame(() => coffeeNote.classList.add('is-visible'));

            // Replay the little sip even when clicked twice in a row.
            mug.classList.remove('is-sipping');
            void mug.offsetWidth;
            mug.classList.add('is-sipping');

            clearTimeout(hideTimer);
            hideTimer = setTimeout(() => {
                coffeeNote.classList.remove('is-visible');
                setTimeout(() => { coffeeNote.hidden = true; }, 400);
            }, 7000);
        });
    });
}

// After a failed submit the page reloads with errors; reopen the share box so they are visible.
const sharePopover = document.getElementById('share-popover');

if (sharePopover && sharePopover.dataset.open === '1') {
    try {
        sharePopover.showPopover();
    } catch (error) {
        // Already open or popovers unsupported: the errors are still rendered inside the form.
    }
}
