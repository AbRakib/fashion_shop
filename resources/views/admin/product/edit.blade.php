@extends('admin.layout')
@php
    $selectedAttributes = [];
    $existingVariationRows = [];

    if (($product->type ?? null) == $product::VARIATION_TYPE_VARIANT) {
        foreach ($product->variations as $variation) {
            $combination = [];
            $attributeData = [];

            foreach ($variation->details as $detail) {
                if (!$detail->variationTemplate || !$detail->variationTemplateValue) {
                    continue;
                }

                $templateId = $detail->variation_template_id;
                $templateName = $detail->variationTemplate->name;
                $valueId = $detail->variation_template_value_id;
                $valueName = $detail->variationTemplateValue->name;

                $combination[$templateName] = $valueName;

                if (!isset($selectedAttributes[$templateId])) {
                    $selectedAttributes[$templateId] = [
                        'id' => (string) $templateId,
                        'name' => $templateName,
                        'valueIds' => [],
                        'valueNames' => [],
                    ];
                }

                if (!in_array((string) $valueId, $selectedAttributes[$templateId]['valueIds'])) {
                    $selectedAttributes[$templateId]['valueIds'][] = (string) $valueId;
                    $selectedAttributes[$templateId]['valueNames'][] = $valueName;
                }

                $attributeData[$templateId] = [
                    'id' => (string) $templateId,
                    'name' => $templateName,
                    'valueIds' => $selectedAttributes[$templateId]['valueIds'],
                    'valueNames' => $selectedAttributes[$templateId]['valueNames'],
                ];
            }

            if (!empty($combination)) {
                ksort($combination);
                $signatureParts = [];
                foreach ($combination as $attributeName => $valueName) {
                    $signatureParts[] = $attributeName . ':' . $valueName;
                }

                $existingVariationRows[implode('|', $signatureParts)] = [
                    'combination' => $combination,
                    'attributeData' => array_values($attributeData),
                    'sell' => (float) $variation->sell_price,
                    'base' => (float) $variation->base_price,
                    'cost' => (float) $variation->cost_price,
                    'sku' => $variation->sku,
                ];
            }
        }
    }
@endphp
@section('content')
    <div class="row" id="app">
        <div class="col-lg-12">
            <form id="editProductForm" action="{{ route('backend.product.update', $product->id) }}" method="POST"
                enctype="multipart/form-data" @submit.prevent="submitForm">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-3">
                            <div class="mb-3">
                                <label for="productName" class="form-label required-label">Product Name</label>
                                <input type="text" class="form-control" name="name" id="productName"
                                    value="{{ $product->name }}" placeholder="Enter product name" required>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="productCode" class="form-label required-label">Product Code (SKU)</label>
                                    <input type="text" class="form-control" name="sku" id="productCode"
                                        value="{{ $product->sku }}" placeholder="Enter product code" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="productUnit" class="form-label required-label">Product Unit</label>
                                    <select class="form-select product-search-select" name="unit_id" id="productUnit" required>
                                        <option value="">Select Unit</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}" @selected($unit->id == $product->unit_id)>
                                                {{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3 d-none">
                                    <label for="productType" class="form-label required-label">Product Type</label>
                                    <select class="form-select product-search-select" name="type" id="productType"
                                        onchange="toggleVariationSection()">
                                        <option value="single" @selected(($product->type ?? null) == $product::VARIATION_TYPE_SINGLE)>Single</option>
                                        <option value="variable" @selected(($product->type ?? null) == $product::VARIATION_TYPE_VARIANT)>Variable</option>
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
                                            required>{{ $product->short_description }}</textarea>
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
                                    required>{{ $product->description }}</textarea>
                            </div>
                        </div>

                        <div class="card p-3">
                            <h4>Pricing</h4>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="costPrice" class="form-label required-label">Cost Price (৳)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" name="cost_price" value="{{ $product->cost_price }}"
                                            class="form-control" id="costPrice" placeholder="0.00" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="sellPrice" class="form-label required-label">Sell Price (৳)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" value="{{ $product->sell_price + $product->discount_amount }}"
                                            name="sell_price" class="form-control" id="sellPrice" placeholder="0.00"
                                            step="0.01" required>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="productDiscount" class="form-label required-label">Product Discount
                                        (%)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">%</span>
                                        <input type="number" name="discount" value="{{ $product->discount_value }}"
                                            class="form-control" id="productDiscount" placeholder="0.00" step="0.01">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Select Images</label>
                                    <div class="image-preview" @click="triggerFileInput">
                                        <div class="text-center" v-if="totalImages === 0">
                                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                            <p class="text-muted mb-2 fs-6">Click to select images</p>
                                            <span class="badge bg-primary">Multiple selection allowed</span>
                                        </div>
                                        <div class="text-center" v-else>
                                            <i class="bi bi-check-circle-fill text-success fs-1"></i>
                                            <p class="text-muted mb-1 mt-2">@{{ totalImages }} image(s)</p>
                                            <span class="badge bg-success">Click to add more</span>
                                        </div>
                                    </div>
                                    <input type="file" class="form-control" name="images[]" id="productImages"
                                        accept="image/*" multiple hidden @change="handleFileChange">
                                        
                                    <input type="hidden" name="cropped_images" :value="croppedImagesJson">
                                    <input type="hidden" name="deleted_images" :value="deletedImagesJson">
                                    
                                    <div class="status-text text-success" v-if="newImages.length > 0">
                                        Successfully added @{{ newImages.length }} new image(s)
                                    </div>
                                </div>

                                <div id="previewContainer" class="preview-container">
                                    <div v-for="(img, index) in existingImages" :key="'existing-'+img.id" class="preview-item">
                                        <img :src="'{{ asset('storage') }}/' + img.image" alt="Preview">
                                        <button type="button" class="remove-btn" @click="removeExistingImage(img.id)">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                    <div v-for="(img, index) in newImages" :key="'new-'+index" class="preview-item">
                                        <img :src="img.dataUrl" alt="Preview">
                                        <button type="button" class="remove-btn" @click="removeNewImage(index)">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                        <div class="image-counter">New</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card p-3">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="productCategory" class="form-label required-label">Category</label>
                                    <select class="form-select product-search-select" name="category_id" v-model="categoryId"
                                        @change="fetchSubCategories" required>
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option :value="{{ $category->id }}">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="productSubCategory" class="form-label required-label">Sub Category</label>
                                    <select class="form-select product-search-select" name="sub_category_id" v-model="subCategoryId" required>
                                        <option value="">Select Sub Category</option>
                                        <option v-for="sub in subCategories" :key="sub.id" :value="sub.id">
                                            @{{ sub.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card p-3 mt-3" id="variationSection" style="display: none;">
                            <h4>Product Variations</h4>
                            <div class="mb-3">
                                <div class="row mb-3 d-flex align-items-center">
                                    <div class="col-md-5">
                                        <select class="form-select product-search-select" id="attributeSelect">
                                            <option value="">Select Attribute</option>
                                            @foreach ($variationTemplates as $template)
                                                <option value="{{ $template->id }}" data-name="{{ $template->name }}">
                                                    {{ $template->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <select class="variation-template-value form-control" name="states[]"
                                            multiple="multiple" id="attributeValue">
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-primary w-100" onclick="addAttribute()">Add</button>
                                    </div>
                                </div>

                                <div id="attributeList" class="mb-3"></div>
                            </div>

                            <div class="mb-3">
                                <button type="button" class="btn btn-success" onclick="generateVariations()">Generate Variations</button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered variation-table" id="variationTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Variation</th>
                                            <th width="120">Price (৳)</th>
                                            <th width="120">Cost (৳)</th>
                                            <th width="100">SKU</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card p-3">
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary">Cancel</button>
                                <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('modals')
    @include('admin.common.cropper')
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('admin/css/cropper.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs5.min.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .image-preview {
            border: 2px dashed #adb5bd;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            flex-direction: column;
            padding: 25px;
        }

        .image-preview:hover {
            border-color: #6c757d;
            background-color: #e9ecef;
        }

        .preview-container {
            display: flex;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .preview-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            aspect-ratio: 1;
        }

        .preview-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            color: #dc3545;
            opacity: 0;
            transition: opacity 0.3s ease, transform 0.2s ease;
        }

        .preview-item:hover .remove-btn {
            opacity: 1;
        }

        .remove-btn:hover {
            transform: scale(1.1);
        }

        .upload-icon {
            color: #6c757d;
            font-size: 3.5rem;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }

        .image-preview:hover .upload-icon {
            color: #495057;
        }

        .image-counter {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .form-text {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 8px;
        }

        .status-text {
            font-size: 0.9rem;
            font-weight: 500;
            margin-top: 5px;
        }

        .attribute-pill {
            display: inline-block;
            background: #e9ecef;
            padding: 8px 15px;
            border-radius: 20px;
            margin: 5px;
            font-size: 14px;
        }

        .attribute-pill i {
            margin-left: 8px;
            cursor: pointer;
            color: #dc3545;
        }
    </style>
@endsection

@section('js_plugins')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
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
                select.on('select2:select', function() { this.dispatchEvent(new Event('change', { bubbles: true })); });
            });
        }
        function validateProductDropdowns(form) {
            const missing = $(form).find('.product-search-select').filter(function() { return $(this).data('product-required') && !$(this).val(); }).first();
            if (missing.length) { missing.select2('open'); return false; }
            return true;
        }
        const existingVariationAttributes = @json(array_values($selectedAttributes));
        const existingVariationRows = @json($existingVariationRows);

        function initVariationValueSelect() {
            $('.variation-template-value').select2({
                placeholder: "Select values",
                allowClear: true,
                dropdownCssClass: "product-select-dropdown"
            });
        }

        function toggleVariationSection() {
            const productType = document.getElementById('productType').value;
            const variationSection = document.getElementById('variationSection');
            variationSection.style.display = productType === 'variable' ? 'block' : 'none';
        }

        function getCombinationSignature(combination) {
            return Object.keys(combination)
                .sort()
                .map(key => `${key}:${combination[key]}`)
                .join('|');
        }

        function renderSelectedAttributes(attributes) {
            const attributeList = document.getElementById('attributeList');
            attributeList.innerHTML = '';

            attributes.forEach(attrData => {
                const pill = document.createElement('div');
                pill.className = 'attribute-pill';
                pill.innerHTML = `
                    <strong>${attrData.name}:</strong> ${attrData.valueNames.join(', ')}
                    <i class="bi bi-x" onclick="removeAttribute(this)"></i>
                    <input type="hidden" name="attributes[]" value='${JSON.stringify(attrData)}'>
                `;
                attributeList.appendChild(pill);
            });
        }

        function getSelectedAttributeData(attributeId) {
            const existingPills = document.querySelectorAll('#attributeList input[name="attributes[]"]');

            for (const input of existingPills) {
                const attr = JSON.parse(input.value);
                if (String(attr.id) === String(attributeId)) {
                    return attr;
                }
            }

            return null;
        }

        function removeAttribute(element) {
            element.parentElement.remove();
        }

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
            const selectedOptions = attributeValue.select2('data');
            const valueNames = selectedOptions.map(option => option.text);
            const valueIds = selectedOptions.map(option => option.id);

            const existingPills = attributeList.querySelectorAll('input[name="attributes[]"]');
            for (const input of existingPills) {
                const attr = JSON.parse(input.value);
                if (String(attr.id) === String(attributeId)) {
                    input.parentElement.remove();
                }
            }

            const pill = document.createElement('div');
            pill.className = 'attribute-pill';
            pill.innerHTML = `
                <strong>${attributeName}:</strong> ${valueNames.join(', ')}
                <i class="bi bi-x" onclick="removeAttribute(this)"></i>
                <input type="hidden" name="attributes[]" value='${JSON.stringify({
                    id: String(attributeId),
                    name: attributeName,
                    valueIds: valueIds,
                    valueNames: valueNames
                })}'>
            `;

            attributeList.appendChild(pill);
            attributeSelect.value = '';
            attributeValue.val(null).trigger('change');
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
            const variationTable = document.getElementById('variationTable');
            const tbody = variationTable.querySelector('tbody');
            tbody.innerHTML = '';

            if (attributeInputs.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="5" class="text-center">Please add at least one attribute</td>';
                tbody.appendChild(row);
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
            if (combinations.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = '<td colspan="5" class="text-center">No variations generated</td>';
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

                const combinationSignature = getCombinationSignature(combination);
                const existingRow = existingVariationRows[combinationSignature] || null;
                const variationSku = existingRow?.sku || (baseSku + '-' + Object.values(combination)
                    .map(val => val.replace(/\s+/g, '').toUpperCase().substring(0, 3))
                    .join('-'));

                row.innerHTML = `
                    <td>${variationName}</td>
                    <td>
                        <input type="number" name="variation_prices[${index}][sell]" class="form-control form-control-sm" value="${existingRow?.sell ?? basePrice}" step="0.01" required>
                        <input type="hidden" name="variation_prices[${index}][base]" value="${existingRow?.base ?? basePrice}">
                    </td>
                    <td><input type="number" name="variation_prices[${index}][cost]" class="form-control form-control-sm" value="${existingRow?.cost ?? costPrice}" step="0.01" required></td>
                    <td><input type="text" name="variation_prices[${index}][sku]" class="form-control form-control-sm" value="${variationSku}" required></td>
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

        $(document).ready(function() {
            initVariationValueSelect();
            toggleVariationSection();

            if (existingVariationAttributes.length > 0) {
                renderSelectedAttributes(existingVariationAttributes);
                generateVariations();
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
                        const selectedAttribute = getSelectedAttributeData(selectedVariable);

                        if (selectedAttribute && Array.isArray(selectedAttribute.valueIds)) {
                            selectedAttribute.valueIds.forEach(valueId => {
                                $('#attributeValue option[value="' + valueId + '"]').remove();
                            });
                        }

                        initVariationValueSelect();
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            });
        });
    </script>
    <script>
        const app = Vue.createApp({
            data() {
                return {
                    isSubmitting: false,
                    categoryId: {{ $product->product_category_id ?? 'null' }},
                    subCategoryId: {{ $product->product_sub_category_id ?? 'null' }},
                    subCategories: @json($subcategories),
                    
                    // Image Handling Data
                    existingImages: @json($product->productImages),
                    newImages: [], // For cropped images {dataUrl, name, timestamp}
                    deletedImageIds: [],
                    imageQueue: [],
                    currentProcessingIndex: 0,
                    cropper: null,
                    cropperModal: null
                }
            },

            mounted() {
                // Initialize Summernote editor with slight delay to ensure DOM is ready
                setTimeout(() => {
                    this.initSummernote();
                }, 100);
                
                // Initialize modal instance
                const modalEl = document.getElementById('cropperModal');
                if (modalEl) {
                    this.cropperModal = new bootstrap.Modal(modalEl);
                    
                    // Cleanup on hide
                    modalEl.addEventListener('hidden.bs.modal', this.cleanupCropper);
                    
                    // Initialize cropper on show
                    modalEl.addEventListener('shown.bs.modal', this.initCropperInstance);
                }
            },

            computed: {
                totalImages() {
                    return this.existingImages.length + this.newImages.length;
                },
                croppedImagesJson() {
                    return JSON.stringify(this.newImages);
                },
                deletedImagesJson() {
                    return JSON.stringify(this.deletedImageIds);
                }
            },

            methods: {
                // --- Summernote Initialization ---
                initSummernote() {
                    // Check if jQuery and Summernote are loaded
                    if (typeof $ === 'undefined' || typeof $.fn.summernote === 'undefined') {
                        console.warn('jQuery or Summernote not loaded yet');
                        return;
                    }
                    
                    const $editor = $('#productDescription');
                    if ($editor.length === 0) {
                        console.warn('Editor textarea not found');
                        return;
                    }
                    
                    // Destroy existing instance if present
                    if ($editor.data('summernote')) {
                        $editor.summernote('destroy');
                    }
                    
                    $editor.summernote({
                        height: 300,
                        minHeight: 200,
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
                },

                // --- Image Handling Methods ---
                triggerFileInput() {
                    document.getElementById('productImages').click();
                },

                handleFileChange(event) {
                    const input = event.target;
                    if (input.files && input.files.length > 0) {
                        const files = Array.from(input.files);
                        const validFiles = files.filter(file => {
                            if (file.size > 2 * 1024 * 1024) {
                                showWarningAlert('Warning', `File "${file.name}" exceeds 2MB limit and was skipped.`);
                                return false;
                            }
                            return true;
                        });

                        if (validFiles.length === 0) return;

                        this.imageQueue = validFiles;
                        this.currentProcessingIndex = 0;
                        this.processNextImage();
                    }
                    // Reset input so same files can be selected again if needed
                    input.value = '';
                },

                processNextImage() {
                    if (this.currentProcessingIndex >= this.imageQueue.length) {
                        // All done
                        return;
                    }

                    const file = this.imageQueue[this.currentProcessingIndex];
                    const reader = new FileReader();

                    reader.onload = (e) => {
                        const cropperImage = document.getElementById('cropperImage');
                        cropperImage.src = e.target.result;
                        this.cropperModal.show();
                    };

                    reader.readAsDataURL(file);
                },

                initCropperInstance() {
                    const cropperImage = document.getElementById('cropperImage');
                    
                    if (this.cropper) {
                        this.cropper.destroy();
                    }

                    this.cropper = new Cropper(cropperImage, {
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
                    
                    // Bind crop button
                    document.getElementById('cropAndSave').onclick = this.cropAndSave;
                },

                cropAndSave() {
                    if (!this.cropper) return;

                    try {
                        const canvas = this.cropper.getCroppedCanvas({
                            width: 500,
                            height: 500,
                            imageSmoothingEnabled: true,
                            imageSmoothingQuality: 'high'
                        });

                        if (canvas) {
                            canvas.toBlob((blob) => {
                                const reader = new FileReader();
                                reader.onloadend = () => {
                                    this.newImages.push({
                                        dataUrl: reader.result,
                                        name: this.imageQueue[this.currentProcessingIndex].name,
                                        timestamp: Date.now()
                                    });
                                    this.cropperModal.hide();
                                };
                                reader.readAsDataURL(blob);
                            }, 'image/jpeg', 0.9);
                        }
                    } catch (error) {
                        console.error('Cropping error:', error);
                        this.cropperModal.hide();
                    }
                },

                cleanupCropper() {
                    if (this.cropper) {
                        this.cropper.destroy();
                        this.cropper = null;
                    }
                    
                    // Unbind crop button
                    const cropBtn = document.getElementById('cropAndSave');
                    if (cropBtn) cropBtn.onclick = null;
                    
                    // Process next image
                    this.currentProcessingIndex++;
                    setTimeout(() => {
                        this.processNextImage();
                    }, 300);
                },

                removeNewImage(index) {
                    this.newImages.splice(index, 1);
                },

                removeExistingImage(id) {
                    // Start remove existing image logic
                    // Remove from view
                    const index = this.existingImages.findIndex(img => img.id === id);
                    if (index !== -1) {
                        this.existingImages.splice(index, 1);
                        this.deletedImageIds.push(id);
                    }
                },

                // --- Form Submission & Category Logic ---

                submitForm() {
                    if (this.isSubmitting || !validateProductDropdowns(document.getElementById("editProductForm"))) return;

                    this.isSubmitting = true;

                    const form = document.getElementById('editProductForm');
                    const formData = new FormData(form);
                    const url = form.getAttribute('action');

                    // Manually append hidden fields as FormData grabs current DOM values, 
                    // but we ensure they are synchronized via v-model or direct value assignment
                    formData.set('cropped_images', this.croppedImagesJson);
                    formData.set('deleted_images', this.deletedImagesJson);
                    
                    formPost(url, formData, (res) => {
                        if (res.status === 200) {
                            showSuccessAlert('Success', res.message).then(() => {
                            window.location.href = "{{ route('backend.product.index') }}";
                        });
                        } else {
                            showErrorAlert('Error', res.message);
                            this.isSubmitting = false;
                        }
                    });
                },

                fetchSubCategories() {
                    // Reset subcategory on category change
                    this.subCategoryId = '';
                    this.subCategories = [];

                    if (!this.categoryId) {
                        return;
                    }

                    const url = "{{ route('backend.get.subcategories.by.category', ':id') }}"
                        .replace(':id', this.categoryId);

                    fetch(url)
                        .then(res => res.json())
                        .then(data => {
                            console.log('Subcategories API response:', data);
                            // Handle both direct array and wrapped response formats
                            if (data.status === 200 && data.subcategories) {
                                this.subCategories = data.subcategories;
                            } else if (data.data && data.data.subcategories) {
                                this.subCategories = data.data.subcategories;
                            } else if (Array.isArray(data.subcategories)) {
                                this.subCategories = data.subcategories;
                            } else {
                                this.subCategories = [];
                            }
                        })
                        .catch(err => {
                            console.error('Error fetching subcategories:', err);
                            this.subCategories = [];
                        });
                }
            }
        });
        app.mount('#app');
        $(initProductDropdowns);
        const productSubcategory = document.querySelector('select[name="sub_category_id"]');
        if (productSubcategory) new MutationObserver(() => $(productSubcategory).trigger('change.select2')).observe(productSubcategory, { childList: true, subtree: true });
    </script>
@endsection
