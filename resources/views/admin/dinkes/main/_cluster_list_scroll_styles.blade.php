<style>
    tr.cluster-row-highlight {
        animation: cluster-row-highlight-pulse 1s ease-in-out 5;
        box-shadow: inset 0 0 0 3px #fb6340 !important;
        outline: 2px solid #fb6340;
        outline-offset: -2px;
        z-index: 1;
        position: relative;
    }

    @keyframes cluster-row-highlight-pulse {
        0%,
        100% {
            background-color: #fff4ec !important;
            box-shadow: inset 0 0 0 3px rgba(251, 99, 64, 0.85);
        }

        50% {
            background-color: #ffe0cc !important;
            box-shadow: inset 0 0 0 5px rgba(251, 99, 64, 1);
        }
    }

    .cluster-back-to-top {
        position: fixed;
        right: 24px;
        bottom: 24px;
        z-index: 1040;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #5e72e4;
        color: #fff;
        border: none;
        box-shadow: 0 4px 14px rgba(94, 114, 228, 0.45);
        opacity: 0;
        visibility: hidden;
        transform: translateY(16px);
        transition: opacity 0.25s ease, visibility 0.25s ease, transform 0.25s ease, background 0.2s ease;
        cursor: pointer;
    }

    .cluster-back-to-top.visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .cluster-back-to-top:hover,
    .cluster-back-to-top:focus {
        background: #324cdd;
        color: #fff;
        outline: none;
        box-shadow: 0 6px 18px rgba(50, 76, 221, 0.5);
    }

    .cluster-back-to-top i {
        font-size: 18px;
        line-height: 1;
    }

    @media (max-width: 767.98px) {
        .cluster-back-to-top {
            right: 16px;
            bottom: 16px;
            width: 42px;
            height: 42px;
        }
    }

    .table .modal, 
    .table .modal * {
        white-space: normal !important;
    }

    .table .modal .modal-title,
    .table .modal label,
    .table .modal p,
    .table .modal h5,
    .table .modal span,
    .table .modal b,
    .table .modal i {
        line-height: 1.5 !important;
    }
</style>
