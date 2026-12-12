@extends('admin.layout')
@section('content')
    <div class="product-create-page">
        <div class="col-lg-12">
            <form id="productForm" action="{{ route('backend.product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card product-form-card">
                <div class="row">
                    <div class="col-md-8">
                        <div class="product-section">
                            <div class="section-heading heading-details"><span class="section-icon"><i class="fa-solid fa-bag-shopping"></i></span><div><span class="section-kicker">01 / DETAILS</span><h4>Product information</h4></div></div>
                            <div class="mb-3">
                                <label for="productName" class="form-label required-label">Product Name</label>
                                <input type="text" class="form-control" name="name" id="productName"
                                    placeholder="Enter product name" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="productCode" class="form-label required-label">Product Code (SKU)</label>
                                    <input type="text" class="form-control" name="sku" id="productCode"
                                        value="{{ $sku }}" placeholder="Enter product code" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="productUnit" class="form-label required-label">Product Unit</label>
                                    <select class="form-select product-search-select" name="unit_id" id="productUnit" required>
                                        <option value="">Select Unit</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}" @selected($unit->id == 13)>
                                                {{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="productType" class="form-label required-label">Product Type</label>
                                    <select class="form-select product-search-select" name="type" id="productType"
                                        onchange="toggleVariationSection()">
                                        <option value="single">Single</option>
                                        <option value="variable">Variable</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="productShortDescription" 
                                            class="form-label">
                                            Short Description
                                        </label>
                                        <textarea class="form-control" 
                                            name="short_description" 
                                            id="productShortDescription" 
                                            rows="3"
                                            placeholder="Enter product description" 
                                            required></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="productDescription" 
                                    class="form-label">
                                    Description
                                </label>
                                <textarea class="form-control summernote" 
                                    name="description" 
                                    id="productDescription" 
                                    placeholder="Enter product description" 
                                    required></textarea>
                            </div>
                        </div>

                        <div class="product-section" id="variationSection" style="display: none;">
                            <div class="section-heading heading-variations"><span class="section-icon"><i class="fa-solid fa-layer-group"></i></span><div><span class="section-kicker">05 / VARIATIONS</span><h4>Product variations</h4></div></div>
                            <div class="variation-step"><span class="variation-step-number">1</span><div><strong>Add options</strong><p>Choose an option, such as size or color, and select its values. Add each option separately.</p></div></div>
                            <div class="variation-option-box">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-5">
                                        <label for="attributeSelect" class="form-label">Option</label>
                                        <select class="form-select product-search-select" id="attributeSelect">
                                            <option value="">Select Attribute</option>
                                            @foreach ($variationTemplates as $template)
                                                <option value="{{ $template->id }}" data-name="{{ $template->name }}">
                                                    {{ $template->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="attributeValue" class="form-label">Values</label>
                                        <select class="variation-template-value form-control" name="states[]"
                                            multiple="multiple" id="attributeValue">
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100"
                                            onclick="addAttribute()">Add option</button>
                                    </div>
                                </div>

                                <div id="attributeList" class="variation-options" aria-live="polite"></div>
                                <p id="variationOptionsEmpty" class="variation-empty">No options added yet.</p>
                            </div>

                            <div class="variation-step"><span class="variation-step-number">2</span><div><strong>Generate and review</strong><p>Create combinations from your options, then review their prices, costs and SKUs.</p></div></div>
                            <div class="variation-generate">
                                <button type="button" class="btn btn-success" onclick="generateVariations()"><i class="fa-solid fa-wand-magic-sparkles me-2"></i>Generate variations</button>
                                <span>Generating again replaces the current rows.</span>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered variation-table" id="variationTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Variation</th>
                                            <th width="150">Image</th>
                                            <th width="120">Price (৳)</th>
                                            <th width="120">Cost (৳)</th>
                                            <th width="100">SKU</th>
                                            <th width="50">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="variationEmptyRow"><td colspan="6" class="variation-table-empty">Generated variations will appear here.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="product-section">
                            <div class="section-heading heading-media"><span class="section-icon"><i class="fa-regular fa-image"></i></span><div><span class="section-kicker">02 / MEDIA</span><h4>Product images</h4></div></div>
                            <div class="product-gallery-body">
                                <div class="mb-4">

                                    <div id="previewContainer" class="preview-container">
                                        <button type="button" class="image-preview" id="imagePreview" aria-label="Add product images" onclick="document.getElementById('productImages').click()">
                                            <span aria-hidden="true">+</span>
                                            <span class="add-image-label">Add image</span>
                                        </button>
                                    </div>
                                    <input type="file" class="form-control" name="images[]" id="productImages"
                                        accept="image/*" multiple hidden>
                                    <input type="hidden" name="cropped_images" id="croppedImageData">
                                </div>

                            </div>
                        </div>

                        <div class="product-section">
                            <div class="section-heading heading-category"><span class="section-icon"><i class="fa-solid fa-tag"></i></span><div><span class="section-kicker">03 / ORGANIZATION</span><h4>Category</h4></div></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="productCategory" class="form-label required-label">Category</label>
                                    <select class="form-select product-search-select" name="category_id" id="productCategory" required>
                                        <option value="" selected disabled>Select a category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="productSubCategory" class="form-label required-label">Sub Category</label>
                                    <select class="form-select product-search-select" name="sub_category_id" id="productSubCategory" required>
                                        <option value="">Select sub category</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="product-section">
                            <div class="section-heading heading-pricing"><span class="section-icon"><i class="fa-solid fa-coins"></i></span><div><span class="section-kicker">04 / PRICING</span><h4>Pricing</h4></div></div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="costPrice" class="form-label required-label">
                                        Cost Price (৳)
                                    </label>
                                    <div class="input-group">
                                        <input type="number"
                                            name="cost_price"
                                            value="0"
                                            class="form-control"
                                            id="costPrice"
                                            placeholder="0.00"
                                            step="0.01"
                                            required>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="sellPrice" class="form-label required-label">Sell Price (৳)</label>
                                    <div class="input-group">
                                        <input type="number"
                                            value="0"
                                            name="sell_price"
                                            class="form-control"
                                            id="sellPrice"
                                            placeholder="0.00"
                                            step="0.01"
                                            required>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="productDiscount" class="form-label required-label">Product Discount
                                        (%)</label>
                                    <div class="input-group">
                                        <input type="number" name="discount" value="0" class="form-control"
                                            id="productDiscount" placeholder="0.00" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="product-form-actions">
                            <div class="action-copy"><i class="fa-solid fa-check"></i><div><strong>Ready to add this product?</strong><span>Review the details before saving.</span></div></div>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.product.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" id="addSubmit" class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-2"></i>Save Product</button>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.category.add')
    @include('admin.category.edit')
    @include('admin.common.cropper')
@endsection

@section('css_plugins')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
    <style>
        .product-create-page { color:#202b27; max-width:1440px; margin:0 auto; padding:12px 4px 40px; }
        .product-page-header { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; margin-bottom:28px; }
        .product-back-link { display:inline-flex; align-items:center; gap:8px; color:#718078; font-size:13px; font-weight:600; text-decoration:none; margin-bottom:16px; }
        .product-back-link:hover { color:#315d49; }
        .product-page-header h1 { font-size:30px; font-weight:700; letter-spacing:-.04em; margin:0 0 6px; color:#1d2923; }
        .product-page-header p { color:#829087; margin:0; font-size:14px; }
        .product-header-badge { color:#496b59; background:#eaf2ec; border:1px solid #dcebe0; border-radius:99px; padding:8px 13px; font-size:12px; font-weight:700; white-space:nowrap; }
        .product-header-badge i { font-size:10px; margin-right:5px; }
        .product-create-page .product-form-card { background:transparent; border:0; box-shadow:none; padding:0; }
        .product-section { background:#fff; border:1px solid #e8ede9; border-radius:14px; padding:24px; margin-bottom:20px; box-shadow:0 4px 20px rgba(30,55,40,.035); }
        .section-heading { display:flex; align-items:center; justify-content:space-between; padding:0 0 19px; margin:0 0 22px; border-bottom:1px solid #eef1ee; }
        .section-kicker { display:block; color:#8b9d90; font-size:10px; font-weight:700; letter-spacing:.12em; margin-bottom:8px; }
        .section-heading h4 { color:#202d25; font-size:17px; font-weight:700; letter-spacing:-.02em; margin:0 0 4px; }
        .section-heading p { color:#8a978e; font-size:13px; margin:0; }
        .product-create-page .form-label { color:#405047; font-size:12px; font-weight:700; margin-bottom:8px; }
        .product-create-page .form-control, .product-create-page .form-select, .product-create-page .input-group-text { border-color:#e1e8e2; border-radius:8px; color:#34443a; min-height:44px; font-size:13px; }
        .product-create-page .form-control::placeholder { color:#aab5ad; }
        .product-create-page .form-control:focus, .product-create-page .form-select:focus { border-color:#80a78c; box-shadow:0 0 0 3px rgba(84,135,100,.12); }
        .product-create-page .input-group-text { background:#f7f9f7; color:#84948a; }
        .product-create-page .input-group > :not(:first-child) { border-top-left-radius:0; border-bottom-left-radius:0; }
        .product-create-page .input-group > :not(:last-child) { border-top-right-radius:0; border-bottom-right-radius:0; }
        .product-create-page .btn { border-radius:8px; font-weight:600; font-size:13px; padding:11px 18px; }
        .product-create-page .btn-primary, .product-create-page .btn-success { background:#315e46; border-color:#315e46; }
        .product-create-page .btn-primary:hover, .product-create-page .btn-success:hover { background:#244b36; border-color:#244b36; }
        .product-create-page .btn-secondary { background:#fff; border-color:#dfe7e1; color:#53645a; }
        .product-form-actions { display:flex; align-items:center; justify-content:space-between; gap:16px; background:#fff; border:1px solid #e8ede9; border-radius:14px; padding:18px 24px; }
        .action-copy strong, .action-copy span { display:block; }
        .action-copy strong { color:#34443a; font-size:13px; }
        .action-copy span { color:#94a198; font-size:12px; margin-top:3px; }
        .preview-container { display:flex; flex-wrap:wrap; gap:12px; align-items:flex-start; }
        .image-preview, .preview-item { width:82px; height:82px; border-radius:8px; }
        .product-create-page .image-preview { min-height:82px; display:flex; flex-direction:column; align-items:center; justify-content:center; border:1.5px dashed #c7a6f5; background:#faf7ff; color:#803ddb; cursor:pointer; padding:0; }
        .image-preview:hover, .image-preview.drag-over { border-color:#803ddb; background:#f3ebff; }
        .image-preview:focus-visible { outline:2px solid #803ddb; outline-offset:3px; }
        .image-preview > span:first-child { font-size:30px; line-height:1; font-weight:300; }
        .add-image-label { font-size:10px; font-weight:600; margin-top:4px; }
        .upload-hint { color:#86849b; font-size:11px; margin:10px 0 0; }
        .preview-item { position:relative; border:1px solid #e3dfeb; padding:3px; }
        .preview-item img { width:100%; height:100%; object-fit:cover; border-radius:5px; }
        .preview-item .remove-btn { position:absolute; top:-8px; right:-8px; z-index:1; background:#fff; color:#d64c5b; border:1px solid #f1cbd0; border-radius:50%; width:24px; height:24px; padding:0; display:grid; place-items:center; cursor:pointer; box-shadow:0 2px 5px rgba(38,28,49,.12); }
        .preview-item .remove-btn:hover, .preview-item .remove-btn:focus-visible { background:#d64c5b; color:#fff; border-color:#d64c5b; }
        .preview-item .remove-btn svg { width:12px; height:12px; }
        .image-counter { display:none; }
        .status-text { font-size:12px; margin-top:5px; }
        .attribute-pill { display:inline-block; background:#eaf3ec; padding:8px 15px; border-radius:20px; margin:5px; }
        .attribute-pill i { margin-left:8px; cursor:pointer; color:#dc3545; }
        .product-create-page .note-editor.note-frame { border:1px solid #e1e8e2; border-radius:8px; overflow:hidden; }
        .product-create-page .note-toolbar { background:#f8faf8; border-bottom:1px solid #e8ede9; }
        /* Product creation layout */
        .product-create-page { color:#19162b; max-width:1440px; padding:12px 4px 30px; }
        .product-page-header { margin-bottom:20px; }
        .product-back-link { color:#777b91; margin-bottom:12px; }
        .product-back-link:hover { color:#7838d8; }
        .product-page-header h1 { color:#151424; font-size:28px; }
        .product-page-header p { color:#7b8097; }
        .product-header-badge { color:#7132ce; background:#eee3ff; border:0; padding:10px 17px; }
        .product-section { border-color:#e7e5ef; border-radius:12px; padding:12px 16px 16px; margin-bottom:16px; box-shadow:0 4px 18px rgba(37,26,70,.04); }
        .section-heading { justify-content:flex-start; gap:14px; padding:10px 12px; margin:0 0 16px; border:0; border-radius:9px; background:#f1eafa; }
        .section-icon { flex:0 0 44px; height:44px; display:grid; place-items:center; border-radius:12px; background:#e9dcff; color:#813bea; font-size:19px; }
        .section-kicker { color:#8242e2; font-size:10px; margin-bottom:2px; }
        .section-heading h4 { color:#171528; font-size:16px; margin:0 0 2px; }
        .section-heading p { color:#777b94; font-size:12px; }
        .heading-pricing { background:#fbedf4; }.heading-pricing .section-icon { color:#d42b8b; background:#f9dded; }
        .heading-variations { background:#edf3fd; }.heading-variations .section-icon { background:#e0eafd; }
        .product-create-page .form-label { color:#242135; margin-bottom:5px; }
        .product-create-page .form-control, .product-create-page .form-select, .product-create-page .input-group-text { min-height:44px; border-color:#dedee9; color:#302d46; border-radius:6px; }
        .product-create-page .form-control::placeholder { color:#a0a2b4; }
        .product-create-page .form-control:focus, .product-create-page .form-select:focus { border-color:#a26be9; box-shadow:0 0 0 3px rgba(130,65,220,.12); }
        .product-create-page .input-group-text { background:#f5f4f8; color:#74748a; }
        .product-create-page .btn { padding:8px 16px; }
        .product-create-page .btn-primary { background:#803ddb; border-color:#803ddb; }
        .product-create-page .btn-primary:hover { background:#6c2cc5; border-color:#6c2cc5; }
        .product-create-page .btn-success { color:#7834da; background:#f5efff; border-color:#d9c4f8; }
        .product-create-page .btn-success:hover { color:#fff; background:#7834da; border-color:#7834da; }
        .product-create-page .btn-secondary { color:#37334f; border-color:#dddce8; }
        .product-form-actions { border-color:#e7e5ef; border-radius:10px; padding:14px 16px; }
        .action-copy { display:flex; align-items:center; gap:12px; }.action-copy > i { width:36px; height:36px; display:grid; place-items:center; border-radius:50%; background:#e6f6ea; color:#249443; }
        .action-copy strong { color:#28243b; }.action-copy span { color:#9698aa; }
        .attribute-pill { color:#6330ac; background:#f0e6fd; font-size:12px; padding:5px 10px; margin:3px; }.attribute-pill i { color:#7834d4; }
        .product-create-page .note-editor.note-frame { border-color:#dedee9; border-radius:10px; transition:border-color .2s, box-shadow .2s; }
        .product-create-page .note-editor.note-frame:focus-within { border-color:#a879e8; box-shadow:0 0 0 3px rgba(128,61,219,.1); }
        .product-create-page .note-toolbar { display:flex; flex-wrap:wrap; gap:6px; padding:10px; background:#f8f7fb; border-color:#e7e5ef; }
        .product-create-page .note-toolbar > .note-btn-group { margin:0; }
        .product-create-page .note-toolbar .note-btn { min-height:34px; padding:5px 10px; color:#514b64; background:#fff; border-color:#e4e1ed; box-shadow:none; }
        .product-create-page .note-toolbar .note-btn:hover, .product-create-page .note-toolbar .note-btn:focus, .product-create-page .note-toolbar .note-btn.active { color:#7834da; background:#f2eafd; border-color:#d7c2f3; }
        .product-create-page .note-editing-area .note-editable { padding:16px; color:#28243b; line-height:1.6; }
        .product-create-page .note-placeholder { padding:16px; color:#a0a1b3; }
        .product-create-page .note-statusbar { background:#f8f7fb; border-color:#e7e5ef; }
        .product-create-page .select2-container { width:100% !important; }.product-create-page .select2-container--default .select2-selection--multiple { border:1px solid #dedee9; border-radius:6px; min-height:44px; }
        /* Match the floating labels and controls used in company settings. */
        .product-create-page :is(div:has(> .form-label + input), div:has(> .form-label + select), div:has(> .form-label + textarea:not(.summernote)), div:has(> .form-label + .input-group)) { position:relative; }
        .product-create-page :is(div:has(> .form-label + input), div:has(> .form-label + select), div:has(> .form-label + textarea:not(.summernote)), div:has(> .form-label + .input-group)) > .form-label { position:absolute; z-index:2; top:-8px; left:12px; padding:0 6px; margin:0; background:#fff; color:#263449; font-size:11px; font-weight:600; line-height:16px; }
        .product-create-page .variation-option-box .form-label { background:#faf9fc !important; }
        .product-create-page .form-control:not(.form-control-sm), .product-create-page .form-select { min-height:44px; padding:10px 12px; border:1px solid #c7d1dd; border-radius:8px; background-color:#fff; color:#263449; box-shadow:none; }
        .product-create-page .form-control:focus, .product-create-page .form-select:focus { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
        .product-create-page .form-control::placeholder { color:#8998aa; opacity:1; }
        .product-create-page textarea.form-control:not(.summernote) { min-height:88px; resize:vertical; }
        .product-create-page .select2-container--default .select2-selection--single, .product-create-page .select2-container--default .select2-selection--multiple { min-height:44px; border:1px solid #c7d1dd; border-radius:8px; background:#fff; }
        .product-create-page .select2-container--default.select2-container--focus .select2-selection--multiple, .product-create-page .select2-container--default.select2-container--open .select2-selection { border-color:#8441df; box-shadow:0 0 0 3px rgba(132,65,223,.12); }
        .variation-table { font-size:12px; }.variation-table th { background:#f5f4f8; }.variation-table td, .variation-table th { vertical-align:middle; border-color:#e9e7ef; }.variation-table .form-control { min-height:32px; }
        .variation-step { display:flex; gap:12px; align-items:flex-start; margin:20px 0 12px; }
        .variation-step-number { display:grid; place-items:center; flex:none; width:28px; height:28px; border-radius:50%; background:#eee5fc; color:#7834da; font-size:12px; font-weight:700; }
        .variation-step strong { display:block; color:#28243b; font-size:14px; }
        .variation-step p { margin:3px 0 0; color:#77758a; font-size:12px; line-height:1.5; }
        .variation-option-box { padding:16px; border:1px solid #e9e5f0; border-radius:9px; background:#faf9fc; }
        .variation-options:not(:empty) { margin-top:12px; }
        .attribute-remove { border:0; background:transparent; color:#7834d4; font-size:16px; line-height:1; margin-left:6px; padding:0 2px; cursor:pointer; }
        .variation-empty { margin:12px 0 0; color:#89869a; font-size:12px; }
        .variation-generate { display:flex; align-items:center; flex-wrap:wrap; gap:10px 14px; margin-bottom:14px; }
        .variation-generate span { color:#89869a; font-size:12px; }
        .variation-table .variation-table-empty { padding:24px; color:#89869a; text-align:center; }
        .variation-image-input { max-width:150px; font-size:11px; }
        .variation-image-picker { display:flex; align-items:center; gap:7px; }
        .variation-image-preview { width:38px; height:38px; object-fit:cover; border-radius:6px; border:1px solid #e4e1ed; }
        .variation-image-button { display:inline-block; padding:6px 8px; border:1px solid #e2d8ef; border-radius:6px; background:#f8f4ff; color:#7834da; font-size:11px; font-weight:600; cursor:pointer; white-space:nowrap; }
        .product-create-page .variation-remove { display:inline-grid; place-items:center; width:34px; height:34px; padding:0; border:1px solid #f5d4d8; border-radius:8px; background:#fff1f2; color:#d64c5b; transition:background .2s, border-color .2s, color .2s; }
        .product-create-page .variation-remove:hover, .product-create-page .variation-remove:focus-visible { background:#d64c5b; border-color:#d64c5b; color:#fff; }
        .variation-remove svg { width:16px; height:16px; }
        @media (max-width:767px) { .product-create-page { padding:4px 0 24px; } .product-page-header { align-items:flex-start; } .product-page-header h1 { font-size:25px; } .product-header-badge { display:none; } .product-section { padding:12px; } .product-create-page .col-md-6 + .col-md-6 { margin-top:14px; } .product-form-actions { align-items:flex-start; flex-direction:column; } .product-form-actions > div:last-child { width:100%; } #variationSection .col-md-5, #variationSection .col-md-2 { margin-bottom:10px; } }
    </style>
@endsection

@section('js_plugins')
    <script src="{{ asset('admin/js/cropper.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/lang/summernote-en-US.min.js"></script>
@endsection

@include('admin.product.partials.dropdowns')

@section('js')
    <script>

        function initProductDropdowns() {
            $('.product-search-select, .variation-template-value').parent().addClass('product-dropdown');
            $('.product-search-select').each(function() {
                const select = $(this);
                if (this.required) { select.data('product-required', true); this.required = false; }
                select.select2({ width: '100%', minimumResultsForSearch: 0, dropdownCssClass: 'product-select-dropdown' });
            });
        }
        function validateProductDropdowns(form) {
            const missing = $(form).find('.product-search-select').filter(function() { return $(this).data('product-required') && !$(this).val(); }).first();
            if (missing.length) { missing.select2('open'); return false; }
            return true;
        }
        $(document).ready(function() {
            // Initialize Summernote editor
            $('#productDescription').summernote({
                placeholder: 'Describe your product...',
                height: 180,
                minHeight: 180,
                maxHeight: 500,
                focus: false,
                lang: 'en-US',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'italic', 'strikethrough', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video', 'hr']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                fontNames: ['Arial', 'Courier New', 'Georgia', 'Helvetica', 'Lucida Grande', 'Tahoma', 'Times New Roman', 'Trebuchet MS', 'Verdana'],
                fontSizes: ['8', '10', '12', '14', '16', '18', '20', '24', '28', '32']
            });

            initProductDropdowns();
            $('.variation-template-value').select2({
                placeholder: "Select values",
                allowClear: true,
                dropdownCssClass: "product-select-dropdown"
            });
        });

        function toggleVariationSection() {
            const productType = document.getElementById('productType').value;
            const variationSection = document.getElementById('variationSection');
            if (productType === 'variable') {
                variationSection.style.display = 'block';
            } else {
                variationSection.style.display = 'none';
            }
        }

        $('#attributeSelect').change(function() {
            let selectedVariable = $(this).val();
            let url = "{{ route('backend.product.variation.template.value') }}";
            if (!selectedVariable) {
                $('#attributeValue').empty().trigger('change');
                return;
            }
            $.ajax({
                type: "get",
                url: url,
                data: {
                    id: selectedVariable
                },
                dataType: "json",
                success: function(response) {
                    $('#attributeValue').html(response.view);
                    $('.variation-template-value').trigger('change');
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        });

        function addAttribute() {
            const attributeSelect = document.getElementById('attributeSelect');
            const attributeValue = $('#attributeValue');
            const attributeList = document.getElementById('attributeList');

            if (!attributeSelect.value || attributeValue.val().length === 0) {
                showWarningAlert('Warning', 'Please select an attribute and at least one value');
                return;
            }

            const attributeName = attributeSelect.options[attributeSelect.selectedIndex].getAttribute('data-name');
            const attributeId = attributeSelect.value;

            if (Array.from(attributeList.querySelectorAll('input[name="attributes[]"]')).some(input => JSON.parse(input.value).id === attributeId)) {
                showWarningAlert('Option already added', 'Remove the existing option before adding it again with different values.');
                return;
            }

            const selectedOptions = attributeValue.select2('data');
            const valueNames = selectedOptions.map(option => option.text);
            const valueIds = selectedOptions.map(option => option.id);

            const pill = document.createElement('div');
            pill.className = 'attribute-pill';
            pill.innerHTML = `
            <strong>${attributeName}:</strong> ${valueNames.join(', ')}
            <button type="button" class="attribute-remove" aria-label="Remove ${attributeName} option" onclick="removeAttribute(this)">&times;</button>
            <input type="hidden" name="attributes[]" value='{
                "id":"${attributeId}",
                "name":"${attributeName}",
                "valueIds":${JSON.stringify(valueIds)},
                "valueNames":${JSON.stringify(valueNames)}
            }'>
        `;

            attributeList.appendChild(pill);
            document.getElementById('variationOptionsEmpty').hidden = true;

            $(attributeSelect).val(null).trigger('change');
            attributeSelect.querySelector(`option[value="${CSS.escape(attributeId)}"]`).disabled = true;
            $(attributeSelect).trigger('change.select2');
        }

        function removeAttribute(element) {
            const attributeId = JSON.parse(element.parentElement.querySelector('input[name="attributes[]"]').value).id;
            element.parentElement.remove();
            const option = document.querySelector(`#attributeSelect option[value="${CSS.escape(attributeId)}"]`);
            if (option) option.disabled = false;
            $('#attributeSelect').trigger('change.select2');
            document.getElementById('variationOptionsEmpty').hidden = !!document.querySelector('#attributeList .attribute-pill');
        }

        function generateCombinations(attributes) {
            if (attributes.length === 0) return [];

            const results = [];

            function generate(index, current) {
                if (index === attributes.length) {
                    results.push(current);
                    return;
                }

                const attribute = attributes[index];
                for (const value of attribute.values) {
                    generate(index + 1, {
                        ...current,
                        [attribute.name]: value
                    });
                }
            }

            generate(0, {});
            return results;
        }

        function generateVariations() {
            const attributeInputs = document.querySelectorAll('input[name="attributes[]"]');
            if (attributeInputs.length === 0) {
                showWarningAlert('Warning', 'Please add at least one attribute');
                return;
            }

            const attributes = [];
            attributeInputs.forEach(input => {
                const attrData = JSON.parse(input.value);
                attributes.push({
                    id: attrData.id,
                    name: attrData.name,
                    values: attrData.valueNames
                });
            });

            const combinations = generateCombinations(attributes);
            const variationTable = document.getElementById('variationTable');
            const tbody = variationTable.querySelector('tbody');
            tbody.innerHTML = '';

            if (combinations.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="6" class="text-center">No variations generated</td>';
                tbody.appendChild(row);
                return;
            }

            const basePrice = document.getElementById('sellPrice').value || '0';
            const costPrice = document.getElementById('costPrice').value || '0';
            const baseSku = document.getElementById('productCode').value || 'PROD';

            combinations.forEach((combination, index) => {
                const row = document.createElement('tr');

                const variationName = Object.entries(combination)
                    .map(([key, value]) => `${key}: ${value}`)
                    .join(', ');

                const variationSku = baseSku + '-' + Object.values(combination)
                    .map(val => val.replace(/\s+/g, '').toUpperCase().substring(0, 3))
                    .join('-');

                row.innerHTML = `
                <td>${variationName}</td>
                <td><div class="variation-image-picker"><img class="variation-image-preview" alt="" hidden><label class="variation-image-button">Choose image<input type="file" class="variation-image-input" accept="image/jpeg,image/png,image/webp" aria-label="Choose variation image" hidden onchange="cropVariationImage(this)"></label><input type="file" name="variation_images[${index}]" hidden></div></td>
                <td>
                    <input type="number" name="variation_prices[${index}][sell]" class="form-control form-control-sm" value="${basePrice}" step="0.01" required>
                    <input type="hidden" name="variation_prices[${index}][base]" value="${basePrice}">
                </td>
                <td><input type="number" name="variation_prices[${index}][cost]" class="form-control form-control-sm" value="${costPrice}" step="0.01" required></td>
                <td><input type="text" name="variation_prices[${index}][sku]" class="form-control form-control-sm" value="${variationSku}" required></td>
                <td class="text-center"><button type="button" class="variation-remove" onclick="removeVariation(this)" aria-label="Remove variation" title="Remove variation"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2M19 6l-1 14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1L5 6M10 10v7M14 10v7"/></svg></button></td>
            `;

                const variationData = document.createElement('input');
                variationData.type = 'hidden';
                variationData.name = `variations[${index}]`;
                variationData.value = JSON.stringify({
                    combination: combination,
                    attributeData: Array.from(attributeInputs).map(input => JSON.parse(input.value))
                });
                row.appendChild(variationData);

                tbody.appendChild(row);
            });
        }

        function removeVariation(button) {
            button.closest('tr').remove();
        }

        // Image Cropping Functionality
        let imageQueue = [];
        let currentProcessingIndex = 0;
        let croppedProductImages = [];

        function cropVariationImage(input) {
            const file = input.files[0];
            if (!file) return;
            input.value = '';
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                showWarningAlert('Invalid image', 'Choose a JPEG, PNG or WebP image no larger than 2 MB.');
                return;
            }
            const picker = input.closest('.variation-image-picker');
            const reader = new FileReader();
            reader.onload = function(event) {
                const modalElement = document.getElementById('cropperModal');
                const image = document.getElementById('cropperImage');
                const cropButton = document.getElementById('cropAndSave');
                const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
                let cropper;
                image.src = event.target.result;
                const shown = () => { cropper = new Cropper(image, { aspectRatio: 1, viewMode: 1, autoCropArea: 1, responsive: true }); };
                const save = () => {
                    if (!cropper) return;
                    cropButton.disabled = true;
                    cropper.getCroppedCanvas({ width: 500, height: 500, imageSmoothingQuality: 'high' }).toBlob(blob => {
                        cropButton.disabled = false;
                        if (!blob) { showWarningAlert('Image error', 'Could not crop this image. Please try again.'); return; }
                        const files = new DataTransfer();
                        files.items.add(new File([blob], 'variation.jpg', { type: 'image/jpeg' }));
                        picker.querySelector('input[name^="variation_images"]').files = files.files;
                        const preview = picker.querySelector('.variation-image-preview');
                        const previewReader = new FileReader();
                        previewReader.onload = () => { preview.src = previewReader.result; preview.hidden = false; };
                        previewReader.readAsDataURL(blob);
                        picker.querySelector('.variation-image-button').firstChild.textContent = 'Change';
                        modal.hide();
                    }, 'image/jpeg', 0.9);
                };
                const hidden = () => {
                    modalElement.removeEventListener('shown.bs.modal', shown);
                    modalElement.removeEventListener('hidden.bs.modal', hidden);
                    cropButton.removeEventListener('click', save);
                    if (cropper) cropper.destroy();
                };
                modalElement.addEventListener('shown.bs.modal', shown);
                modalElement.addEventListener('hidden.bs.modal', hidden);
                cropButton.addEventListener('click', save);
                modal.show();
            };
            reader.readAsDataURL(file);
        }

        document.getElementById('productImages').addEventListener('change', function(e) {
            if (this.files && this.files.length > 0) {
                const files = Array.from(this.files);
                this.value = '';
                const validFiles = files.filter(file => {
                    if (file.size > 2 * 1024 * 1024) {
                        showWarningAlert('Warning', `File "${file.name}" exceeds 2MB limit and was skipped.`);
                        return false;
                    }
                    return true;
                });

                if (validFiles.length === 0) return;

                imageQueue = validFiles;
                currentProcessingIndex = 0;
                processNextImage();
            }
        });

        const dropZone = document.getElementById('imagePreview');
        ['dragenter', 'dragover'].forEach(event => dropZone.addEventListener(event, function(e) { e.preventDefault(); this.classList.add('drag-over'); }));
        ['dragleave', 'drop'].forEach(event => dropZone.addEventListener(event, function(e) { e.preventDefault(); this.classList.remove('drag-over'); }));
        dropZone.addEventListener('drop', function(e) {
            const files = Array.from(e.dataTransfer.files).filter(file => {
                if (!file.type.startsWith('image/')) return false;
                if (file.size > 2 * 1024 * 1024) { showWarningAlert('Warning', `File "${file.name}" exceeds 2MB limit and was skipped.`); return false; }
                return true;
            });
            if (files.length) { imageQueue = files; currentProcessingIndex = 0; processNextImage(); }
        });

        function processNextImage() {
            if (currentProcessingIndex >= imageQueue.length) {
                updateImagePreview();
                return;
            }

            const file = imageQueue[currentProcessingIndex];
            const reader = new FileReader();

            reader.onload = function(e) {
                // Clear previous cropper instance
                if (window.cropper) {
                    window.cropper.destroy();
                    window.cropper = null;
                }

                const cropperImage = document.getElementById('cropperImage');
                cropperImage.src = e.target.result;

                const modal = new bootstrap.Modal(document.getElementById('cropperModal'));

                // Initialize cropper when modal is shown
                const modalElement = document.getElementById('cropperModal');

                const handleShown = function() {
                    if (window.cropper) {
                        window.cropper.destroy();
                    }

                    window.cropper = new Cropper(cropperImage, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1,
                        responsive: true,
                        restore: false,
                        guides: true,
                        center: true,
                        highlight: false,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false,
                    });
                };

                modalElement.addEventListener('shown.bs.modal', handleShown);

                // Set up crop button
                const cropButton = document.getElementById('cropAndSave');

                const handleCrop = function() {
                    if (window.cropper) {
                        try {
                            const canvas = window.cropper.getCroppedCanvas({
                                width: 500,
                                height: 500,
                                imageSmoothingEnabled: true,
                                imageSmoothingQuality: 'high'
                            });

                            if (canvas) {
                                canvas.toBlob(function(blob) {
                                    const reader = new FileReader();
                                    reader.onloadend = function() {
                                        if (!croppedProductImages) croppedProductImages = [];
                                        croppedProductImages.push({
                                            dataUrl: reader.result,
                                            name: file.name,
                                            timestamp: Date.now()
                                        });

                                        // Clean up and move to next
                                        modal.hide();

                                        // Remove event listeners
                                        cropButton.removeEventListener('click', handleCrop);
                                        modalElement.removeEventListener('shown.bs.modal', handleShown);

                                        if (window.cropper) {
                                            window.cropper.destroy();
                                            window.cropper = null;
                                        }

                                        currentProcessingIndex++;
                                        setTimeout(() => {
                                            processNextImage();
                                        }, 300);
                                    };
                                    reader.readAsDataURL(blob);
                                }, 'image/jpeg', 0.9);
                            }
                        } catch (error) {
                            console.error('Cropping error:', error);
                            // Continue with next image even if cropping fails
                            modal.hide();
                            currentProcessingIndex++;
                            processNextImage();
                        }
                    }
                };

                cropButton.addEventListener('click', handleCrop);

                // Handle modal hide (when user clicks cancel or closes modal)
                const handleHidden = function() {
                    // Only proceed if this image wasn't cropped
                    const currentFile = imageQueue[currentProcessingIndex];
                    const wasCropped = croppedProductImages.some(img => img.name === currentFile.name);

                    if (!wasCropped) {
                        currentProcessingIndex++;
                        processNextImage();
                    }

                    // Clean up
                    cropButton.removeEventListener('click', handleCrop);
                    modalElement.removeEventListener('shown.bs.modal', handleShown);
                    modalElement.removeEventListener('hidden.bs.modal', handleHidden);

                    if (window.cropper) {
                        window.cropper.destroy();
                        window.cropper = null;
                    }
                };

                modalElement.addEventListener('hidden.bs.modal', handleHidden);

                // Show the modal
                modal.show();
            };

            reader.onerror = function() {
                console.error('File reading error');
                currentProcessingIndex++;
                processNextImage();
            };

            reader.readAsDataURL(file);
        }

        function updateImagePreview() {
            const previewContainer = document.getElementById('previewContainer');
            const imagePreview = document.getElementById('imagePreview');

            previewContainer.querySelectorAll('.preview-item').forEach(item => item.remove());

            if (croppedProductImages && croppedProductImages.length > 0) {
                croppedProductImages.forEach((img, index) => {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.innerHTML = `
                    <img src="${img.dataUrl}" alt="Preview">
                    <button type="button" class="remove-btn" aria-label="Remove image ${index + 1}" onclick="removeProductImage(${index})">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                    <div class="image-counter">${index + 1}</div>
                `;
                    previewContainer.appendChild(previewItem);
                });

                document.getElementById('croppedImageData').value = JSON.stringify(croppedProductImages);
            } else {
                document.getElementById('croppedImageData').value = '';
            }
        }

        function removeProductImage(index) {
            if (croppedProductImages && croppedProductImages[index]) {
                croppedProductImages.splice(index, 1);
                updateImagePreview();
            }
        }

        // Category change handler to fetch subcategories
        $('#productCategory').on('change', function() {
            const categoryId = $(this).val();
            const subCategorySelect = $('#productSubCategory');
            
            // Clear subcategory dropdown
            subCategorySelect.empty().append('<option value="">Select Sub Category</option>');
            
            if (!categoryId) {
                return;
            }
            
            // Fetch subcategories
            const url = "{{ route('backend.get.subcategories.by.category', ':id') }}".replace(':id', categoryId);
            
            $.ajax({
                type: "GET",
                url: url,
                dataType: "json",
                success: function(response) {
                    if (response.status === 200 && response.subcategories) {
                        response.subcategories.forEach(function(subcategory) {
                            subCategorySelect.append(
                                $('<option></option>')
                                    .attr('value', subcategory.id)
                                    .text(subcategory.name)
                            );
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching subcategories:', error);
                }
            });
        });

        $(document).ready(function() {
            $(document).on("submit", "#productForm", function(e) {
                e.preventDefault();

                if (!validateProductDropdowns(this)) return;
                var formData = new FormData($(this)[0]);
                var url = $(this).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        showSuccessAlert('Success', res.message).then(() => {
                            window.location.href = "{{ route('backend.product.index') }}";
                        });
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });
        });
    </script>
@endsection
