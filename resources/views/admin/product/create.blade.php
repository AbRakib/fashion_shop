@extends('admin.layout')
@section('content')
    <div class="product-create-page">
        <div class="col-lg-12">
            <form id="productForm" action="{{ route('backend.product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-3 product-card">
                            <div class="section-heading"><span class="section-icon"><i class="bi bi-tag"></i></span><div><h4>Product Information</h4><p>Basic product details and description.</p></div></div>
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
                                    <select class="form-select" name="unit_id" id="productUnit" required>
                                        <option value="">Select Unit</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}" @selected($unit->id == 13)>
                                                {{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="productType" class="form-label required-label">Product Type</label>
                                    <select class="form-select" name="type" id="productType"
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

                        <div class="card p-3 product-card">
                            <div class="section-heading"><span class="section-icon"><i class="bi bi-coin"></i></span><div><h4>Pricing</h4><p>Set the product cost, selling price and discount.</p></div></div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="costPrice" class="form-label required-label">
                                        Cost Price (৳)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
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
                                <div class="col-md-4 mb-3">
                                    <label for="sellPrice" class="form-label required-label">Sell Price (৳)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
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
                                <div class="col-md-4 mb-3">
                                    <label for="productDiscount" class="form-label required-label">Product Discount
                                        (%)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">%</span>
                                        <input type="number" name="discount" value="0" class="form-control"
                                            id="productDiscount" placeholder="0.00" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card product-card">
                            <div class="card-body p-3">
                                <div class="section-heading"><span class="section-icon"><i class="bi bi-image"></i></span><div><h4>Product Gallery</h4><p>Upload product images (multiple images allowed).</p></div></div>
                                <div class="mb-4">

                                    <div class="image-preview" id="imagePreview"
                                        onclick="document.getElementById('productImages').click()">
                                        <div class="text-center">
                                            <i class="bi bi-image upload-icon"></i>
                                            <p class="upload-title mb-0">Drag &amp; drop images here</p><p class="upload-subtitle">or click to browse</p>
                                            <span class="upload-button"><i class="bi bi-upload me-2"></i>Upload Images</span>
                                            <p class="upload-hint">Supported: images (Max 2MB each)</p>
                                        </div>
                                    </div>
                                    <input type="file" class="form-control" name="images[]" id="productImages"
                                        accept="image/*" multiple hidden>
                                    <input type="hidden" name="cropped_images" id="croppedImageData">
                                    <div class="status-text text-success" id="statusText"></div>
                                </div>

                                <div id="previewContainer" class="preview-container"></div>
                            </div>
                        </div>

                        <div class="card p-3 product-card">
                            <div class="section-heading"><span class="section-icon"><i class="bi bi-tag"></i></span><div><h4>Category</h4><p>Organize your product into a category.</p></div></div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="productCategory" class="form-label required-label">Category</label>
                                    <select class="form-select" name="category_id" id="productCategory" required>
                                        <option value="" selected disabled>Select a category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="productSubCategory" class="form-label required-label">Sub Category</label>
                                    <select class="form-select" name="sub_category_id" id="productSubCategory" required>
                                        <option value="">Select sub category</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card p-3 product-card">
                            <div class="section-heading"><span class="section-icon"><i class="bi bi-megaphone"></i></span><div><h4>Product Visibility</h4><p>Control how this product is published in your store.</p></div></div>
                            <div class="visibility-control"><input type="hidden" name="is_published" value="0"><input class="form-check-input" type="checkbox" role="switch" name="is_published" id="isPublished" value="1" checked><label for="isPublished"><strong>Publish this product</strong><span>The product will be visible in your online store.</span></label></div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card p-3 mt-3" id="variationSection" style="display: none;">
                            <h4>Product Variations</h4>
                            <div class="mb-3">
                                <div class="row mb-3 d-flex align-items-center">
                                    <div class="col-md-5">
                                        <select class="form-select" id="attributeSelect">
                                            <option value="">Select Attribute</option>
                                            @foreach ($variationTemplates as $template)
                                                <option value="{{ $template->id }}" data-name="{{ $template->name }}">
                                                    {{ $template->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <select class="variation-template-value form-control" name="states[]"
                                            multiple="multiple" id="attributeValue">
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100"
                                            onclick="addAttribute()">Add</button>
                                    </div>
                                </div>

                                <div id="attributeList" class="mb-3">
                                </div>
                            </div>

                            <div class="mb-3">
                                <button type="button" class="btn btn-success" onclick="generateVariations()">Generate
                                    Variations</button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered variation-table" id="variationTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Variation</th>
                                            <th width="120">Price (৳)</th>
                                            <th width="120">Cost (৳)</th>
                                            <th width="100">SKU</th>
                                            <th width="50">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card p-3">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('backend.product.index') }}" class="btn btn-secondary">Cancel</a>
                                <button type="submit" id="addSubmit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Product</button>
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
        .product-create-page { color: #171637; }
        .product-create-page .card { border: 1px solid #eeebf5; border-radius: 14px; box-shadow: 0 5px 16px rgba(39, 29, 80, .06); margin-bottom: 14px; }
        .product-create-page .product-card { background: #fff; }
        .section-heading { display:flex; align-items:center; gap:14px; padding:10px 14px; margin:-8px -8px 18px; border-radius:10px; background:#f8f5fd; }
        .section-icon { flex:none; display:grid; place-items:center; width:42px; height:42px; border-radius:12px; background:#eee3ff; color:#792ff0; font-size:21px; }
        .section-heading h4 { color:#171637; font-size:16px; font-weight:700; margin:0 0 3px; }
        .section-heading p { color:#77749a; font-size:13px; margin:0; }
        .product-create-page .form-label { color:#191735; font-weight:600; margin-bottom:6px; }
        .product-create-page .form-control, .product-create-page .form-select, .product-create-page .input-group-text { border-color:#dedced; border-radius:7px; color:#292747; min-height:38px; }
        .product-create-page .form-control:focus, .product-create-page .form-select:focus { border-color:#a778ed; box-shadow:0 0 0 3px rgba(125,74,223,.12); }
        .product-create-page .input-group-text { background:#f8f6fc; }
        .product-create-page .input-group > :not(:first-child) { border-top-left-radius:0; border-bottom-left-radius:0; }
        .product-create-page .input-group > :not(:last-child) { border-top-right-radius:0; border-bottom-right-radius:0; }
        .product-create-page .btn-primary { background:#8654df; border-color:#8654df; }
        .product-create-page .btn-secondary { background:#eeebf7; border-color:#eeebf7; color:#201d42; }
        .image-preview { border:2px dashed #bba4e6; border-radius:10px; cursor:pointer; min-height:200px; display:flex; align-items:center; justify-content:center; background:#faf8fe; padding:20px; }
        .image-preview:hover, .image-preview.drag-over { border-color:#8654df; background:#f3edfc; }
        .upload-icon { display:block; color:#8943ed; font-size:32px; line-height:1; margin-bottom:12px; }
        .upload-title { font-weight:600; color:#242044; }
        .upload-subtitle { color:#77749a; margin:2px 0 12px; }
        .upload-button { display:inline-block; background:#eee2ff; color:#6f28df; border-radius:8px; padding:8px 15px; font-weight:600; }
        .upload-hint { color:#8581a1; font-size:12px; margin:10px 0 0; }
        .preview-container { display:flex; flex-wrap:wrap; gap:12px; margin-top:12px; }
        .preview-item { position:relative; width:76px; height:76px; border:1px solid #e6e1ee; border-radius:8px; padding:3px; }
        .preview-item img { width:100%; height:100%; object-fit:cover; border-radius:6px; }
        .preview-item .remove-btn { position:absolute; top:-8px; right:-8px; background:#fff; border:1px solid #e4e0ec; border-radius:50%; width:23px; height:23px; display:grid; place-items:center; cursor:pointer; font-size:10px; }
        .image-counter { display:none; }
        .status-text { font-size:12px; margin-top:5px; }
        .visibility-control { display:flex; align-items:flex-start; gap:14px; padding:0 10px 8px; }
        .visibility-control .form-check-input { width:42px; height:23px; margin:0; flex:none; cursor:pointer; }
        .visibility-control .form-check-input:checked { background-color:#9254e9; border-color:#9254e9; }
        .visibility-control label { cursor:pointer; }
        .visibility-control label span { display:block; color:#8581a1; font-size:13px; margin-top:3px; }
        .attribute-pill { display:inline-block; background:#f0eafb; padding:8px 15px; border-radius:20px; margin:5px; }
        .attribute-pill i { margin-left:8px; cursor:pointer; color:#dc3545; }
        .product-create-page .note-editor.note-frame { border:1px solid #dedced; border-radius:8px; overflow:hidden; }
        .product-create-page .note-toolbar { background:#f8f7fc; border-bottom:1px solid #e4e1ee; }
        @media (max-width: 767px) { .product-create-page .card { margin-bottom:14px; } .product-create-page .col-md-6 + .col-md-6 { margin-top:14px; } }
    </style>
@endsection

@section('js_plugins')
    <script src="{{ asset('admin/js/cropper.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/lang/summernote-en-US.min.js"></script>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            // Initialize Summernote editor
            $('#productDescription').summernote({
                height: 140,
                minHeight: 140,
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

            $('.variation-template-value').select2({
                placeholder: "Select values",
                allowClear: true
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
                    $('.variation-template-value').select2();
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
                alert('Please select an attribute and at least one value');
                return;
            }

            const attributeName = attributeSelect.options[attributeSelect.selectedIndex].getAttribute('data-name');
            const attributeId = attributeSelect.value;

            const selectedOptions = attributeValue.select2('data');
            const valueNames = selectedOptions.map(option => option.text);
            const valueIds = selectedOptions.map(option => option.id);

            const pill = document.createElement('div');
            pill.className = 'attribute-pill';
            pill.innerHTML = `
            <strong>${attributeName}:</strong> ${valueNames.join(', ')}
            <i class="bi bi-x" onclick="removeAttribute(this)"></i>
            <input type="hidden" name="attributes[]" value='{
                "id":"${attributeId}",
                "name":"${attributeName}",
                "valueIds":${JSON.stringify(valueIds)},
                "valueNames":${JSON.stringify(valueNames)}
            }'>
        `;

            attributeList.appendChild(pill);

            attributeSelect.value = '';
            attributeValue.val(null).trigger('change');
        }

        function removeAttribute(element) {
            element.parentElement.remove();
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
                alert('Please add at least one attribute');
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
                <td>
                    <input type="number" name="variation_prices[${index}][sell]" class="form-control form-control-sm" value="${basePrice}" step="0.01" required>
                    <input type="hidden" name="variation_prices[${index}][base]" value="${basePrice}">
                </td>
                <td><input type="number" name="variation_prices[${index}][cost]" class="form-control form-control-sm" value="${costPrice}" step="0.01" required></td>
                <td><input type="text" name="variation_prices[${index}][sku]" class="form-control form-control-sm" value="${variationSku}" required></td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-danger" onclick="removeVariation(this)"><i class="bi bi-trash"></i></button></td>
            `;

                const variationData = document.createElement('input');
                variationData.type = 'hidden';
                variationData.name = 'variations[]';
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

        document.getElementById('productImages').addEventListener('change', function(e) {
            if (this.files && this.files.length > 0) {
                const files = Array.from(this.files);
                const validFiles = files.filter(file => {
                    if (file.size > 2 * 1024 * 1024) {
                        alert(`File "${file.name}" exceeds 2MB limit and was skipped.`);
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
                if (file.size > 2 * 1024 * 1024) { alert(`File "${file.name}" exceeds 2MB limit and was skipped.`); return false; }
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
            const statusText = document.getElementById('statusText');

            previewContainer.innerHTML = '';

            if (croppedProductImages && croppedProductImages.length > 0) {
                croppedProductImages.forEach((img, index) => {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.innerHTML = `
                    <img src="${img.dataUrl}" alt="Preview">
                    <button type="button" class="remove-btn" onclick="removeProductImage(${index})">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <div class="image-counter">${index + 1}</div>
                `;
                    previewContainer.appendChild(previewItem);
                });

                imagePreview.innerHTML = `
                <div class="text-center">
                    <i class="bi bi-image upload-icon"></i>
                    <p class="upload-title mb-0">Drag & drop images here</p><p class="upload-subtitle">or click to browse</p>
                    <span class="upload-button"><i class="bi bi-upload me-2"></i>Upload Images</span><p class="upload-hint">Supported: images (Max 2MB each)</p>
                </div>
            `;

                statusText.textContent = `Successfully added ${croppedProductImages.length} image(s)`;
                statusText.className = "status-text text-success";

                document.getElementById('croppedImageData').value = JSON.stringify(croppedProductImages);
            } else {
                imagePreview.innerHTML = `
                <div class="text-center">
                    <i class="bi bi-image upload-icon"></i>
                    <p class="upload-title mb-0">Drag & drop images here</p><p class="upload-subtitle">or click to browse</p>
                    <span class="upload-button"><i class="bi bi-upload me-2"></i>Upload Images</span><p class="upload-hint">Supported: images (Max 2MB each)</p>
                </div>
            `;
                statusText.textContent = '';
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

                var formData = new FormData($(this)[0]);
                var url = $(this).attr('action');

                formPost(url, formData, function(res) {
                    if (res.status == 200) {
                        showSuccessAlert('Success', res.message)
                        setTimeout(() => {
                            window.location.href = "{{ route('backend.product.index') }}";
                        }, 500);
                    } else {
                        showErrorAlert('Error', res.message)
                    }
                }, 'show_input_error');
            });
        });
    </script>
@endsection
