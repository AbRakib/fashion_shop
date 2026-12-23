<span class="visually-hidden" role="status">Loading suppliers...</span>
<div class="supplier-list-table-wrap" aria-hidden="true">
    <table class="table supplier-list-table">
        <thead><tr><th>Sl</th><th>Name</th><th>Contact</th><th>Total Purchase</th><th>Balance</th><th>Status</th><th class="text-end">Action</th></tr></thead>
        <tbody>
            @for ($i = 0; $i < 5; $i++)
                <tr>
                    <td><span class="supplier-skeleton" style="width:24px"></span></td>
                    <td><div class="d-flex align-items-center"><span class="supplier-skeleton supplier-skeleton-avatar me-2"></span><div><span class="supplier-skeleton" style="width:100px"></span><span class="supplier-skeleton supplier-skeleton-line" style="width:80px"></span></div></div></td>
                    <td><span class="supplier-skeleton" style="width:100px"></span><span class="supplier-skeleton supplier-skeleton-line" style="width:130px"></span></td>
                    <td><span class="supplier-skeleton" style="width:65px"></span></td>
                    <td><span class="supplier-skeleton" style="width:80px"></span></td>
                    <td><span class="supplier-skeleton" style="width:70px;height:24px;border-radius:20px"></span></td>
                    <td><div class="d-flex justify-content-end gap-2"><span class="supplier-skeleton supplier-skeleton-action"></span><span class="supplier-skeleton supplier-skeleton-action"></span></div></td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="supplier-list-footer" aria-hidden="true"><span class="supplier-skeleton" style="width:200px"></span><span class="supplier-skeleton" style="width:110px;height:32px"></span></div>
