const navigation = document.querySelector('#workspace-navigation');
const menuButton = document.querySelector('.workspace-menu-button');
const backdrop = document.querySelector('.workspace-backdrop');
const narrowScreen = window.matchMedia('(max-width: 767px)');

function setNavigation(open) {
    menuButton.setAttribute('aria-expanded', String(open));
    menuButton.setAttribute('aria-label', open ? 'Fermer la navigation' : 'Ouvrir la navigation');
    navigation.classList.toggle('is-open', open);
    backdrop.hidden = !open;

    if (open) {
        navigation.querySelector('a').focus();
    } else if (narrowScreen.matches) {
        menuButton.focus();
    }
}

if (navigation && menuButton && backdrop) {
    menuButton.addEventListener('click', () => setNavigation(backdrop.hidden));
    backdrop.addEventListener('click', () => setNavigation(false));
    narrowScreen.addEventListener('change', () => {
        if (!backdrop.hidden) setNavigation(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !backdrop.hidden) setNavigation(false);
    });
    document.addEventListener('focusin', (event) => {
        if (!backdrop.hidden && event.target !== menuButton && !navigation.contains(event.target)) {
            setNavigation(false);
        }
    });
}

const editorialBody = document.querySelector('.workspace-editor-body');
document.querySelectorAll('[data-editor-insert]').forEach((control) => {
    control.addEventListener('click', () => {
        const tag = control.dataset.editorInsert;
        const start = editorialBody.selectionStart;
        const end = editorialBody.selectionEnd;
        const selected = editorialBody.value.slice(start, end);
        editorialBody.setRangeText('<' + tag + '>' + selected + '</' + tag + '>', start, end, 'select');
        editorialBody.focus();
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
