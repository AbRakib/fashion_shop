@extends('admin.layout')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <form id="productForm" action="{{ route('backend.product.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-8">
                        <div class="card p-3">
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

                        <div class="card p-3">
                            <h4>Pricing</h4>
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
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Select Images</label>
                                    <div class="image-preview" id="imagePreview"
                                        onclick="document.getElementById('productImages').click()">
                                        <div class="text-center">
                                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                            <p class="text-muted mb-2 fs-6">Click to select images</p>
                                            <span class="badge bg-primary">Multiple selection allowed</span>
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

                        <div class="card p-3">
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
                                    </select>
                                </div>
                            </div>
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
                                <button type="button" class="btn btn-secondary">Cancel</button>
                                <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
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

        $("#productCategory").on("change", function() {
            var selectedCategory = $(this).val();
            var url = "{{ route('backend.get.subcategories.by.category', ['id' => ':id']) }}";
            url = url.replace(':id', selectedCategory);
            $.get(url, function(data) {
                $("#productSubCategory").html(data.view);
            });
        });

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
                    <i class="bi bi-check-circle-fill text-success fs-1"></i>
                    <p class="text-muted mb-1 mt-2">${croppedProductImages.length} image(s) selected</p>
                    <span class="badge bg-success">Click to add more images</span>
                </div>
            `;

                statusText.textContent = `Successfully added ${croppedProductImages.length} image(s)`;
                statusText.className = "status-text text-success";

                document.getElementById('croppedImageData').value = JSON.stringify(croppedProductImages);
            } else {
                imagePreview.innerHTML = `
                <div class="text-center">
                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                    <p class="text-muted mb-2 fs-6">Click to select images</p>
                    <span class="badge bg-primary">Multiple selection allowed</span>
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
