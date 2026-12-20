<style>
    /* Styling untuk pagination & search pada card perizinan */
    .card-table-search-wrapper {
        position: relative;
        width: 230px;
        max-width: 100%;
    }
    .card-table-search-wrapper .form-control {
        border-radius: 20px !important;
        padding: 0 28px 0 32px !important;
        height: 34px !important;
        line-height: 32px !important;
        font-size: 0.8125rem;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease-in-out;
        box-sizing: border-box;
    }
    .card-table-search-wrapper .form-control:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 2px rgba(94, 114, 228, 0.15);
    }
    .card-table-search-wrapper .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #8898aa;
        font-size: 0.75rem;
        pointer-events: none;
        line-height: 1;
    }
    .card-table-search-wrapper .clear-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        font-size: 0.75rem;
        cursor: pointer;
        display: none;
        background: transparent;
        border: none;
        padding: 0;
        line-height: 1;
    }
    .card-table-search-wrapper .clear-btn:hover {
        color: #525f7f;
    }
    .card-table-per-page-select,
    .card-paginated-container .card-header select.form-control-sm {
        height: 34px !important;
        line-height: 32px !important;
        border-radius: 20px !important;
        font-size: 0.8125rem;
        padding: 0 12px !important;
        border: 1px solid #dee2e6;
        background-color: #ffffff;
        width: auto !important;
        min-width: 96px;
    }
    .card-table-footer {
        border-top: 1px solid #e9ecef;
        background-color: #fafbfc;
        padding: 0.6rem 1.25rem !important;
    }
    .card-table-pagination .page-link {
        border-radius: 4px !important;
        margin: 0 2px;
        padding: 0.25rem 0.55rem;
        font-size: 0.8125rem;
        color: #525f7f;
        border: 1px solid #e9ecef;
    }
    .card-table-pagination .page-item.active .page-link {
        background-color: #5e72e4;
        border-color: #5e72e4;
        color: #ffffff;
        font-weight: 600;
    }
    .card-table-pagination .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: #f8f9fe;
        border-color: #e9ecef;
        cursor: not-allowed;
    }

    /* Mobile Card View untuk seluruh tabel daftar Perizinan (.card-paginated-table) */
    @media (max-width: 767.98px) {
        .card-paginated-container .card-header {
            padding: 1rem !important;
        }
        .card-paginated-container .card-table-search-wrapper {
            width: 100% !important;
            flex: 1 1 100%;
        }
        .card-paginated-container .card-table-per-page-select,
        .card-paginated-container .card-header select.form-control-sm,
        .card-paginated-container .card-header select.form-control {
            width: 100% !important;
        }
        .card-paginated-container .table-responsive {
            overflow-x: visible !important;
        }
        .card-paginated-table,
        .card-paginated-table tbody {
            display: block !important;
            width: 100% !important;
        }
        .card-paginated-table thead {
            display: none !important;
        }
        .card-paginated-table tbody {
            padding: 0.75rem;
            background: #f8fafc;
        }
        .card-paginated-table tbody tr {
            display: block;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 0.85rem;
            padding: 0.85rem 0.95rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .card-paginated-table tbody tr.empty-data-row,
        .card-paginated-table tbody tr.card-table-no-results {
            padding: 1.25rem 0.75rem;
            text-align: center;
        }
        .card-paginated-table tbody tr td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            width: 100% !important;
            padding: 0.42rem 0 !important;
            border: none !important;
            border-bottom: 1px dashed #f1f5f9 !important;
            text-align: right !important;
            white-space: normal !important;
            font-size: 0.84rem !important;
        }
        .card-paginated-table tbody tr td::before {
            content: attr(data-label);
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            text-align: left;
            flex-shrink: 0;
            max-width: 42%;
            padding-top: 2px;
        }
        .card-paginated-table tbody tr td[colspan] {
            display: block;
            text-align: center !important;
            border-bottom: none !important;
        }
        .card-paginated-table tbody tr td[colspan]::before {
            display: none;
        }
        .card-paginated-table tbody tr td:last-child {
            display: block;
            border-bottom: none !important;
            padding-top: 0.65rem !important;
            padding-bottom: 0 !important;
            text-align: left !important;
        }
        .card-paginated-table tbody tr td:last-child::before {
            display: block;
            margin-bottom: 6px;
            max-width: 100%;
        }
        .card-paginated-table tbody tr td:last-child .btn,
        .card-paginated-table tbody tr td:last-child a.btn {
            width: 100%;
            margin-top: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .card-paginated-table tbody tr td:last-child .d-flex {
            flex-wrap: wrap;
            gap: 6px;
        }
        .card-table-footer {
            flex-direction: column !important;
            align-items: center !important;
            gap: 8px;
            text-align: center;
            padding: 0.85rem 1rem !important;
        }
    }
</style>

<script>
    (function () {
        function escapeHtml(string) {
            return String(string).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }

        function initCardTable(container) {
            var table = container.querySelector('.card-paginated-table');
            if (!table) return;

            var tbody = table.querySelector('tbody');
            if (!tbody) return;

            // Salin teks header <th> ke atribut data-label di setiap <td> untuk tampilan Card Mobile
            var headerLabels = Array.prototype.slice.call(table.querySelectorAll('thead th')).map(function (th) {
                return (th.textContent || '').replace(/\s+/g, ' ').trim();
            });
            Array.prototype.slice.call(tbody.querySelectorAll('tr')).forEach(function (tr) {
                var cells = tr.querySelectorAll('td');
                if (cells.length === 1 && cells[0].hasAttribute('colspan')) return;
                Array.prototype.slice.call(cells).forEach(function (td, idx) {
                    if (!td.hasAttribute('data-label') && headerLabels[idx]) {
                        td.setAttribute('data-label', headerLabels[idx]);
                    }
                });
            });

            // Collect only data rows (exclude empty state or no-result messages)
            var rows = Array.prototype.slice.call(
                tbody.querySelectorAll('tr:not(.empty-data-row):not(.card-table-no-results)')
            );

            var searchInput = container.querySelector('.card-table-search');
            var clearBtn = container.querySelector('.clear-btn');
            var perPageSelect = container.querySelector('.card-table-per-page');
            var footer = container.querySelector('.card-table-footer');
            var infoEl = container.querySelector('.card-table-info');
            var paginationList = container.querySelector('.card-table-pagination');

            var state = {
                currentPage: 1,
                perPage: perPageSelect ? perPageSelect.value : 10,
                searchQuery: ''
            };

            // If table has no initial data rows, hide footer and return
            if (rows.length === 0) {
                if (footer) footer.style.display = 'none';
                if (searchInput) searchInput.disabled = true;
                if (perPageSelect) perPageSelect.disabled = true;
                return;
            }

            if (footer) footer.style.display = '';

            function update() {
                var query = state.searchQuery.trim().toLowerCase();
                var matchedRows = [];

                rows.forEach(function (row) {
                    // Extract text from Puskesmas and Kab/Kota columns if possible, or all cells
                    var text = row.innerText || row.textContent || '';
                    if (!query || text.toLowerCase().indexOf(query) !== -1) {
                        matchedRows.push(row);
                    } else {
                        row.style.display = 'none';
                    }
                });

                var totalMatched = matchedRows.length;
                var pageSize = (state.perPage === 'all') ? totalMatched : parseInt(state.perPage, 10);
                if (isNaN(pageSize) || pageSize <= 0) pageSize = 10;

                var totalPages = Math.ceil(totalMatched / pageSize);
                if (totalPages === 0) totalPages = 1;

                if (state.currentPage > totalPages) state.currentPage = totalPages;
                if (state.currentPage < 1) state.currentPage = 1;

                var startIndex = (state.currentPage - 1) * pageSize;
                var endIndex = (state.perPage === 'all') ? totalMatched : Math.min(startIndex + pageSize, totalMatched);

                // Show only items on current page
                matchedRows.forEach(function (row, idx) {
                    if (idx >= startIndex && idx < endIndex) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Handle no matching results
                var noResultsRow = tbody.querySelector('.card-table-no-results');
                if (totalMatched === 0 && rows.length > 0) {
                    if (!noResultsRow) {
                        noResultsRow = document.createElement('tr');
                        noResultsRow.className = 'card-table-no-results';
                        tbody.appendChild(noResultsRow);
                    }
                    noResultsRow.innerHTML = '<td colspan="100%" class="text-center py-4 text-muted">' +
                        '<i class="fas fa-search mr-2 text-warning"></i> Tidak ditemukan puskesmas yang cocok dengan kata kunci "<strong>' + escapeHtml(query) + '</strong>".' +
                        '</td>';
                    noResultsRow.style.display = '';
                } else if (noResultsRow) {
                    noResultsRow.style.display = 'none';
                }

                // Update info text
                if (infoEl) {
                    if (totalMatched === 0) {
                        infoEl.innerHTML = 'Menampilkan <strong>0</strong> puskesmas (dari <strong>' + rows.length + '</strong> data)';
                    } else {
                        var startDisplay = startIndex + 1;
                        var endDisplay = endIndex;
                        if (query) {
                            infoEl.innerHTML = 'Menampilkan <strong>' + startDisplay + '</strong> - <strong>' + endDisplay + '</strong> dari <strong>' + totalMatched + '</strong> hasil (difilter dari <strong>' + rows.length + '</strong> puskesmas)';
                        } else {
                            infoEl.innerHTML = 'Menampilkan <strong>' + startDisplay + '</strong> - <strong>' + endDisplay + '</strong> dari <strong>' + totalMatched + '</strong> puskesmas';
                        }
                    }
                }

                // Render pagination buttons
                renderPagination(totalPages, state.currentPage);
            }

            function renderPagination(totalPages, currentPage) {
                if (!paginationList) return;
                paginationList.innerHTML = '';

                // Previous button
                var prevLi = document.createElement('li');
                prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
                var prevA = document.createElement('a');
                prevA.className = 'page-link';
                prevA.href = 'javascript:void(0)';
                prevA.setAttribute('aria-label', 'Previous');
                prevA.innerHTML = '<i class="fas fa-angle-left"></i>';
                prevA.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (currentPage > 1) {
                        state.currentPage = currentPage - 1;
                        update();
                    }
                });
                prevLi.appendChild(prevA);
                paginationList.appendChild(prevLi);

                // Page number generation
                var pages = [];
                if (totalPages <= 7) {
                    for (var i = 1; i <= totalPages; i++) pages.push(i);
                } else {
                    pages.push(1);
                    if (currentPage > 4) pages.push('...');

                    var start = Math.max(2, currentPage - 1);
                    var end = Math.min(totalPages - 1, currentPage + 1);
                    for (var j = start; j <= end; j++) {
                        if (pages.indexOf(j) === -1) pages.push(j);
                    }

                    if (currentPage < totalPages - 3) pages.push('...');
                    if (pages.indexOf(totalPages) === -1) pages.push(totalPages);
                }

                pages.forEach(function (p) {
                    var pLi = document.createElement('li');
                    if (p === '...') {
                        pLi.className = 'page-item disabled';
                        pLi.innerHTML = '<span class="page-link">…</span>';
                    } else {
                        pLi.className = 'page-item' + (p === currentPage ? ' active' : '');
                        var pA = document.createElement('a');
                        pA.className = 'page-link';
                        pA.href = 'javascript:void(0)';
                        pA.textContent = p;
                        pA.addEventListener('click', function (e) {
                            e.preventDefault();
                            if (state.currentPage !== p) {
                                state.currentPage = p;
                                update();
                            }
                        });
                        pLi.appendChild(pA);
                    }
                    paginationList.appendChild(pLi);
                });

                // Next button
                var nextLi = document.createElement('li');
                nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
                var nextA = document.createElement('a');
                nextA.className = 'page-link';
                nextA.href = 'javascript:void(0)';
                nextA.setAttribute('aria-label', 'Next');
                nextA.innerHTML = '<i class="fas fa-angle-right"></i>';
                nextA.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        state.currentPage = currentPage + 1;
                        update();
                    }
                });
                nextLi.appendChild(nextA);
                paginationList.appendChild(nextLi);
            }

            // Search input listener with debounce
            if (searchInput) {
                var debounceTimer;
                searchInput.addEventListener('input', function () {
                    clearTimeout(debounceTimer);
                    var val = searchInput.value;
                    if (clearBtn) {
                        clearBtn.style.display = val.length > 0 ? 'block' : 'none';
                    }
                    debounceTimer = setTimeout(function () {
                        state.searchQuery = val;
                        state.currentPage = 1;
                        update();
                    }, 150);
                });

                if (clearBtn) {
                    clearBtn.addEventListener('click', function () {
                        searchInput.value = '';
                        clearBtn.style.display = 'none';
                        state.searchQuery = '';
                        state.currentPage = 1;
                        update();
                        searchInput.focus();
                    });
                }
            }

            // Per page listener
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function () {
                    state.perPage = perPageSelect.value;
                    state.currentPage = 1;
                    update();
                });
            }

            // Initial render
            update();
        }

        // Initialize all containers on DOMContentLoaded
        function initAllCardTables() {
            var containers = document.querySelectorAll('.card-paginated-container');
            containers.forEach(function (container) {
                initCardTable(container);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAllCardTables);
        } else {
            initAllCardTables();
        }
    })();
</script>
