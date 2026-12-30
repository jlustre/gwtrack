const OPEN_GROUPS_KEY = 'gwtrack.sidebar.openGroups';

const TOP_ACTIVE = ['bg-gw-accent', 'text-gw-primary'];
const TOP_INACTIVE = ['text-slate-200', 'hover:bg-white/10', 'hover:text-white'];
const CHILD_ACTIVE = ['bg-white', 'text-gw-primary'];
const CHILD_INACTIVE = ['text-slate-300', 'hover:bg-white/10', 'hover:text-white'];

let documentListenersBound = false;
let intendedNavigation = null;

function normalizedPath(url) {
    const parsed = new URL(url, window.location.href);

    return parsed.pathname.replace(/\/$/, '') || '/';
}

function destinationReached(url) {
    const current = new URL(window.location.href);
    const target = new URL(url, window.location.href);

    if (normalizedPath(current.href) !== normalizedPath(target.href)) {
        return false;
    }

    return target.search === '' || current.search === target.search;
}

function rememberNavigation(url) {
    intendedNavigation = url;
}

function clearNavigationIntent() {
    intendedNavigation = null;
}

function restoreIntendedNavigation() {
    if (! intendedNavigation || destinationReached(intendedNavigation)) {
        intendedNavigation = null;

        return;
    }

    if (window.Livewire?.navigate) {
        window.Livewire.navigate(intendedNavigation);

        return;
    }

    window.location.assign(intendedNavigation);
}

function navigateTo(url) {
    rememberNavigation(url);

    if (window.Livewire?.navigate) {
        window.Livewire.navigate(url);

        return;
    }

    window.location.assign(url);
}

function getNav() {
    return document.getElementById('gw-sidebar-navigation');
}

function readSavedOpenGroups() {
    try {
        const raw = localStorage.getItem(OPEN_GROUPS_KEY);

        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

function persistOpenGroups(nav) {
    const open = [...nav.querySelectorAll('[data-sidebar-group-button]')]
        .filter((button) => button.dataset.open === 'true')
        .map((button) => button.dataset.sidebarGroup);

    localStorage.setItem(OPEN_GROUPS_KEY, JSON.stringify(open));
}

function setGroupOpen(nav, group, open) {
    const button = nav.querySelector(`[data-sidebar-group-button][data-sidebar-group="${group}"]`);
    const panel = nav.querySelector(`[data-sidebar-group-panel][data-sidebar-group="${group}"]`);

    if (! button || ! panel) {
        return;
    }

    button.dataset.open = open ? 'true' : 'false';
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.hidden = ! open;
}

function closeOtherGroups(nav, exceptGroup = '') {
    nav.querySelectorAll('[data-sidebar-group-button]').forEach((button) => {
        const group = button.dataset.sidebarGroup || '';

        if (group && group !== exceptGroup) {
            setGroupOpen(nav, group, false);
        }
    });
}

function openGroupExclusive(nav, group) {
    if (! group) {
        return;
    }

    closeOtherGroups(nav, group);
    setGroupOpen(nav, group, true);
}

function openGroupFirstItem(nav, group) {
    const panel = nav.querySelector(`[data-sidebar-group-panel][data-sidebar-group="${group}"]`);
    const firstLink = panel?.querySelector('[data-sidebar-link]');

    openGroupExclusive(nav, group);
    persistOpenGroups(nav);

    if (! firstLink) {
        return;
    }

    const current = new URL(window.location.href);
    const target = new URL(firstLink.href, window.location.href);

    if (normalizedPath(current.href) === normalizedPath(target.href) && current.search === target.search) {
        return;
    }

    navigateTo(firstLink.href);
}

function linkStyleGroups(link) {
    return link.dataset.sidebarGroup ? { active: CHILD_ACTIVE, inactive: CHILD_INACTIVE } : { active: TOP_ACTIVE, inactive: TOP_INACTIVE };
}

function applyLinkActiveState(link, active) {
    const styles = linkStyleGroups(link);

    link.classList.remove(...styles.active, ...styles.inactive);
    link.classList.add(...(active ? styles.active : styles.inactive));
    link.toggleAttribute('data-sidebar-active', active);
}

function linkMatchesUrl(link, current) {
    try {
        const target = new URL(link.href, window.location.href);

        if (target.origin !== current.origin) {
            return false;
        }

        if (link.dataset.activeStrict === 'true') {
            return target.pathname.replace(/\/$/, '') === current.pathname.replace(/\/$/, '')
                && target.search === current.search;
        }

        const targetPath = target.pathname.replace(/\/$/, '') || '/';
        const currentPath = current.pathname.replace(/\/$/, '') || '/';

        return currentPath === targetPath || currentPath.startsWith(`${targetPath}/`);
    } catch {
        return false;
    }
}

function syncActiveLinkFromUrl(nav) {
    const current = new URL(window.location.href);
    const serverActive = nav.querySelector('[data-sidebar-link][data-server-active-item]');
    let matched = serverActive && linkMatchesUrl(serverActive, current) ? serverActive : null;

    if (! matched) {
        const matches = [...nav.querySelectorAll('[data-sidebar-link]')].filter((link) => linkMatchesUrl(link, current));

        matched = matches.sort((left, right) => {
            const leftPath = new URL(left.href, window.location.href).pathname.length;
            const rightPath = new URL(right.href, window.location.href).pathname.length;

            return rightPath - leftPath;
        })[0] ?? null;
    }

    nav.querySelectorAll('[data-sidebar-link]').forEach((link) => {
        applyLinkActiveState(link, link === matched);
    });

    if (matched?.dataset.sidebarGroup) {
        openGroupExclusive(nav, matched.dataset.sidebarGroup);
    }

    return matched;
}

function syncOpenGroups(nav) {
    const serverActiveGroup = nav.dataset.serverActiveGroup || '';
    const savedOpenGroups = readSavedOpenGroups();
    const defaultOpen = [...nav.querySelectorAll('[data-sidebar-group-button][data-open="true"]')]
        .map((button) => button.dataset.sidebarGroup);
    let openGroups = savedOpenGroups ?? defaultOpen;

    if (serverActiveGroup && ! openGroups.includes(serverActiveGroup)) {
        openGroups = [...openGroups, serverActiveGroup];
    }

    let activeGroup = '';

    if (serverActiveGroup && openGroups.includes(serverActiveGroup)) {
        activeGroup = serverActiveGroup;
    } else if (openGroups.length) {
        activeGroup = openGroups[openGroups.length - 1];
    }

    nav.querySelectorAll('[data-sidebar-group-button]').forEach((button) => {
        setGroupOpen(nav, button.dataset.sidebarGroup, button.dataset.sidebarGroup === activeGroup);
    });

    persistOpenGroups(nav);
}

function bindDocumentListeners() {
    if (documentListenersBound) {
        return;
    }

    documentListenersBound = true;

    document.addEventListener('click', (event) => {
        const nav = getNav();

        if (! nav) {
            return;
        }

        const button = event.target.closest('[data-sidebar-group-button]');

        if (button && nav.contains(button)) {
            event.preventDefault();
            openGroupFirstItem(nav, button.dataset.sidebarGroup || '');

            return;
        }

        const link = event.target.closest('[data-sidebar-link]');

        if (! link || ! nav.contains(link)) {
            return;
        }

        nav.querySelectorAll('[data-sidebar-link]').forEach((entry) => applyLinkActiveState(entry, entry === link));

        const group = link.dataset.sidebarGroup || '';

        if (group) {
            openGroupExclusive(nav, group);
            persistOpenGroups(nav);
        }

        rememberNavigation(link.href);
    });

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[href]');

        if (! link || link.hasAttribute('data-sidebar-link') || link.target === '_blank' || link.hasAttribute('download')) {
            return;
        }

        clearNavigationIntent();
    });

    document.addEventListener('livewire:navigated', restoreIntendedNavigation);

    if (typeof window.addEventListener === 'function') {
        window.addEventListener('popstate', clearNavigationIntent);
    }
}

export function initSidebarNavigation() {
    bindDocumentListeners();

    const nav = getNav();

    if (! nav) {
        return;
    }

    syncOpenGroups(nav);
    syncActiveLinkFromUrl(nav);
}

export function refreshSidebarNavigation() {
    initSidebarNavigation();
}
