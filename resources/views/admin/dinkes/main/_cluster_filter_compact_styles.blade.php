<style>
    .cluster-filter-bar {
        gap: 12px;
    }

    .cluster-filter-search .input-group-prepend .input-group-text {
        background: #fff;
        border: 1.5px solid #ced4da;
        border-right: 0;
        color: #8898aa;
        height: 45px;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
    }

    .cluster-filter-search .form-control {
        height: 45px;
        border: 1.5px solid #ced4da;
        border-left: 0;
        border-right: 0;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.07);
    }

    .cluster-filter-search .form-control:focus {
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.07);
    }

    .cluster-filter-search:not(.has-clear) .form-control {
        border-right: 1.5px solid #ced4da;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    .cluster-filter-search .cluster-search-clear {
        background: #fff;
        border: 1.5px solid #ced4da;
        border-left: 0;
        color: #8898aa;
        height: 45px;
        cursor: pointer;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
        padding: 0 14px;
    }

    .cluster-filter-search .cluster-search-clear:hover {
        color: #525f7f;
        background: #f6f9fc;
    }

    .cluster-filter-search .input-group:focus-within .input-group-text,
    .cluster-filter-search .input-group:focus-within .form-control,
    .cluster-filter-search .input-group:focus-within .cluster-search-clear {
        border-color: #5e72e4;
    }

    .cluster-filter-actions {
        gap: 12px;
        flex-shrink: 0;
    }

    .cluster-filter-status .form-control {
        height: 45px;
        width: 200px;
        border: 1.5px solid #ced4da;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.07);
        border-radius: 6px;
    }

    @media (max-width: 767.98px) {
        .cluster-filter-bar {
            width: 100%;
        }
        .cluster-filter-search,
        .cluster-filter-status,
        .cluster-filter-status .form-control,
        .cluster-filter-actions {
            width: 100% !important;
        }
    }

    .cluster-filter-export {
        height: 45px;
        white-space: nowrap;
        padding: 0 18px;
        border-radius: 6px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
    }

    .cluster-filter-reset-btn {
        height: 45px;
        padding: 0 14px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    #cluster-list-results {
        transition: opacity 0.15s ease;
        width: 100%;
    }

    #cluster-list-results.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }
</style>
