<span class="visually-hidden" role="status">Loading customers...</span>
<div class="table-responsive" aria-hidden="true">
    <table class="customer-table">
        <thead><tr><th>ID</th><th>Customer</th><th>Phone Number</th><th>Email</th><th>Address</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            @for ($i = 0; $i < 5; $i++)
                <tr>
                    <td><span class="customer-skeleton" style="width:35px"></span></td>
                    <td><div class="customer-person"><span class="customer-skeleton customer-skeleton-avatar"></span><div><span class="customer-skeleton customer-skeleton-line" style="width:110px"></span><span class="customer-skeleton customer-skeleton-line" style="width:130px"></span></div></div></td>
                    <td><span class="customer-skeleton" style="width:110px"></span></td>
                    <td><span class="customer-skeleton" style="width:145px"></span></td>
                    <td><span class="customer-skeleton" style="width:110px"></span></td>
                    <td><span class="customer-skeleton" style="width:65px;height:24px;border-radius:20px"></span></td>
                    <td><span class="customer-skeleton" style="width:70px;height:32px"></span></td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="customer-footer" aria-hidden="true"><span class="customer-skeleton" style="width:200px"></span><span class="customer-skeleton" style="width:110px;height:32px"></span></div>
