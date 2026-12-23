<span class="visually-hidden" role="status">Loading purchases...</span>
<div class="purchase-list-table-wrap" aria-hidden="true">
    <table class="table purchase-list-table">
        <thead><tr><th>Sl</th><th>Purchase No</th><th>Supplier</th><th>Total Amount</th><th>Due Amount</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @for ($i = 0; $i < 5; $i++)
                <tr>
                    <td><span class="purchase-skeleton" style="width:24px"></span></td>
                    <td><span class="purchase-skeleton" style="width:100px"></span><span class="purchase-skeleton purchase-skeleton-line" style="width:75px"></span></td>
                    <td><div class="d-flex align-items-center"><span class="purchase-skeleton purchase-skeleton-avatar me-2"></span><div><span class="purchase-skeleton" style="width:100px"></span><span class="purchase-skeleton purchase-skeleton-line" style="width:85px"></span></div></div></td>
                    <td><span class="purchase-skeleton" style="width:80px"></span></td>
                    <td><span class="purchase-skeleton" style="width:80px"></span></td>
                    <td><span class="purchase-skeleton" style="width:70px;height:24px;border-radius:20px"></span></td>
                    <td><span class="purchase-skeleton ms-auto" style="width:34px;height:34px"></span></td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="purchase-list-footer" aria-hidden="true"><span class="purchase-skeleton" style="width:200px"></span><span class="purchase-skeleton" style="width:110px;height:32px"></span></div>
