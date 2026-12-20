(function () {
    var form = document.getElementById('assessment-filter-form');
    var results = document.getElementById('assessment-list-results');
    if (!form || !results) {
        return;
    }

    var loading = false;

    function buildUrl(page) {
        var url = new URL(form.getAttribute('action') || window.location.pathname, window.location.origin);
        var params = new URLSearchParams(new FormData(form));

        params.forEach(function (value, key) {
            if (value === '') {
                params.delete(key);
            }
        });

        if (page) {
            params.set('page', page);
        } else {
            params.delete('page');
        }

        url.search = params.toString();
        return url;
    }

    function bindPagination() {
        results.querySelectorAll('.pagination a[href]').forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                loadList(new URL(link.href), true);
            });
        });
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
                results.innerHTML = html;
                if (pushState !== false) {
                    history.pushState({ assessmentFilter: true }, '', url.toString());
                }
                bindPagination();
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

    form.querySelectorAll('select[name="type"]').forEach(function (select) {
        select.addEventListener('change', function () {
            loadList(buildUrl(), true);
        });
    });

    var searchInput = form.querySelector('[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                loadList(buildUrl(), true);
            }
        });
    }

    window.addEventListener('popstate', function () {
        loadList(new URL(window.location.href), false);
    });

    bindPagination();
})();
