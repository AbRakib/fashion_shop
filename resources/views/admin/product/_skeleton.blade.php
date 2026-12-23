<div class="table-responsive" role="status" aria-label="Loading products">
    <table class="product-table" aria-hidden="true">
        <thead><tr><th>ID</th><th>Product</th><th>Cost / Sell Price</th><th>Stock</th><th>Publish</th><th>Action</th></tr></thead>
        <tbody>
            @for ($i = 0; $i < 8; $i++)
                <tr>
                    <td><span class="product-skeleton" style="width:35px"></span></td>
                    <td><div class="product-person"><span class="product-skeleton product-skeleton-avatar"></span><div><span class="product-skeleton product-skeleton-line" style="width:110px"></span><span class="product-skeleton product-skeleton-line" style="width:150px"></span></div></div></td>
                    <td><span class="product-skeleton product-skeleton-line" style="width:95px"></span><span class="product-skeleton product-skeleton-line" style="width:110px"></span></td>
                    <td><span class="product-skeleton product-skeleton-line" style="width:75px"></span><span class="product-skeleton product-skeleton-line" style="width:85px"></span></td>
                    <td><span class="product-skeleton" style="width:38px;height:20px;border-radius:20px"></span></td>
                    <td><span class="product-skeleton" style="width:70px;height:32px"></span></td>
                </tr>
            @endfor
        </tbody>
    </table>
</div>
<div class="product-footer" aria-hidden="true"><span class="product-skeleton" style="width:200px"></span><span class="product-skeleton" style="width:110px;height:32px"></span></div>
