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
            if (!link.matches('[data-search-toggle]')) {
                setNavigation(false);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileViewport.matches && !navigation.hidden) {
            setNavigation(false);
            menuButton.focus();
        }
    });
}

const searchToggle = document.querySelector('[data-search-toggle]');
const searchPanel = document.querySelector('[data-search-panel]');
const searchInput = document.getElementById('journal-search');

if (searchToggle && searchPanel && searchInput) {
    searchPanel.hidden = true;
    searchToggle.setAttribute('aria-expanded', 'false');

    searchToggle.addEventListener('click', (event) => {
        event.preventDefault();
        searchPanel.hidden = !searchPanel.hidden;
        searchToggle.setAttribute('aria-expanded', String(!searchPanel.hidden));

        if (!searchPanel.hidden) {
            searchInput.focus();
        }
    });

    searchPanel.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            searchPanel.hidden = true;
            searchToggle.setAttribute('aria-expanded', 'false');
            searchToggle.focus();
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
            copyStatus.textContent = 'Story link copied.';
        } catch {
            copyStatus.textContent = 'Copy the link from your browser’s address bar.';
        }
    });
}

const errorSummary = document.querySelector('[data-error-summary]');
if (errorSummary) {
    errorSummary.focus();
}
