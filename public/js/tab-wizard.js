window.initTabWizard = function ({
    tabId = 'myTab',
    defaultTabSelector = '#pemohon-tab',
    btnPrevId = 'btnPrevTab',
    btnNextId = 'btnNextTab',
    btnSubmitId = 'btnSubmit',
} = {}) {

    const tabContainer = document.getElementById(tabId);
    if (!tabContainer) return;

    const btnPrev = document.getElementById(btnPrevId);
    const btnNext = document.getElementById(btnNextId);
    const btnSend = document.getElementById(btnSubmitId);

    const ACTIVE_KEY  = `tabs:${tabId}:active`;
    const VISITED_KEY = `tabs:${tabId}:visited`;
    const UNLOCK_KEY  = `tabs:${tabId}:unlocked`;

    const getTarget = (el) => {
        if (!el) return null;
        let tgt = el.getAttribute('data-bs-target') || el.getAttribute('href');
        if (tgt) return tgt;

        const controls = el.getAttribute('aria-controls');
        if (controls) return `#${controls}`;

        return null;
    };

    const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

    let visited  = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
    let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

    const activeIndex = () => getTabs().findIndex(t => t.classList.contains('active'));
    const safeActiveIndex = () => {
        const i = activeIndex();
        return i === -1 ? 0 : i;
    };

    const showIndex = (i) => {
        const tabs = getTabs();
        if (i < 0 || i >= tabs.length) return;

        if (window.bootstrap?.Tab) {
            new bootstrap.Tab(tabs[i]).show();
        } else {
            tabs.forEach(t => t.classList.remove('active'));
            tabs[i].classList.add('active');
        }
    };

    const markVisited = (target) => {
        if (!target) return;
        visited.add(target);
        sessionStorage.setItem(VISITED_KEY, JSON.stringify([...visited]));
    };

    const toggleHeaderClicks = (lock) => {
        getTabs().forEach((t) => {
            const isActive = t.classList.contains('active');
            if (lock && !isActive) {
                t.classList.add('disabled');
                t.setAttribute('aria-disabled', 'true');
            } else {
                t.classList.remove('disabled');
                t.setAttribute('aria-disabled', 'false');
            }
        });
    };

    const updateButtons = () => {
        const tabs = getTabs();
        const i = safeActiveIndex();
        const isFirst = i <= 0;
        const isLast  = i >= tabs.length - 1;

        btnPrev?.classList.toggle('d-none', isFirst);
        if (btnPrev) btnPrev.disabled = isFirst;

        btnNext?.classList.toggle('d-none', isLast);
        if (btnNext) btnNext.disabled = isLast;

        btnSend?.classList.toggle('d-none', !isLast);
    };

    // prevent disabled click
    tabContainer.addEventListener('click', (e) => {
        const link = e.target.closest('.nav-link');
        if (link?.classList.contains('disabled')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

    // save before submit
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const tabs = getTabs();
            const idx  = safeActiveIndex();
            const tgt  = tabs[idx] ? getTarget(tabs[idx]) : null;
            if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
        }, { capture: true });
    });

    // restore or default (mark pemohon visited even when restoring another tab)
    (function restoreOrDefault() {
        const tabs = getTabs();
        if (!tabs.length) return;

        const firstTab = tabContainer.querySelector(defaultTabSelector) || tabs[0];
        const firstTarget = getTarget(firstTab);
        markVisited(firstTarget); // ✅ always mark first step

        const saved = sessionStorage.getItem(ACTIVE_KEY);

        let tabToShow;
        if (!saved) {
            tabToShow = firstTab;
        } else {
            const savedTab = tabContainer.querySelector(
                `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`
            );
            tabToShow = savedTab || firstTab;
        }

        const target0 = getTarget(tabToShow);
        if (target0) {
            sessionStorage.setItem(ACTIVE_KEY, target0);
            markVisited(target0);
        }

        if (window.bootstrap?.Tab) {
            new bootstrap.Tab(tabToShow).show();
        } else {
            tabs.forEach(t => t.classList.remove('active'));
            tabToShow.classList.add('active');
        }
    })();

    toggleHeaderClicks(!unlocked);
    updateButtons();

    tabContainer.addEventListener('shown.bs.tab', (e) => {
        const target = getTarget(e.target);
        if (target) {
            sessionStorage.setItem(ACTIVE_KEY, target);
            markVisited(target);
        }

        const totalTabs = getTabs().length;
        if (!unlocked && visited.size >= totalTabs) {
            unlocked = true;
            sessionStorage.setItem(UNLOCK_KEY, '1');
            toggleHeaderClicks(false);
        } else if (!unlocked) {
            toggleHeaderClicks(true);
        }

        updateButtons();
    });

    btnPrev?.addEventListener('click', () => showIndex(safeActiveIndex() - 1));
    btnNext?.addEventListener('click', () => showIndex(safeActiveIndex() + 1));
};
