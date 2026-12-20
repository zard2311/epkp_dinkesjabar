(function () {
    var clusterSearch = @json(request('search'));
    var clusterStatusFilter = @json(request('status_filter'));
    var clusterSaId = @json(isset($sa_id) ? $sa_id : null);
    var SCROLL_KEY = 'scrollPos';
    var ACTION_ROW_KEY = 'clusterActionRowId';
    var HIGHLIGHT_ROW_KEY = 'clusterHighlightRowId';
    var COLLAPSE_KEY = 'clusterActiveCollapseId';
    var HIGHLIGHT_MS = 5000;

    function saveClusterListScrollPos(fromEl) {
        sessionStorage.setItem(SCROLL_KEY, String(window.pageYOffset || window.scrollY || 0));
        if (fromEl) {
            saveClusterActionContext(fromEl);
        }
    }

    function findNextDataRow(row) {
        var next = row.nextElementSibling;
        while (next) {
            if (next.tagName === 'TR' && next.id && next.id.indexOf('row') === 0) {
                return next;
            }
            next = next.nextElementSibling;
        }
        return null;
    }

    function findPreviousDataRow(row) {
        var prev = row.previousElementSibling;
        while (prev) {
            if (prev.tagName === 'TR' && prev.id && prev.id.indexOf('row') === 0) {
                return prev;
            }
            prev = prev.previousElementSibling;
        }
        return null;
    }

    function resolveRowFromTrigger(fromEl) {
        if (!fromEl) {
            return null;
        }
        if (typeof fromEl === 'string') {
            return document.getElementById(fromEl.replace('#', ''));
        }
        if (fromEl.closest) {
            return fromEl.closest('tr[id^="row"]');
        }
        return null;
    }

    function saveClusterActionContext(fromEl) {
        var row = resolveRowFromTrigger(fromEl);
        if (!row) {
            return;
        }

        var nextRow = findNextDataRow(row);
        sessionStorage.setItem(ACTION_ROW_KEY, row.id);
        sessionStorage.setItem(HIGHLIGHT_ROW_KEY, nextRow ? nextRow.id : row.id);

        var collapseEl = row.closest('.collapse');
        if (collapseEl && collapseEl.id) {
            sessionStorage.setItem(COLLAPSE_KEY, collapseEl.id);
        }
    }

    function saveClusterActionContextFromTag(tag) {
        if (!tag) {
            return;
        }
        saveClusterActionContext(tag);
    }

    function isPreviewOnlyClick(el) {
        if (!el) {
            return false;
        }
        if (el.getAttribute('data-target') === '#docPreviewModal') {
            return true;
        }
        if (el.closest('[data-target="#docPreviewModal"]')) {
            return true;
        }
        if (el.getAttribute('target') === '_blank') {
            return true;
        }
        return false;
    }

    function findRowNearScroll() {
        var rows = document.querySelectorAll('table#book-table tr[id^="row"]');
        if (!rows.length) {
            return null;
        }
        var scrollY = window.pageYOffset || window.scrollY || 0;
        var candidate = rows[0];
        for (var i = 0; i < rows.length; i++) {
            if (rows[i].offsetTop + rows[i].offsetHeight / 2 >= scrollY + 80) {
                return rows[i];
            }
            candidate = rows[i];
        }
        return candidate;
    }

    function highlightClusterActionRow() {
        var highlightId = sessionStorage.getItem(HIGHLIGHT_ROW_KEY);
        var actionId = sessionStorage.getItem(ACTION_ROW_KEY);
        sessionStorage.removeItem(HIGHLIGHT_ROW_KEY);
        sessionStorage.removeItem(ACTION_ROW_KEY);

        var row = null;
        if (highlightId) {
            row = document.getElementById(highlightId);
        }
        if (!row && actionId) {
            row = document.getElementById(actionId);
        }
        if (!row && window.location.hash) {
            row = document.querySelector(window.location.hash);
        }
        if (!row) {
            row = findRowNearScroll();
        }
        if (!row) {
            return;
        }

        row.classList.add('cluster-row-highlight');
        setTimeout(function () {
            row.classList.remove('cluster-row-highlight');
        }, HIGHLIGHT_MS);
    }

    function scrollToHashFallback() {
        if (!window.location.hash) {
            return;
        }
        var anchor = document.querySelector(window.location.hash);
        if (anchor) {
            anchor.scrollIntoView({ block: 'center', behavior: 'auto' });
        }
    }

    function openTargetCollapse(callback) {
        var collapseId = sessionStorage.getItem(COLLAPSE_KEY);
        sessionStorage.removeItem(COLLAPSE_KEY);

        if (!collapseId) {
            var targetRowId = sessionStorage.getItem(HIGHLIGHT_ROW_KEY) || sessionStorage.getItem(ACTION_ROW_KEY);
            if (!targetRowId && window.location.hash) {
                targetRowId = window.location.hash.replace('#', '');
            }
            if (targetRowId) {
                var targetRow = document.getElementById(targetRowId);
                if (targetRow) {
                    var parentCollapse = targetRow.closest('.collapse');
                    if (parentCollapse && parentCollapse.id) {
                        collapseId = parentCollapse.id;
                    }
                }
            }
        }

        if (collapseId) {
            var colEl = document.getElementById(collapseId);
            if (colEl && !colEl.classList.contains('show')) {
                if (window.jQuery && window.jQuery(colEl).collapse) {
                    window.jQuery(colEl).collapse('show');
                } else {
                    colEl.classList.add('show');
                }
            }
        }

        if (callback) {
            setTimeout(callback, 200);
        }
    }

    function restoreClusterListScroll() {
        var savedPos = sessionStorage.getItem(SCROLL_KEY);
        var highlightDelay = 150;

        openTargetCollapse(function () {
            var targetRowId = sessionStorage.getItem(HIGHLIGHT_ROW_KEY) || sessionStorage.getItem(ACTION_ROW_KEY);
            var targetRow = targetRowId ? document.getElementById(targetRowId) : null;
            if (!targetRow && window.location.hash) {
                targetRow = document.querySelector(window.location.hash);
            }

            if (savedPos === null) {
                if (targetRow) {
                    targetRow.scrollIntoView({ block: 'center', behavior: 'auto' });
                } else {
                    scrollToHashFallback();
                }
                setTimeout(highlightClusterActionRow, highlightDelay);
                return;
            }

            var top = parseInt(savedPos, 10);
            if (isNaN(top)) {
                sessionStorage.removeItem(SCROLL_KEY);
                if (targetRow) {
                    targetRow.scrollIntoView({ block: 'center', behavior: 'auto' });
                } else {
                    scrollToHashFallback();
                }
                setTimeout(highlightClusterActionRow, highlightDelay);
                return;
            }

            sessionStorage.removeItem(SCROLL_KEY);
            highlightDelay = 600;

            function doScroll() {
                if (targetRow && typeof targetRow.getBoundingClientRect === 'function') {
                    targetRow.scrollIntoView({ block: 'center', behavior: 'auto' });
                } else {
                    window.scrollTo(0, top);
                }
            }

            doScroll();
            requestAnimationFrame(doScroll);
            [50, 150, 300, 500].forEach(function (delay) {
                setTimeout(doScroll, delay);
            });
            window.addEventListener('load', function () {
                setTimeout(doScroll, 50);
            }, { once: true });

            setTimeout(highlightClusterActionRow, highlightDelay);
        });
    }

    function isClusterActionForm(form) {
        return form.querySelector('input[name="tag"]') ||
            (form.id && form.id.indexOf('validation') === 0) ||
            (form.id && form.id.indexOf('save') === 0);
    }

    function appendReturnField(form, name, value) {
        if (!value || form.querySelector('input[name="' + name + '"]')) {
            return;
        }
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        form.appendChild(input);
    }

    function bindClusterForm(form) {
        appendReturnField(form, 'return_search', clusterSearch);
        appendReturnField(form, 'return_status_filter', clusterStatusFilter);
        appendReturnField(form, 'return_sa_id', clusterSaId);

        form.addEventListener('submit', function () {
            saveClusterListScrollPos();
            var tagInput = form.querySelector('input[name="tag"]');
            if (tagInput && tagInput.value) {
                saveClusterActionContextFromTag(tagInput.value);
            }
        }, true);
    }

    function bindAllClusterForms() {
        document.querySelectorAll('form').forEach(function (form) {
            if (!isClusterActionForm(form)) {
                return;
            }
            bindClusterForm(form);
        });
    }

    window.bindAllClusterForms = bindAllClusterForms;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindAllClusterForms);
    } else {
        bindAllClusterForms();
    }

    document.querySelectorAll('table#book-table').forEach(function (table) {
        table.addEventListener('click', function (e) {
            var actionEl = e.target.closest('td:last-child button, td:last-child a, td:last-child [onclick]');
            if (!actionEl) {
                return;
            }
            if (isPreviewOnlyClick(actionEl)) {
                return;
            }
            saveClusterListScrollPos(actionEl);
        }, true);
    });

    if (window.jQuery && !window.jQuery.fn.submit.__clusterListHooked) {
        var originalJqSubmit = window.jQuery.fn.submit;
        window.jQuery.fn.submit = function (handler) {
            if (arguments.length === 0) {
                this.each(function () {
                    if (this.tagName === 'FORM' && isClusterActionForm(this)) {
                        saveClusterListScrollPos();
                        var tagInput = this.querySelector('input[name="tag"]');
                        if (tagInput && tagInput.value) {
                            saveClusterActionContextFromTag(tagInput.value);
                        }
                    }
                });
            }
            return originalJqSubmit.apply(this, arguments);
        };
        window.jQuery.fn.submit.__clusterListHooked = true;
    }

    window.saveClusterListScrollPos = saveClusterListScrollPos;
    window.saveClusterActionContext = saveClusterActionContext;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', restoreClusterListScroll);
    } else {
        restoreClusterListScroll();
    }

    (function initClusterBackToTop() {
        var btn = document.getElementById('clusterBackToTop');
        if (!btn) {
            return;
        }

        var threshold = 300;

        function toggleBackToTop() {
            if ((window.pageYOffset || window.scrollY || 0) > threshold) {
                btn.classList.add('visible');
            } else {
                btn.classList.remove('visible');
            }
        }

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop();
    })();
})();
