/**
 * Recommendation Widget — on-demand loader (Page 2 / Path C)
 * ==========================================================
 * Vanilla JS. Scoped per [data-rec-widget] container.
 * Does NOT auto-fetch on init — user clicks "Muat Saran AI" first.
 *
 * API: GET /api/recommendations/{puskesmasId}/{indicatorId}?year=&triwulan=&version=
 * Response (Patch 5): { skipped, skip_reason, urgency_level, cards[] }
 */
(function () {
    'use strict';

    var CONFIG = window.RecWidgetConfig || {};
    var API_BASE = (CONFIG.apiBase || '/api').replace(/\/$/, '');
    var PREVIEW_MAX = 300;

    var SKIP_LABEL = {
        INDICATOR_NOT_FOUND: 'Indikator tidak ditemukan',
        CLUSTER_MANAJEMEN_EXCLUDED: 'Indikator manajemen — tidak menghasilkan rekomendasi AI',
        NO_PERFORMANCE_DATA: 'Belum ada data capaian untuk periode ini',
        TARGET_DENOMINATOR_ZERO: 'Target nol — tidak dapat dihitung',
        VERSION_NOT_FOUND: 'Versi narasi tidak aktif',
        NO_NARRATIVES_FOR_URGENCY: 'Belum ada narasi untuk tingkat urgensi ini',
        MANAGEMENT_NOT_FOUND: 'Data penilaian manajemen tidak ditemukan',
        SKOR_NOT_ELIGIBLE: 'Skor indikator tidak memerlukan rekomendasi AI',
        TFIDF_ARTIFACTS_MISSING: 'Artefak TF-IDF belum tersedia — jalankan pipeline offline',
        NO_RECOMMENDATIONS: 'Tidak ada rekomendasi yang cocok untuk skor ini'
    };

    var URGENCY_BADGE = {
        TINGGI: { cls: 'rec-urgency-badge--tinggi', label: 'TINGGI' },
        SEDANG: { cls: 'rec-urgency-badge--sedang', label: 'SEDANG' },
        RENDAH: { cls: 'rec-urgency-badge--rendah', label: 'RENDAH' }
    };

    function qs(sel, root) {
        return (root || document).querySelector(sel);
    }

    function qsa(sel, root) {
        return Array.prototype.slice.call((root || document).querySelectorAll(sel));
    }

    function escapeHtml(s) {
        if (s == null) return '';
        return String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function truncate(s, max) {
        s = String(s || '');
        if (s.length <= max) return { short: s, truncated: false };
        return { short: s.slice(0, max) + '…', truncated: true };
    }

    function fetchJson(url, csrf) {
        var headers = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        if (csrf) headers['X-CSRF-TOKEN'] = csrf;
        return fetch(url, { headers: headers, credentials: 'same-origin' })
            .then(function (r) {
                if (!r.ok) throw new Error('HTTP ' + r.status + ' ' + r.statusText);
                return r.json();
            });
    }

    function normalizeResult(payload) {
        if (payload && payload.recommendation) {
            return payload.recommendation;
        }
        return payload || {};
    }

    function showEl(el, visible) {
        if (!el) return;
        if (visible) {
            el.hidden = false;
            el.classList.add('rec-widget__fade-in');
            el.classList.remove('rec-widget__fade-out');
        } else {
            el.classList.add('rec-widget__fade-out');
            el.hidden = true;
        }
    }

    function resetPanel(widget) {
        var panel = qs('[data-rec-panel]', widget);
        var loadBtn = qs('[data-rec-load]', widget);
        var loading = qs('[data-rec-loading]', widget);
        var cards = qs('[data-rec-cards]', widget);
        var error = qs('[data-rec-error]', widget);
        var skip = qs('[data-rec-skip]', widget);
        var dismiss = qs('[data-rec-dismiss-all]', widget);
        var urgencyRow = qs('[data-rec-urgency-row]', widget);

        showEl(loading, false);
        showEl(error, false);
        showEl(skip, false);
        showEl(dismiss, false);
        showEl(urgencyRow, false);
        if (cards) cards.innerHTML = '';

        showEl(panel, false);
        if (loadBtn) loadBtn.hidden = false;
    }

    function showLoadButton(widget) {
        var loadBtn = qs('[data-rec-load]', widget);
        if (loadBtn) loadBtn.hidden = false;
    }

    function hideLoadButton(widget) {
        var loadBtn = qs('[data-rec-load]', widget);
        if (loadBtn) loadBtn.hidden = true;
    }

    function setHiddenAudit(widget, recId, cardText, urgency) {
        var sel = qs('[data-rec-selected-rec-id]', widget);
        var orig = qs('[data-rec-original-card-text]', widget);
        var urg = qs('[data-rec-urgency-snapshot]', widget);
        if (sel) sel.value = recId != null ? String(recId) : '';
        if (orig) orig.value = cardText != null ? String(cardText) : '';
        if (urg) urg.value = urgency != null ? String(urgency) : '';
    }

    function getTextarea(widget) {
        return qs('[data-rec-textarea]', widget) || qs('textarea', widget);
    }

    function renderUrgencyBadge(widget, level) {
        var row = qs('[data-rec-urgency-row]', widget);
        var badge = qs('[data-rec-urgency-badge]', widget);
        if (!row || !badge) return;

        var meta = URGENCY_BADGE[level] || URGENCY_BADGE.RENDAH;
        badge.className = 'rec-widget__urgency-badge ' + meta.cls;
        badge.textContent = meta.label;
        showEl(row, true);
    }

    function renderSkipState(widget, result) {
        var skipEl = qs('[data-rec-skip]', widget);
        var dismiss = qs('[data-rec-dismiss-all]', widget);
        if (!skipEl) return;

        var label = SKIP_LABEL[result.skip_reason] || result.skip_reason || 'Tidak ada rekomendasi';
        skipEl.innerHTML = '<div class="rec-widget__skip-msg">' + escapeHtml(label) + '</div>';
        showEl(skipEl, true);
        showEl(dismiss, true);
    }

    function buildCardElement(widget, card, urgencyLevel, index) {
        var article = document.createElement('article');
        article.className = 'rec-widget__card rec-widget__fade-in';
        article.setAttribute('data-rec-card', String(index));

        var fullText = card.text_full || card.text_short || card.recommendation_text_full || card.recommendation_text_short || '';
        // Fix encoding issues from backend where UTF-8 bullet point is corrupted
        fullText = fullText.replace(/\u0393\u00C7\u00F3/g, '•').replace(/ΓÇó/g, '•');
        var preview = truncate(fullText, PREVIEW_MAX);

        var head = document.createElement('header');
        head.className = 'rec-widget__card-head rec-widget__card-head--badge-only';

        var badge = document.createElement('span');
        var urgMeta = URGENCY_BADGE[urgencyLevel] || URGENCY_BADGE.RENDAH;
        badge.className = 'rec-widget__card-urgency ' + urgMeta.cls;
        badge.textContent = urgMeta.label;

        head.appendChild(badge);

        var body = document.createElement('div');
        body.className = 'rec-widget__card-body';

        var previewEl = document.createElement('div');
        previewEl.className = 'rec-widget__card-preview';
        previewEl.textContent = preview.short;

        body.appendChild(previewEl);

        if (preview.truncated || (card.text_full && card.text_full !== card.text_short)) {
            var detail = document.createElement('div');
            detail.className = 'rec-widget__card-detail';
            detail.hidden = true;
            detail.textContent = fullText;

            var toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'rec-widget__card-toggle';
            toggle.textContent = 'Lihat detail';
            toggle.addEventListener('click', function () {
                var open = !detail.hidden;
                detail.hidden = open;
                previewEl.hidden = !open;
                toggle.textContent = open ? 'Lihat detail' : 'Sembunyikan';
            });

            body.appendChild(toggle);
            body.appendChild(detail);
        }

        var actions = document.createElement('div');
        actions.className = 'rec-widget__card-actions';

        var useBtn = document.createElement('button');
        useBtn.type = 'button';
        useBtn.className = 'btn btn-sm btn-outline-success rec-widget__card-use';
        useBtn.textContent = 'Gunakan ini';
        useBtn.addEventListener('click', function () {
            applyCard(widget, fullText, card.rec_id, urgencyLevel);
        });

        actions.appendChild(useBtn);

        article.appendChild(head);
        article.appendChild(body);
        article.appendChild(actions);

        return article;
    }

    function applyCard(widget, text, recId, urgencyLevel) {
        var ta = getTextarea(widget);
        if (ta) {
            ta.value = text;
            ta.dispatchEvent(new Event('input', { bubbles: true }));
            ta.dispatchEvent(new Event('change', { bubbles: true }));
        }

        setHiddenAudit(widget, recId, text, urgencyLevel);

        var printId = ta && ta.getAttribute('data-print-target');
        if (printId) {
            var printEl = document.getElementById(printId);
            if (printEl) {
                printEl.innerHTML = escapeHtml(text).replace(/\n/g, '<br>');
            }
        }

        resetPanel(widget);
        showLoadButton(widget);

        try {
            widget.dispatchEvent(new CustomEvent('rec-widget:applied', {
                bubbles: true,
                detail: {
                    text: text,
                    recId: recId,
                    urgencyLevel: urgencyLevel
                }
            }));
        } catch (e) { /* noop */ }
    }

    function renderCards(widget, result) {
        var container = qs('[data-rec-cards]', widget);
        var dismiss = qs('[data-rec-dismiss-all]', widget);
        if (!container) return;

        container.innerHTML = '';
        var urgency = result.urgency_level || result.urgency || 'RENDAH';

        var cards = result.cards || result.narratives || [];
        if (!cards.length) {
            container.innerHTML = '<div class="rec-widget__empty">Tidak ada narasi yang dapat ditampilkan.</div>';
            showEl(dismiss, true);
            return;
        }

        cards.forEach(function (card, i) {
            var normalized = {
                rec_id: card.rec_id || card.id,
                rec_rank: card.rec_rank || card.rank || (i + 1),
                text_short: card.text_short || card.recommendation_text_short || '',
                text_full: card.text_full || card.recommendation_text_full || card.text || card.recommendation_text_short || ''
            };
            container.appendChild(buildCardElement(widget, normalized, urgency, i));
        });

        showEl(dismiss, true);
    }

    function openPanel(widget) {
        var panel = qs('[data-rec-panel]', widget);
        showEl(panel, true);
    }

    function dispatchLoaded(widget, detail) {
        try {
            widget.dispatchEvent(new CustomEvent('rec-widget:loaded', { detail: detail || {} }));
        } catch (e) { /* IE11 fallback not required */ }
    }

    function load(widget) {
        var mode = widget.dataset.mode || 'single';
        var puskesmasId = widget.dataset.puskesmasId;
        var indicatorId = widget.dataset.indicatorId;
        var managementId = widget.dataset.managementId;
        var cluster = parseInt(widget.dataset.cluster || '0', 10);
        var year = widget.dataset.year;
        var triwulan = widget.dataset.triwulan;
        var version = widget.dataset.version;
        var csrf = widget.dataset.csrf;

        if (cluster === 1) {
            if (!managementId) {
                return;
            }
        } else if (mode === 'single' && (!puskesmasId || !indicatorId)) {
            return;
        }

        hideLoadButton(widget);
        openPanel(widget);

        var loading = qs('[data-rec-loading]', widget);
        var cards = qs('[data-rec-cards]', widget);
        var error = qs('[data-rec-error]', widget);
        var skip = qs('[data-rec-skip]', widget);
        var dismiss = qs('[data-rec-dismiss-all]', widget);
        var urgencyRow = qs('[data-rec-urgency-row]', widget);
        var errorMsg = qs('[data-rec-error-message]', widget);

        if (cards) cards.innerHTML = '';
        showEl(loading, true);
        showEl(error, false);
        showEl(skip, false);
        showEl(dismiss, false);
        showEl(urgencyRow, false);

        var apiBase = widget.dataset.apiBase || API_BASE;
        var url;
        if (cluster === 1) {
            url = apiBase + '/management/' + managementId + '/recommendations';
        } else {
            var qsParams = '?year=' + encodeURIComponent(year)
                + '&triwulan=' + encodeURIComponent(triwulan)
                + '&version=' + encodeURIComponent(version);
            url = apiBase + '/recommendations/' + puskesmasId + '/' + indicatorId + qsParams;
        }

        fetchJson(url, csrf)
            .then(function (payload) {
                showEl(loading, false);
                var result = normalizeResult(payload);

                if (result.skipped) {
                    renderSkipState(widget, result);
                    dispatchLoaded(widget, { success: true, skipped: true, hadCards: false });
                    return;
                }

                renderCards(widget, result);
                renderUrgencyBadge(widget, result.urgency_level || result.urgency || '');
                setHiddenAudit(widget, null, '', result.urgency_level || result.urgency || '');
                dispatchLoaded(widget, {
                    success: true,
                    skipped: false,
                    hadCards: (result.cards || result.narratives || []).length > 0,
                    urgency: result.urgency_level || result.urgency || null
                });
            })
            .catch(function (err) {
                showEl(loading, false);
                showEl(error, true);
                if (errorMsg) errorMsg.textContent = err.message || 'Unknown error';
                showEl(dismiss, true);
                console.error('[rec-widget]', err);
                dispatchLoaded(widget, { success: false, hadCards: false, error: err.message });
            });
    }

    function initWidget(widget) {
        if (widget.dataset.recInited === '1') return;
        widget.dataset.recInited = '1';

        widget.addEventListener('click', function (ev) {
            var loadBtn = ev.target.closest('[data-rec-load]');
            var retryBtn = ev.target.closest('[data-rec-retry]');
            var dismissBtn = ev.target.closest('[data-rec-dismiss-all]');

            if (loadBtn) {
                ev.preventDefault();
                load(widget);
            } else if (retryBtn) {
                ev.preventDefault();
                load(widget);
            } else if (dismissBtn) {
                ev.preventDefault();
                resetPanel(widget);
                showLoadButton(widget);
            }
        });
    }

    function init() {
        qsa('[data-rec-widget="true"]').forEach(initWidget);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    window.RecWidget = {
        init: init,
        initWidget: initWidget,
        load: load,
        applyCard: applyCard,
        resetPanel: resetPanel
    };
})();
