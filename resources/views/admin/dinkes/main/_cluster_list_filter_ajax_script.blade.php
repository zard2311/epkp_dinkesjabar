(function () {
    function reexecuteScripts(container) {
        container.querySelectorAll('script').forEach(function (oldScript) {
            var script = document.createElement('script');
            if (oldScript.src) {
                script.src = oldScript.src;
            } else {
                script.textContent = oldScript.textContent;
            }
            oldScript.parentNode.replaceChild(script, oldScript);
        });
    }

    function initClusterListFilterAjax(formId, resultsId) {
        var form = document.getElementById(formId);
        var results = document.getElementById(resultsId);
        if (!form || !results) {
            return;
        }

        var loading = false;
        var resetBtn = form.querySelector('.cluster-filter-reset-btn');
        var searchInput = form.querySelector('[name="search"]');
        var statusSelect = form.querySelector('[name="status_filter"]');

        function syncResetButton() {
            if (!resetBtn) {
                return;
            }
            var hasSearch = searchInput && searchInput.value.trim() !== '';
            var hasStatus = statusSelect && statusSelect.value !== '';
            resetBtn.classList.toggle('d-none', !(hasSearch || hasStatus));
        }

        function buildUrl() {
            var url = new URL(form.getAttribute('action') || window.location.href, window.location.origin);
            var params = new URLSearchParams(new FormData(form));

            params.forEach(function (value, key) {
                if (value === '') {
                    params.delete(key);
                }
            });

            params.delete('page');
            url.search = params.toString();
            return url;
        }

        function afterContentSwap() {
            reexecuteScripts(results);
            if (typeof window.bindAllClusterForms === 'function') {
                window.bindAllClusterForms();
            }
            if (typeof window.initClusterSearchClear === 'function') {
                window.initClusterSearchClear(form);
            }
            syncResetButton();
        }

        function loadList(url, pushState) {
            if (loading) {
                return;
            }

            loading = true;
            results.classList.add('is-loading');

            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                credentials: 'same-origin'
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Gagal memuat data.');
                    }
                    return response.text();
                })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var next = doc.getElementById(resultsId);

                    if (!next) {
                        throw new Error('Konten tidak ditemukan.');
                    }

                    results.innerHTML = next.innerHTML;

                    if (pushState !== false) {
                        history.pushState({ clusterListFilter: true }, '', url.toString());
                    }

                    afterContentSwap();
                })
                .catch(function () {
                    window.location.href = url.toString();
                })
                .finally(function () {
                    loading = false;
                    results.classList.remove('is-loading');
                });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            loadList(buildUrl(), true);
        });

        if (statusSelect) {
            statusSelect.addEventListener('change', function () {
                syncResetButton();
                loadList(buildUrl(), true);
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', syncResetButton);
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    loadList(buildUrl(), true);
                }
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                if (searchInput) {
                    searchInput.value = '';
                    var wrap = searchInput.closest('.cluster-filter-search');
                    if (wrap) {
                        wrap.classList.remove('has-clear');
                        var clearBtn = wrap.querySelector('.cluster-search-clear');
                        if (clearBtn) {
                            clearBtn.classList.add('d-none');
                        }
                    }
                }
                if (statusSelect) {
                    statusSelect.value = '';
                }
                syncResetButton();
                loadList(buildUrl(), true);
            });
        }

        window.addEventListener('popstate', function () {
            loadList(new URL(window.location.href), false);
        });

        syncResetButton();
    }

    initClusterListFilterAjax('cluster-filter-form', 'cluster-list-results');
})();
