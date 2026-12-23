<div role="status" aria-label="Loading orders">
    <span class="visually-hidden">Loading orders…</span>
<div class="admin-order-table-wrap" aria-hidden="true">
    <table class="admin-order-table">
        <thead>
            <tr>
                <th class="admin-col-id">ID</th>
                <th class="admin-col-order">Order</th>
                <th class="admin-col-customer">Customer</th>
                <th class="text-center admin-col-amount">Total Amount</th>
                <th class="text-center admin-col-amount">Due Amount</th>
                <th class="text-center admin-col-items">Items</th>
                <th class="text-center admin-col-status">Status</th>
                <th class="text-end admin-col-action">Action</th>
            </tr>
        </thead>
        <tbody>
            @for ($row = 0; $row < 6; $row++)
                <tr>
                    <td><span class="order-skeleton-block"></span></td>
                    <td><span class="order-skeleton-block"></span><span class="order-skeleton-block order-skeleton-short"></span></td>
                    <td><div class="admin-order-customer-person"><span class="order-skeleton-block order-skeleton-avatar"></span><div class="order-skeleton-copy"><span class="order-skeleton-block"></span><span class="order-skeleton-block order-skeleton-short"></span></div></div></td>
                    <td><span class="order-skeleton-block"></span></td>
                    <td><span class="order-skeleton-block"></span></td>
                    <td><span class="order-skeleton-block order-skeleton-pill"></span></td>
                    <td><span class="order-skeleton-block order-skeleton-pill"></span></td>
                    <td><span class="order-skeleton-block order-skeleton-action"></span></td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="order-list-footer" aria-hidden="true"><span class="order-skeleton-block order-skeleton-footer"></span></div>
</div>
