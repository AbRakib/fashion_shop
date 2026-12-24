@extends('admin.layout')

@section('css')
    <style>
        .order-payment-modal .cash-in-field { position:relative; margin-bottom:20px; }
        .order-payment-modal .cash-in-field:last-child { margin-bottom:0; }
        .order-payment-modal .cash-in-field label { position:absolute; z-index:1; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; line-height:16px; }
        .order-payment-modal .cash-in-field label i { margin-right:5px; color:#8998aa; }
        .order-payment-modal .cash-in-field .form-control { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
        .order-payment-modal .cash-in-field .form-control:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
        .order-payment-modal .cash-in-field textarea.form-control { min-height:88px; resize:vertical; }
        .order-payment-modal .cash-in-field select { appearance:none; cursor:pointer; padding-right:42px; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%238441df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; }
        .order-payment-modal .payment-close { display:inline-flex; align-items:center; justify-content:center; min-height:42px; padding:12px 18px; border:1px solid #d9d4e1; border-radius:10px; background:#fff; color:#555260; font-size:13px; font-weight:600; }
        .order-payment-modal .payment-close:hover, .order-payment-modal .payment-close:focus { border-color:#b990f5; background:#f8f4ff; color:#8441df; }
        .order-payment-modal .payment-due { margin:0 0 24px; color:#555260; font-size:14px; }
        .order-payment-modal .payment-due strong { color:#8441df; }
        .admin-order-table-wrap {
            border: 1px solid #e7e2d9;
            border-radius: 2px;
            overflow-x: auto;
            overflow-y: visible;
            background: transparent;
            min-height: 320px;
        }

        .admin-order-table {
            margin-bottom: 0;
            background: transparent;
        }

        .admin-order-table thead th {
            padding: 0.85rem 1rem;
            font-size: 12px;
            font-weight: 700;
            color: #7a7062;
            background: #f3ede4;
            border-bottom: 1px solid #e2dbcf;
            vertical-align: middle;
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .admin-order-table tbody td {
            vertical-align: middle;
            border-color: #e6ddd0;
            background: #fcfaf6;
        }

        .admin-order-table tbody tr:hover {
            background: #f8f1e7;
        }

        .admin-col-id {
            width: 58px;
        }

        .admin-col-order {
            min-width: 150px;
        }

        .admin-col-customer {
            min-width: 165px;
        }

        .admin-col-amount {
            width: 125px;
        }

        .admin-col-items {
            width: 90px;
        }

        .admin-col-status {
            width: 120px;
        }

        .admin-col-action {
            width: 90px;
        }

        .admin-order-main,
        .admin-order-customer {
            display: flex;
            flex-direction: column;
        }

        .admin-order-main-inline,
        .admin-order-customer-inline {
            min-height: 32px;
            justify-content: center;
        }

        .admin-order-customer-person {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-customer-avatar {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 50%;
            object-fit: cover;
        }

        .admin-customer-initial {
            display: grid;
            place-items: center;
            background: #eee2ff;
            color: #8739e8;
            font-weight: 700;
        }

        .admin-row-id {
            font-size: 13px;
            color: #30291f;
            font-weight: 500;
        }

        .admin-order-number,
        .admin-customer-name,
        .admin-amount {
            font-size: 1rem;
            font-weight: 600;
            color: #1f1c16;
        }

        .admin-customer-phone {
            margin-top: 0.12rem;
            font-size: 12px;
            color: #7a7062;
            line-height: 1.35;
        }

        .admin-order-number-btn {
            width: fit-content;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: left;
            color: #5d554a;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        .admin-order-number-btn:hover {
            color: #111827;
        }

        .admin-order-meta {
            font-size: 13px;
            color: #667085;
        }

        .admin-order-chip {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            margin-top: 0.2rem;
            padding: 0.18rem 0.48rem;
            border-radius: 999px;
            background: #ece7df;
            color: #6d9f15;
            font-size: 11px;
            font-weight: 600;
        }

        .order-item-name {
            font-weight: 600;
            color: #24324b;
        }

        .order-item-variation {
            display: block;
            margin-top: 0.15rem;
            font-size: 12px;
            color: #667085;
        }

        .admin-items-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #f2eee8;
            color: #312a20;
            font-size: 14px;
            font-weight: 700;
        }

        .admin-items-pill-btn {
            border: 0;
            cursor: pointer;
            transition: transform 0.18s ease, background-color 0.18s ease;
        }

        .admin-items-pill-btn:hover {
            background: #e8e2d9;
            transform: translateY(-1px);
        }

        .admin-empty-value {
            color: #8b8378;
            font-size: 16px;
            font-weight: 500;
        }

        .admin-amount-due {
            color: #dc3545;
        }

        .admin-due-wrap {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 0.28rem;
        }

        .admin-receive-payment-btn {
            padding: 0;
            border: 0;
            background: transparent;
            color: #2f7ce0;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.2;
            cursor: pointer;
            text-decoration: underline;
            text-underline-offset: 0.18rem;
        }

        .admin-receive-payment-btn:hover {
            color: #1d5fb6;
        }

        .admin-paid-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.32rem 0.72rem;
            border-radius: 999px;
            background: #edf6d8;
            color: #6d9f15;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.1;
        }

        .dispatch-confirm-backdrop {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }
        .dispatch-confirm-popup {
            width: 360px;
            border-radius: 10px;
            padding: 24px 20px 22px;
        }
        .dispatch-confirm-popup .swal2-title {
            padding: 0;
            color: #202b3d;
            font-size: 23px;
            font-weight: 600;
        }
        .dispatch-confirm-popup .swal2-html-container {
            margin: 30px 0 0;
            color: #566278;
            font-size: 14px;
            line-height: 1.35;
        }
        .dispatch-confirm-popup .swal2-html-container p {
            margin: 0;
        }
        .dispatch-confirm-popup .dispatch-products {
            max-height: 180px;
            overflow-y: auto;
            margin: 16px 0 0;
            padding: 12px 12px 12px 18px;
            border: 1px dashed #d8d8d8;
            border-radius: 10px;
            text-align: left;
            font-size: 11px;
            line-height: 1.35;
        }
        .dispatch-confirm-popup .swal2-actions {
            gap: 10px;
            margin: 25px auto 0;
        }
        .dispatch-confirm-popup .swal2-confirm,
        .dispatch-confirm-popup .swal2-cancel {
            min-width: 92px;
            margin: 0;
            border-radius: 8px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .admin-status-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 84px;
            border-radius: 999px;
            font-weight: 500;
            font-size: 12px !important;
            line-height: 1.1;
            padding: 0.45rem 0.8rem;
            border: 0;
        }

        .status-delivered {
            background: #edf6d8;
            color: #6d9f15;
        }

        .status-completed {
            background: #e9f5e2;
            color: #4f8a10;
        }

        .status-pending {
            background: #fbedd9;
            color: #c47b12;
        }

        .status-confirmed {
            background: #e3f0ff;
            color: #2f7ce0;
        }

        .status-shipped {
            background: #e2eefc;
            color: #2f80ed;
        }

        .status-cancelled,
        .status-refunded {
            background: #fde7e7;
            color: #d14b4b;
        }

        .admin-status-btn.status-delivered:hover { background: #6d9f15; color: #edf6d8; }
        .admin-status-btn.status-completed:hover { background: #4f8a10; color: #e9f5e2; }
        .admin-status-btn.status-pending:hover { background: #c47b12; color: #fbedd9; }
        .admin-status-btn.status-confirmed:hover { background: #2f7ce0; color: #e3f0ff; }
        .admin-status-btn.status-shipped:hover { background: #2f80ed; color: #e2eefc; }
        .admin-status-btn.status-cancelled:hover,
        .admin-status-btn.status-refunded:hover { background: #d14b4b; color: #fde7e7; }

        .admin-order-action-btn {
            width: 34px;
            height: 34px;
            border: 1px solid #e6ddd0;
            border-radius: 50%;
            background: #f7f2eb;
            color: #5c5448;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .admin-order-action-btn:hover {
            background: #efe7db;
            border-color: #d6cbbb;
        }

        .admin-order-action-btn::after {
            display: none;
        }

        .admin-order-table .dropdown {
            position: relative;
        }

        .admin-order-action-menu {
            min-width: 190px;
            padding: 6px !important;
            border: 1px solid #eee8f6;
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(40, 25, 70, 0.14);
        }
        .admin-order-action-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 7px;
            color: #392b58 !important;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.25;
        }
        .admin-order-action-menu .dropdown-item i {
            width: 16px;
            color: #8862b8;
            text-align: center;
        }
        .admin-order-action-menu .dropdown-item:hover,
        .admin-order-action-menu .dropdown-item:focus {
            color: #6e2ac2 !important;
            background: #f5effd;
        }
        .admin-order-action-menu .dropdown-item.text-danger,
        .admin-order-action-menu .dropdown-item.text-danger i {
            color: #dc4c59 !important;
        }
        .admin-order-action-menu .dropdown-item.text-danger:hover,
        .admin-order-action-menu .dropdown-item.text-danger:focus {
            background: #fff0f1;
        }
        .admin-order-action-menu.show {
            position: fixed !important;
            inset: auto !important;
            left: var(--action-menu-left) !important;
            top: var(--action-menu-top) !important;
            transform: none !important;
            z-index: 1050;
        }

        @media (max-width: 991.98px) {
            .admin-order-table thead th,
            .admin-order-table tbody td {
                padding: 0.85rem 0.9rem;
            }
        }
        .order-list-card{background:#fff;border-radius:15px;box-shadow:0 8px 24px rgba(48,24,89,.07);overflow:hidden;color:#21134d}
        .order-list-body{padding:16px 24px 20px}.order-list-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:24px}.order-list-search{display:flex;align-items:center;gap:12px;flex:0 1 320px;min-width:0;height:44px;padding:0 15px;border:1px solid #e5def1;border-radius:9px;color:#392664}.order-list-search input{border:0;outline:0;background:transparent;color:#34245d;width:100%}.order-list-search input::placeholder{color:#81769a}.order-list-add{margin-left:auto;display:inline-flex;align-items:center;gap:8px;height:44px;padding:0 20px;border-radius:9px;background:#8739e8;color:#fff;font-weight:600;white-space:nowrap}.order-list-add:hover{background:#752acb;color:#fff}
        .admin-order-table-wrap{border:0;border-radius:0;min-height:0}.admin-order-table{width:100%;min-width:900px;border-collapse:collapse;border-spacing:0;color:#261b45}.admin-order-table thead th{background:#f3edfa;color:#24124e;font-size:13px;text-transform:none;letter-spacing:0;border:0;padding:12px 14px}.admin-order-table thead th:first-child{border-radius:8px 0 0 8px}.admin-order-table thead th:last-child{border-radius:0 8px 8px 0}.admin-order-table tbody td{background:#fff;border:0;border-bottom:1px solid #f0ecf5;padding:10px 14px;font-size:13px}.admin-order-number,.admin-customer-name,.admin-amount,.admin-row-id{font-size:13px;color:#211447}.admin-customer-phone{color:#82769d}.admin-order-number-btn{color:#7830d4;font-weight:600}.admin-order-chip,.admin-items-pill{background:#f1e6ff;color:#7830d4}.admin-order-action-btn{border:1px solid #e6def2;border-radius:7px;background:#fff;color:#38265f}.admin-order-action-btn:hover,.admin-items-pill-btn:hover{background:#f5effc;border-color:#e6def2}.order-list-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding-top:16px;color:#564a70}.order-list-footer strong{color:#8739e8}.order-list-pages{display:flex;gap:6px;align-items:center}.order-list-pages button,.order-list-pages span{min-width:32px;height:32px;border:1px solid #e5def1;background:#fff;border-radius:7px;color:#302052}.order-list-pages button.active{background:#8739e8;border-color:#8739e8;color:#fff}.order-list-pages button:disabled{opacity:.45}.order-list-pages span{display:grid;place-items:center;border:0}.order-list-empty{text-align:center;padding:32px!important;color:#81769a}
        .admin-order-table { table-layout: fixed; }
        .admin-col-id { width: 5%; }
        .admin-col-order { width: 17%; }
        .admin-col-customer { width: 21%; }
        .admin-col-amount { width: 14%; }
        .admin-col-items { width: 9%; }
        .admin-col-status { width: 12%; }
        .admin-col-action { width: 8%; }
        .admin-order-customer, .admin-order-main { overflow-wrap: anywhere; }
        .admin-order-date { color: #82769d; font-size: 12px; }
        @media(max-width:767px){.order-list-toolbar{flex-wrap:wrap}.order-list-search{flex-basis:100%}.order-list-body{padding:15px}.order-list-footer{flex-wrap:wrap}}
        .order-skeleton-block { display:block; height:14px; width:80%; border-radius:5px; background:#eee8f5; animation:order-skeleton-pulse 1.4s ease-in-out infinite; }
        .order-skeleton-short { width:55%; height:11px; margin-top:8px; }
        .order-skeleton-avatar { width:40px; height:40px; flex-shrink:0; border-radius:50%; }
        .order-skeleton-copy { flex:1; }
        .order-skeleton-pill { height:28px; width:75%; margin:auto; border-radius:999px; }
        .order-skeleton-action { width:32px; height:32px; margin-left:auto; }
        .order-skeleton-footer { width:210px; }
        @keyframes order-skeleton-pulse { 50% { opacity:.45; } }
        @media (prefers-reduced-motion:reduce) { .order-skeleton-block { animation:none; } }
    </style>
@endsection

@section('content')
    <div class="order-list-card">
        <div class="order-list-body">
            <div class="order-list-toolbar">
                <div class="order-list-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="keyword_filtered" placeholder="Search order, customer or phone..." aria-label="Search orders"></div>
                <a href="{{ route('backend.order.create') }}" class="order-list-add"><i class="fa-solid fa-plus"></i> Add Order</a>
            </div>
            <div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('admin.order.skeleton')</div>
            <template id="order-list-skeleton">@include('admin.order.skeleton')</template>
        </div>
    </div>
@endsection

@section('modals')
    <div class="modal fade order-payment-modal" id="orderPaymentModal" tabindex="-1" aria-labelledby="orderPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content cash-in-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderPaymentModalLabel">Receive Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="order_payment_modal_body"></div>
            </div>
        </div>
    </div>

    <div class="modal fade order-payment-modal" id="orderDuePaymentModal" tabindex="-1" aria-labelledby="orderDuePaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content cash-in-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDuePaymentModalLabel">Receive Due Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="order_due_payment_modal_body"></div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                        <small class="text-muted" id="order-details-date"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="border rounded p-2 bg-light h-100">
                                <small class="text-muted d-block mb-1">Order No</small>
                                <strong id="order-details-order-no">-</strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-2 bg-light h-100">
                                <small class="text-muted d-block mb-1">Customer</small>
                                <strong id="order-details-customer">-</strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-2 bg-light h-100">
                                <small class="text-muted d-block mb-1">Phone</small>
                                <strong id="order-details-phone">-</strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-2 bg-light h-100">
                                <small class="text-muted d-block mb-1">Status</small>
                                <strong id="order-details-status">-</strong>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="border rounded p-2 bg-light h-100">
                                <small class="text-muted d-block mb-1">Address</small>
                                <strong id="order-details-address">-</strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-centered align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody id="order-details-items"></tbody>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <strong id="order-details-subtotal">0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Discount</span>
                                    <strong id="order-details-discount">0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Shipping</span>
                                    <strong id="order-details-shipping">0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Due Amount</span>
                                    <strong id="order-details-due">0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between pt-2 border-top">
                                    <span class="fw-semibold">Grand Total</span>
                                    <strong id="order-details-total">0.00</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3" id="order-details-tracking-wrap" style="display:none;">
                        <div class="alert alert-info mb-0">
                            <strong>Courier:</strong>
                            <span id="order-details-consignment">-</span>
                            <span class="mx-2">|</span>
                            <strong>Tracking:</strong>
                            <span id="order-details-tracking">-</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderProductsModal" tabindex="-1" aria-labelledby="orderProductsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title" id="orderProductsModalLabel">Product List</h5>
                        <small class="text-muted" id="order-products-order-no"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-centered align-middle">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody id="order-products-items"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="sendCurrierModal" tabindex="-1" aria-labelledby="sendCurrierModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title" id="sendCurrierModalLabel">Send Courier</h5>
                        <small class="text-muted" id="send-currier-order-no"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <input type="hidden" id="send-currier-order-id">
                    <div class="mb-3">
                        <label for="send-currier-cod-amount" class="form-label">COD Amount</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="send-currier-cod-amount" placeholder="Enter COD amount">
                    </div>
                    <div class="alert alert-info mb-0">
                        The courier request will be sent to Steadfast using the active courier configuration.
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="send-currier-submit-btn" onclick="submitSendCurrier()">
                        Send Courier
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        let openOrderActionButton = null;

        function positionOrderActionMenu() {
            const button = openOrderActionButton;
            if (!button || !button.orderActionMenu) return;

            const menu = button.orderActionMenu;
            const rect = button.getBoundingClientRect();
            const margin = 8;
            const left = Math.max(margin, Math.min(rect.right - menu.offsetWidth, window.innerWidth - menu.offsetWidth - margin));
            const below = rect.bottom + 4;
            const top = below + menu.offsetHeight <= window.innerHeight - margin
                ? below
                : Math.max(margin, rect.top - menu.offsetHeight - 4);
            menu.style.setProperty('--action-menu-left', left + 'px');
            menu.style.setProperty('--action-menu-top', top + 'px');
        }

        // Keep the menu outside the horizontally scrollable table while it is open.
        document.addEventListener('show.bs.dropdown', function(event) {
            const button = event.target;
            if (!button.matches('.admin-order-action-btn')) return;

            const menu = button.parentElement.querySelector('.admin-order-action-menu');
            if (!menu) return;
            button.orderActionMenu = menu;
            document.body.appendChild(menu);
        });

        document.addEventListener('shown.bs.dropdown', function(event) {
            if (!event.target.matches('.admin-order-action-btn')) return;
            openOrderActionButton = event.target;
            positionOrderActionMenu();
        });

        document.addEventListener('hidden.bs.dropdown', function(event) {
            const button = event.target;
            if (!button.matches('.admin-order-action-btn') || !button.orderActionMenu) return;

            button.parentElement.appendChild(button.orderActionMenu);
            delete button.orderActionMenu;
            if (openOrderActionButton === button) openOrderActionButton = null;
        });

        window.addEventListener('resize', positionOrderActionMenu);
        document.addEventListener('scroll', positionOrderActionMenu, true);

        var filterData = {
            keyword_filtered: ''
        };
        $(document).ready(function() {
            getData();

            filterData.keyword_filtered = $("#keyword_filtered").val()
            let searchTimer;
            $("#keyword_filtered").on('input', function() {
                filterData.keyword_filtered = $(this).val();
                clearTimeout(searchTimer);
                searchTimer = setTimeout(getData, 300);
            });

        });

        let orderListRequest;
        let orderListRequestId = 0;

        function loadOrders(url) {
            if (!url) return;
            const requestId = ++orderListRequestId;
            if (orderListRequest) orderListRequest.abort();
            const results = $('#ajax-data-load');
            results.attr('aria-busy', 'true').html($('#order-list-skeleton').html());

            function showLoadError() {
                results.html('<div class="order-list-empty" role="alert">Unable to load orders. <button type="button" class="btn btn-outline-primary btn-sm order-list-retry">Try again</button></div>');
                results.find('.order-list-retry').on('click', function() { loadOrders(url); });
            }

            orderListRequest = $.ajax({
                type: 'POST',
                url: url,
                data: { ...filterData, _token: $('meta[name=csrf-token]').attr('content') },
                success: function(response) {
                    if (requestId !== orderListRequestId) return;
                    if (response.status == 200 && typeof response.view === 'string') {
                        results.html(response.view);
                    } else {
                        showLoadError();
                    }
                },
                error: function(xhr, status) {
                    if (requestId === orderListRequestId && status !== 'abort') showLoadError();
                },
                complete: function() {
                    if (requestId !== orderListRequestId) return;
                    results.attr('aria-busy', 'false');
                    orderListRequest = null;
                }
            });
        }

        function getData() {
            loadOrders("{{ route('backend.order.filtered') }}");
        }

        function getPaginatedData(button) {
            loadOrders($(button).attr('data-href'));
        }

        function editItem(id) {
            let url = "{{ route('backend.order.edit', ':id') }}";
            url = url.replace(':id', id);

            window.location.href = url;
        }

        function confirmDispatch(button, id) {
            const order = JSON.parse(button.dataset.order);
            const content = document.createElement('div');
            const introduction = document.createElement('p');
            introduction.textContent = `Are you sure you want to dispatch order #${order.order_no}?`;
            content.appendChild(introduction);

            const list = document.createElement('ul');
            list.className = 'dispatch-products';
            (order.items || []).forEach(function(item) {
                const row = document.createElement('li');
                row.textContent = `${item.name}${item.variation ? ' (' + item.variation + ')' : ''} — Qty: ${item.qty}`;
                list.appendChild(row);
            });
            content.appendChild(list);

            Swal.fire({
                title: 'Warning',
                html: content,
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                confirmButtonColor: '#20a653',
                cancelButtonColor: '#df3043',
                customClass: { container: 'dispatch-confirm-backdrop', popup: 'dispatch-confirm-popup' }
            }).then(function(result) {
                if (result.isConfirmed) {
                    statusChange(id, {{ \App\Models\Order\Order::ORDER_SENT_TO_COURIER }});
                }
            });
        }

        function statusChange(id, status) {
            let url = "{{ route('backend.order.status') }}";
            ajaxGet(url, {
                id: id,
                status: status
            }, function(response) {
                if (response.status == 200) {
                    showSuccessAlert('Success', response.message);
                    getData();
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function receivePayment(id) {
            let url = "{{ route('backend.order.payment.get-payment-data', ':id') }}";
            url = url.replace(':id', id);

            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#order_payment_modal_body").html(response.view);
                    $("#orderPaymentModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function receiveDuePayment(id) {
            let url = "{{ route('backend.order.payment.get-due-payment-data', ':id') }}";
            url = url.replace(':id', id);

            ajaxGet(url, {}, function(response) {
                if (response.status == 200) {
                    $("#order_due_payment_modal_body").html(response.view);
                    $("#orderDuePaymentModal").modal('show');
                } else {
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function generateInvoice(id) {
            let url = "{{ route('backend.order.invoice', ':id') }}";
            url = url.replace(':id', id);
            window.location.href = url;
        }

        $(document).on("submit", "#orderPaymentStoreForm", function(e) {
            e.preventDefault();
            var self = this;
            var formData = new FormData($(self)[0]);
            var url = $(self).attr('action');

            formPost(url, formData, function(res) {
                if (res.status == 200) {
                    $("#orderPaymentModal").modal('hide');
                    $("#orderDuePaymentModal").modal('hide');
                    $(self)[0].reset();
                    showSuccessAlert('Success', res.message);
                    getData();
                } else {
                    showErrorAlert('Error', res.message);
                }
            }, 'show_input_error');
        });

        function openSendCurrierModal(id, orderNo, codAmount) {
            document.getElementById('send-currier-order-id').value = id;
            document.getElementById('send-currier-order-no').textContent = 'Order #' + (orderNo || id);
            document.getElementById('send-currier-cod-amount').value = parseFloat(codAmount || 0).toFixed(2);

            const modal = new bootstrap.Modal(document.getElementById('sendCurrierModal'));
            modal.show();
        }

        function submitSendCurrier() {
            const orderId = document.getElementById('send-currier-order-id').value;
            const codAmount = document.getElementById('send-currier-cod-amount').value;
            const submitButton = document.getElementById('send-currier-submit-btn');

            if (!orderId) {
                showErrorAlert('Error', 'Order not found');
                return;
            }

            if (!codAmount || parseFloat(codAmount) <= 0) {
                showErrorAlert('Error', 'Please enter a valid COD amount');
                return;
            }

            submitButton.disabled = true;

            const formData = new FormData();
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('id', orderId);
            formData.append('cod_amount', codAmount);

            formPost("{{ route('backend.order.send_currier') }}", formData, function(response) {
                if (response.status == 200) {
                    showSuccessAlert('Success', response.message);
                    submitButton.disabled = false;
                    bootstrap.Modal.getInstance(document.getElementById('sendCurrierModal')).hide();
                    getData();
                } else {
                    submitButton.disabled = false;
                    showErrorAlert('Error', response.message);
                }
            }, 'default');
        }

        function deleteItem(id) {
            let url = "{{ route('backend.order.delete', ':id') }}";
            url = url.replace(':id', id);

            deleteAjax(
                url,
                function(response) {
                    if (response.status == 200) {
                        showSuccessAlert('Success', response.message);
                        getData();
                    } else {
                        showErrorAlert('Error', response.message);
                    }
                },
                'default',
                {}
            );
        }

        function formatOrderMoney(amount) {
            return parseFloat(amount || 0).toFixed(2);
        }

        function renderOrderItemsHtml(items) {
            if (Array.isArray(items) && items.length) {
                return items.map((item) => `
                    <tr>
                        <td>
                            <span class="order-item-name">${item.name || 'Product'}</span>
                            ${item.variation ? `<small class="order-item-variation">${item.variation}</small>` : ''}
                        </td>
                        <td class="text-center">${item.qty || 0}</td>
                        <td class="text-end">${formatOrderMoney(item.price)}</td>
                        <td class="text-end">${formatOrderMoney(item.total)}</td>
                    </tr>
                `).join('');
            }

            return `
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">No items found for this order.</td>
                </tr>
            `;
        }

        function showOrderDetails(button) {
            if (window.markOrderNotificationRead) window.markOrderNotificationRead(button.dataset.orderId);
            const payload = JSON.parse(button.getAttribute('data-order') || '{}');
            const itemsContainer = document.getElementById('order-details-items');
            const trackingWrap = document.getElementById('order-details-tracking-wrap');

            document.getElementById('order-details-order-no').textContent = payload.order_no || '-';
            document.getElementById('order-details-date').textContent = payload.date || '';
            document.getElementById('order-details-customer').textContent = payload.customer_name || '-';
            document.getElementById('order-details-phone').textContent = payload.customer_phone || '-';
            document.getElementById('order-details-address').textContent = payload.customer_address || '-';
            document.getElementById('order-details-status').textContent = payload.status || '-';
            document.getElementById('order-details-subtotal').textContent = formatOrderMoney(payload.subtotal);
            document.getElementById('order-details-discount').textContent = formatOrderMoney(payload.discount);
            document.getElementById('order-details-shipping').textContent = formatOrderMoney(payload.shipping_cost);
            document.getElementById('order-details-due').textContent = formatOrderMoney(payload.due_amount);
            document.getElementById('order-details-total').textContent = formatOrderMoney(payload.total);

            itemsContainer.innerHTML = renderOrderItemsHtml(payload.items);

            if (payload.consignment_id || payload.tracking_code) {
                trackingWrap.style.display = 'block';
                document.getElementById('order-details-consignment').textContent = payload.consignment_id || '-';
                document.getElementById('order-details-tracking').textContent = payload.tracking_code || '-';
            } else {
                trackingWrap.style.display = 'none';
            }

            const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
            modal.show();
        }

        function showOrderProducts(button) {
            const payload = JSON.parse(button.getAttribute('data-order') || '{}');

            document.getElementById('order-products-order-no').textContent = payload.order_no ? `Order #${payload.order_no}` : '';
            document.getElementById('order-products-items').innerHTML = renderOrderItemsHtml(payload.items);

            const modal = new bootstrap.Modal(document.getElementById('orderProductsModal'));
            modal.show();
        }
    </script>
@endsection
