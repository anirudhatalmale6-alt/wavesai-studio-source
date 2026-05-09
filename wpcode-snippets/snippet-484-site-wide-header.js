
document.addEventListener('DOMContentLoaded', function () {
    const toolsItem = document.querySelector('.wavesai-mega-tools');

    if (!toolsItem) return;

    const toolsLink = toolsItem.querySelector(':scope > a.menu-link');
    const submenu = toolsItem.querySelector(':scope > ul.children, :scope > ul.sub-menu');
    const toggleBtn = toolsItem.querySelector(':scope > button.ast-menu-toggle');

    function closeOtherMenus() {
        document.querySelectorAll('.menu-item-has-children.submenu-open').forEach(function (item) {
            if (item !== toolsItem) {
                item.classList.remove('submenu-open');
                const menu = item.querySelector(':scope > ul.sub-menu, :scope > ul.children');
                const btn = item.querySelector(':scope > button.ast-menu-toggle, :scope > a .dropdown-menu-toggle');

                if (menu) menu.style.display = 'none';
                if (btn) btn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function toggleToolsMenu(event) {
        event.preventDefault();
        event.stopPropagation();

        if (!submenu) return;

        const isOpen = toolsItem.classList.contains('submenu-open');

        closeOtherMenus();

        if (isOpen) {
            toolsItem.classList.remove('submenu-open');
            submenu.style.display = 'none';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        } else {
            toolsItem.classList.add('submenu-open');
            submenu.style.display = 'block';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        }
    }

    /* Tools text click should open submenu, not /tools/ page */
    if (toolsLink) {
        toolsLink.addEventListener('click', toggleToolsMenu);
    }

    /* Arrow button also opens submenu */
    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleToolsMenu);
    }

    /* Close when clicking outside */
    document.addEventListener('click', function (event) {
        if (!toolsItem.contains(event.target) && submenu) {
            toolsItem.classList.remove('submenu-open');
            submenu.style.display = 'none';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });
});
