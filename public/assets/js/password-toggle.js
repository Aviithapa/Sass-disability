/**
 * Adds a show/hide (eye) toggle to every password input on the page.
 * Works for plain forms and Livewire components (re-applies after DOM updates).
 */
(function () {
    'use strict';
    if (window.__pwToggleLoaded) return;
    window.__pwToggleLoaded = true;

    var EYE =
        '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    var EYE_OFF =
        '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

    function render(btn, input) {
        var visible = input.type === 'text';
        var state = visible ? 'shown' : 'hidden';
        if (btn.getAttribute('data-state') === state) return; // avoid observer loops
        btn.setAttribute('data-state', state);
        btn.innerHTML = visible ? EYE_OFF : EYE;
        btn.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        btn.setAttribute('aria-pressed', visible ? 'true' : 'false');
    }

    function enhance(input) {
        var next = input.nextElementSibling;
        if (next && next.classList.contains('pw-toggle')) {
            render(next, input); // keep icon in sync after a Livewire re-render
            return;
        }

        var parent = input.parentElement;
        if (getComputedStyle(parent).position === 'static') {
            parent.style.position = 'relative';
        }
        input.style.paddingRight = '2.5rem';

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'pw-toggle';
        btn.tabIndex = 0;
        btn.style.cssText =
            'position:absolute;right:10px;top:50%;transform:translateY(-50%);' +
            'background:none;border:0;padding:0;line-height:0;cursor:pointer;color:#6c757d;z-index:5;';
        input.insertAdjacentElement('afterend', btn);
        render(btn, input);
    }

    function scan(root) {
        (root || document)
            .querySelectorAll('input[type="password"], input[data-pw-toggle]')
            .forEach(function (input) {
                input.setAttribute('data-pw-toggle', '');
                enhance(input);
            });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.pw-toggle');
        if (!btn) return;
        var input = btn.previousElementSibling;
        if (!input || !input.hasAttribute('data-pw-toggle')) return;
        input.type = input.type === 'password' ? 'text' : 'password';
        render(btn, input);
        input.focus();
    });

    function init() {
        scan();
        var pending = false;
        new MutationObserver(function () {
            if (pending) return;
            pending = true;
            requestAnimationFrame(function () {
                pending = false;
                scan();
            });
        }).observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['type'] });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
