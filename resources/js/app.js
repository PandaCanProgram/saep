const menuButton = document.querySelector('[data-menu-toggle]');
const navigation = document.getElementById('main-navigation');
const mobileViewport = window.matchMedia('(max-width: 1000px)');

if (menuButton && navigation) {
    menuButton.hidden = false;

    const setNavigation = (isOpen) => {
        navigation.hidden = mobileViewport.matches && !isOpen;
        menuButton.setAttribute('aria-expanded', String(!navigation.hidden));
    };

    const resetNavigation = () => setNavigation(false);
    resetNavigation();
    mobileViewport.addEventListener('change', resetNavigation);

    menuButton.addEventListener('click', () => {
        setNavigation(navigation.hidden);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            setNavigation(false);
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileViewport.matches && !navigation.hidden) {
            setNavigation(false);
            menuButton.focus();
        }
    });
}

const copyButton = document.querySelector('[data-copy-link]');
const copyStatus = document.querySelector('[data-copy-status]');

if (copyButton && copyStatus && navigator.clipboard?.writeText) {
    copyButton.hidden = false;
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
            copyStatus.textContent = 'News link copied.';
        } catch {
            copyStatus.textContent = 'Copy the link from your browser’s address bar.';
        }
    });
}

const errorSummary = document.querySelector('[data-error-summary]');
if (errorSummary) {
    errorSummary.focus();
}

const sectionLinks = [...document.querySelectorAll('[data-section-link]')];
const homeSections = [...document.querySelectorAll('[data-home-section]')];

if (sectionLinks.length && homeSections.length) {
    const setCurrentSection = (sectionId) => {
        sectionLinks.forEach((link) => {
            if (link.dataset.sectionLink === sectionId) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    const syncHash = () => {
        const sectionId = window.location.hash.slice(1);
        if (homeSections.some((section) => section.id === sectionId)) {
            setCurrentSection(sectionId);
        }
    };

    syncHash();
    window.addEventListener('hashchange', syncHash);

    if ('IntersectionObserver' in window) {
        const sectionObserver = new IntersectionObserver((entries) => {
            const current = entries.find((entry) => entry.isIntersecting);
            if (current) {
                setCurrentSection(current.target.id);
            }
        }, { rootMargin: '-125px 0px -55% 0px', threshold: 0 });

        homeSections.forEach((section) => sectionObserver.observe(section));
    }
}
