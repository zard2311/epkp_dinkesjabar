(function () {
    function initClusterSearchClear(root) {
        (root || document).querySelectorAll('.cluster-filter-search').forEach(function (wrap) {
            if (wrap.dataset.clearBound === '1') {
                return;
            }

            var form = wrap.closest('form');
            var input = wrap.querySelector('input[type="search"], input[type="text"], input.form-control');
            var clearBtn = wrap.querySelector('.cluster-search-clear');
            if (!input || !clearBtn) {
                return;
            }

            wrap.dataset.clearBound = '1';

            function syncClearState() {
                var hasValue = input.value.trim() !== '';
                clearBtn.classList.toggle('d-none', !hasValue);
                wrap.classList.toggle('has-clear', hasValue);
            }

            clearBtn.addEventListener('click', function () {
                input.value = '';
                syncClearState();
                input.dispatchEvent(new Event('input', { bubbles: true }));

                if (!form) {
                    return;
                }

                if (form.method && form.method.toLowerCase() === 'post' && !form.hasAttribute('data-search-form')) {
                    return;
                }

                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
                }
            });

            input.addEventListener('input', syncClearState);
            syncClearState();
        });
    }

    window.initClusterSearchClear = initClusterSearchClear;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initClusterSearchClear();
        });
    } else {
        initClusterSearchClear();
    }
})();
