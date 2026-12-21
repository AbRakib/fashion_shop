<?php
namespace App\Services\Backend\Product;

use App\Models\Order\OrderDetail;
use App\Models\Products\Brand;
use App\Models\Products\Category;
use App\Models\Products\Product;
use App\Models\Products\ProductImage;
use App\Models\Products\ProductVariation;
use App\Models\Products\ProductVariationDetails;
use App\Models\Products\SubCategory;
use App\Models\Products\Unit;
use App\Models\Products\VariationTemplate;
use App\Models\Products\VariationTemplateValue;
use App\Models\Purchase\PurchaseDetails;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService {
    public $paginate_limit;
    public function __construct() {
        $this->paginate_limit = config('commonData.paginate_limit');
    }

    public function indexFilteredData($request) {
        $keyword_filtered = $request->keyword_filtered;
        $data['products'] = Product::with(['productImages', 'category', 'unit'])
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where(function ($q) use ($keyword_filtered) {
                if ($keyword_filtered != '') {
                    $q->where('name', 'like', '%' . $keyword_filtered . '%');
                }
            })
            ->latest()
            ->paginate($this->paginate_limit);
        return $data;
    }

    public function createData() {
        $data['variationTemplates'] = VariationTemplate::where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->get();
        $data['units'] = Unit::where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->get();
        $data['categories'] = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->get();
        $data['subcategories'] = SubCategory::where('deleted', SubCategory::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->get();
        $data['brands'] = Brand::where('deleted', Brand::DELETED_NO)
            ->where('status', Brand::STATUS_ACTIVE)
            ->get();
        $data['sku'] = $this->generateSuggestedSku();
        return $data;
    }

    public function store($request) {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'sku'               => 'required|string|unique:products,sku',
            'unit_id'           => 'required|exists:units,id',
            'category_id'       => 'required',
            // 'base_price' => 'required|numeric|min:0',
            'cost_price'        => 'required|numeric|min:0',
            'sell_price'        => 'required|numeric|min:0',
            'type'              => 'required|in:single,variable',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'sub_category_id'   => 'nullable',
            // 'brand_id' => 'nullable|exists:brands,id',
            'discount'          => 'nullable|numeric|min:0|max:100',
            'warranty_days'     => 'nullable|integer|min:0',
            'expiry_days'       => 'nullable|integer|min:0',
            'images.*'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variation_images'  => 'nullable|array',
            'variation_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variations'        => 'required_if:type,variable|array',
            'variations.*'      => 'nullable|string',
        ]);

        $variationImagePaths = [];
        try {
            DB::beginTransaction();
            // check duplicate name 
            $check_name = Product::where('name', $request->name)
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();
            if (! empty($check_name)) {
                throw new \Exception("Product name already exists");
            }

            // check duplicate SKU
            $check_sku = Product::where('sku', $request->sku)
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();
            if (! empty($check_sku)) {
                throw new \Exception("SKU already exists");
            }

            $product = new Product();
            $product->name = $request->name;
            $product->slug = Str::slug($request->name);
            $product->sku = $request->sku;
            $product->unit_id = $request->unit_id;
            $product->type = $request->type == 'variable' ? Product::VARIATION_TYPE_VARIANT : Product::VARIATION_TYPE_SINGLE;
            $product->short_description = $request->short_description;
            $product->description = $request->description;
            $product->base_price = $request->cost_price;
            $product->cost_price = $request->cost_price;
            $product->discount_type = Product::DISCOUNT_TYPE_PERCENT;
            $product->discount_value = $request->discount ?? 0;
            //calculate sell price
            $product->discount_amount = ($request->cost_price / 100) * ($product->discount_value);
            $product->sell_price = $request->sell_price - $product->discount_amount;

            $product->warranty_days = $request->warranty_days ?? 0;
            $product->expiry_days = $request->expiry_days ?? 0;
            $product->product_category_id = $request->category_id;
            $product->product_sub_category_id = $request->sub_category_id;
            // $product->product_brand_id = $request->brand_id;
            $product->is_published = $request->has('is_published')
                ? ($request->boolean('is_published') ? Product::IS_PUBLISHED_YES : Product::IS_PUBLISHED_NO)
                : Product::IS_PUBLISHED_YES;
            $product->is_featured = $request->is_featured ? Product::IS_FEATURED_YES : Product::IS_FEATURED_NO;
            $product->is_best_sell = $request->is_best_sell ? Product::IS_BEST_SELL_YES : Product::IS_BEST_SELL_NO;
            $product->is_new_arrival = $request->is_new_arrival ? Product::IS_NEW_ARRIVAL_YES : Product::IS_NEW_ARRIVAL_NO;
            $product->status = Product::STATUS_ACTIVE;
            $product->created_at = now();
            $product->created_by = Auth::id();
            $product->updated_by = Auth::id();
            $product->updated_at = now();
            $product->deleted = Product::DELETED_NO;
            $product->save();

            // Handle variations
            if ($product->type == Product::VARIATION_TYPE_SINGLE) {
                // Create single variation
                $variation = new ProductVariation();
                $variation->product_id = $product->id;
                $variation->type = ProductVariation::VARIATION_TYPE_SINGLE;
                $variation->name = $request->name;
                $variation->sku = $request->sku;
                $variation->cost_price = $product->cost_price;
                $variation->base_price = $product->base_price;
                $variation->sell_price = $product->sell_price;
                $variation->discount_type = ProductVariation::DISCOUNT_TYPE_PERCENT;
                $variation->discount_value = $request->discount ?? 0;
                $variation->discount_amount = $product->base_price * ($request->discount ?? 0) / 100;

                // Inventory fields
                $variation->purchase_qty = 0;
                $variation->sell_qty = 0;
                $variation->purchase_return_qty = 0;
                $variation->sale_return_qty = 0;
                $variation->damage_qty = 0;
                $variation->expired_qty = 0;
                $variation->available_qty = 0;
                $variation->alert_qty = 0;

                $variation->status = ProductVariation::STATUS_ACTIVE;
                $variation->created_by = Auth::id();
                $variation->updated_by = Auth::id();
                $variation->updated_at = now();
                $variation->created_at = now();
                $variation->deleted = ProductVariation::DELETED_NO;
                $variation->save();
            } else {
                // Create variable product variations
                if (! $request->has('variations') || ! is_array($request->variations)) {
                    throw new \Exception('No variations provided for variable product');
                }

                foreach ($request->variations as $variationIndex => $variationJson) {
                    $variationData = json_decode($variationJson, true);

                    if (! isset($variationData['combination']) || ! isset($variationData['attributeData'])) {
                        throw new \Exception('Invalid variation data structure');
                    }

                    // Get the table row data (prices and SKU from inputs)
                    $tableRowData = [];

                    // If variations are sent as array of objects with prices
                    if (isset($request->variation_prices[$variationIndex])) {
                        $tableRowData['cost_price'] = is_numeric($request->variation_prices[$variationIndex]['cost'] ?? null)
                            ? (float) $request->variation_prices[$variationIndex]['cost']
                            : null;
                        $tableRowData['base_price'] = is_numeric($request->variation_prices[$variationIndex]['base'] ?? null)
                            ? (float) $request->variation_prices[$variationIndex]['base']
                            : null;
                        $tableRowData['sell_price'] = is_numeric($request->variation_prices[$variationIndex]['sell'] ?? null)
                            ? (float) $request->variation_prices[$variationIndex]['sell']
                            : null;
                        $tableRowData['sku']        = $request->variation_prices[$variationIndex]['sku'] ?? null;
                    }

                    // Generate variation name from combination
                    $variationName = $request->name . implode(', ', array_map(
                        function ($key, $value) {
                            return "-$value";
                        },
                        array_keys($variationData['combination']),
                        array_values($variationData['combination'])
                    ));

                    // Use SKU from table input or generate one
                    $variationSku = $tableRowData['sku'] ?? ($product->sku . '-' . Str::slug($variationName));

                    $variation             = new ProductVariation();
                    $variation->product_id = $product->id;
                    $variation->type       = ProductVariation::VARIATION_TYPE_VARIANT;
                    $variation->name       = $variationName;
                    $variation->sku        = $variationSku;

                    // Use prices from table inputs
                    $variation->cost_price = $tableRowData['cost_price'] ?? $product->cost_price;
                    $variation->base_price = $tableRowData['base_price']
                        ?? $tableRowData['sell_price']
                        ?? $product->base_price;
                    $variation->sell_price = $tableRowData['sell_price'] ?? $product->sell_price;

                    $variation->discount_type   = ProductVariation::DISCOUNT_TYPE_PERCENT;
                    $variation->discount_value  = $product->discount_value ?? 0;
                    $variation->discount_amount = $variation->base_price * ($variation->discount_value ?? 0) / 100;

                    // Inventory fields
                    $variation->purchase_qty        = 0;
                    $variation->sell_qty            = 0;
                    $variation->purchase_return_qty = 0;
                    $variation->sale_return_qty     = 0;
                    $variation->damage_qty          = 0;
                    $variation->expired_qty         = 0;
                    $variation->available_qty       = 0;
                    $variation->alert_qty           = 0;

                    $variation->status     = ProductVariation::STATUS_ACTIVE;
                    $variation->created_by = Auth::id();
                    $variation->updated_by = Auth::id();
                    $variation->updated_at = now();
                    $variation->created_at = now();
                    $variation->deleted    = ProductVariation::DELETED_NO;
                    $variation->save();

                    if ($request->hasFile("variation_images.$variationIndex")) {
                        $path = $request->file("variation_images.$variationIndex")->store('products/' . $product->id, 'public');
                        if ($path === false) {
                            throw new \RuntimeException('Could not store variation image');
                        }
                        $variationImagePaths[] = $path;
                        $image = new ProductImage();
                        $image->product_id = $product->id;
                        $image->product_variation_id = $variation->id;
                        $image->type = ProductImage::IMAGE_TYPE_VARIATION;
                        $image->image = $path;
                        $image->status = ProductImage::STATUS_ACTIVE;
                        $image->created_by = Auth::id();
                        $image->updated_by = Auth::id();
                        $image->created_at = now();
                        $image->updated_at = now();
                        $image->deleted = ProductImage::DELETED_NO;
                        $image->save();
                    }

                    // Create variation details for each attribute combination
                    foreach ($variationData['attributeData'] as $attribute) {
                        $templateId = $attribute['id'];
                        $valueNames = $attribute['valueNames'];
                        $valueIds   = $attribute['valueIds'];

                        // Find which value from this attribute is used in this combination
                        $attributeName = $attribute['name'];
                        if (isset($variationData['combination'][$attributeName])) {
                            $selectedValueName = $variationData['combination'][$attributeName];
                            $valueIndex        = array_search($selectedValueName, $valueNames);

                            if ($valueIndex !== false) {
                                $valueId = $valueIds[$valueIndex];

                                $variationDetail                              = new ProductVariationDetails();
                                $variationDetail->product_variation_id        = $variation->id;
                                $variationDetail->product_id                  = $product->id;
                                $variationDetail->variation_template_id       = $templateId;
                                $variationDetail->variation_template_value_id = $valueId;
                                $variationDetail->status                      = ProductVariationDetails::STATUS_ACTIVE;
                                $variationDetail->created_by                  = Auth::id();
                                $variationDetail->updated_by                  = Auth::id();
                                $variationDetail->updated_at                  = now();
                                $variationDetail->created_at                  = now();
                                $variationDetail->deleted                     = ProductVariationDetails::DELETED_NO;
                                $variationDetail->save();
                            }
                        }
                    }
                }
            }
            // Handle cropped images (base64 encoded)
            if ($request->has('cropped_images') && ! empty($request->cropped_images)) {
                $croppedImages = json_decode($request->cropped_images, true);

                foreach ($croppedImages as $index => $croppedImage) {
                    $imageData = $this->croppedImageAsAvif($croppedImage['dataUrl']);
                    $filename  = uniqid() . '.avif';
                    $path      = 'products/' . $product->id . '/' . $filename;

                    // Store the image
                    if (! Storage::disk('public')->put($path, $imageData)) {
                        throw new \RuntimeException('Could not save the product image.');
                    }
                    $variationImagePaths[] = $path;

                    $productImage                       = new ProductImage();
                    $productImage->product_id           = $product->id;
                    $productImage->product_variation_id = $variation->id;
                    $productImage->type                 = ProductImage::IMAGE_TYPE_OTHER;
                    $productImage->image                = $path;
                    $productImage->status               = ProductImage::STATUS_ACTIVE;
                    $productImage->created_by           = Auth::id();
                    $productImage->updated_by           = Auth::id();
                    $productImage->updated_at           = now();
                    $productImage->created_at           = now();
                    $productImage->deleted              = ProductImage::DELETED_NO;
                    $productImage->save();
                }
            }
            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Product created successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Storage::disk('public')->delete($variationImagePaths);

            return response()->json([
                'status'  => 500,
                'message' => 'Error creating product: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function croppedImageAsAvif(string $dataUrl): string {
        if (! function_exists('imageavif')) {
            throw new \RuntimeException('AVIF image encoding is not available on the server.');
        }

        if (! preg_match('/^data:image\/(?:jpeg|png|webp|avif);base64,(.+)$/s', $dataUrl, $matches)
            || ($bytes = base64_decode($matches[1], true)) === false
            || ($image = @imagecreatefromstring($bytes)) === false) {
            throw new \RuntimeException('The cropped product image is invalid.');
        }

        ob_start();
        try {
            $encoded = imageavif($image, null, 90);
            $avif = ob_get_contents();
        } finally {
            ob_end_clean();
            imagedestroy($image);
        }

        if (! $encoded || ! $avif) {
            throw new \RuntimeException('Could not convert the product image to AVIF.');
        }

        return $avif;
    }

    public function editData($id) {
        $data['product'] = Product::where('id', $id)
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->with([
                'productImages',
                'variations.details.variationTemplate',
                'variations.details.variationTemplateValue',
            ])
            ->first();
        if (! $data['product']) {
            throw new \Exception('Product not found');
        }

        $data['variationTemplates'] = VariationTemplate::where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->get();
        $data['units'] = Unit::where('deleted', Unit::DELETED_NO)
            ->where('status', Unit::STATUS_ACTIVE)
            ->get();
        $data['categories'] = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->get();
        $data['subcategories'] = SubCategory::where('deleted', SubCategory::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->where('category_id', $data['product']->product_category_id)
            ->get();
        $data['brands'] = Brand::where('deleted', Brand::DELETED_NO)
            ->where('status', Brand::STATUS_ACTIVE)
            ->get();
        $data['sku'] = $this->generateSuggestedSku();

        return $data;
    }

    public function update($request, $id) {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'sku'               => 'required|string',
            'unit_id'           => 'required|exists:units,id',
            'category_id'       => 'required',
            'cost_price'        => 'required|numeric|min:0',
            'sell_price'        => 'required|numeric|min:0',
            'type'              => 'required|in:single,variable',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'sub_category_id'   => 'nullable',
            'discount'          => 'nullable|numeric|min:0|max:100',
            'images.*'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variation_images'  => 'nullable|array',
            'variation_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'variations'        => 'required_if:type,variable|array',
            'variations.*'      => 'nullable|string',
            'variation_prices'  => 'nullable|array',
        ]);

        $product = Product::where('id', $id)
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->first();

        if (! $product) {
            throw new \Exception('Product not found');
        }

        //check duplicate name for other products
        $checkName = Product::where('name', $validated['name'])
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();
        if (! empty($checkName)) {
            throw new \Exception("Product name already exists");
        }

        $check_sku = Product::where('sku', $validated['sku'])
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('id', '!=', $id)
            ->first();

        if (! empty($check_sku)) {
            throw new \Exception("SKU already exists");
        }

        DB::beginTransaction();

        try {
        $product->name                    = $validated['name'];
        $product->slug                    = Str::slug($validated['name']);
        $product->sku                     = $validated['sku'];
        $product->unit_id                 = $validated['unit_id'];
        $product->type                    = $validated['type'] == 'variable'
            ? Product::VARIATION_TYPE_VARIANT
            : Product::VARIATION_TYPE_SINGLE;
        $product->short_description       = $validated['short_description'];
        $product->description             = $validated['description'];
        $product->base_price              = $validated['cost_price'];
        $product->cost_price              = $validated['cost_price'];
        $product->discount_type           = Product::DISCOUNT_TYPE_PERCENT;
        $product->discount_value          = $validated['discount'] ?? 0;
        $product->discount_amount         = ($validated['cost_price'] / 100) * ($product->discount_value);
        $product->sell_price              = $validated['sell_price'] - $product->discount_amount;
        $product->warranty_days           = $request->warranty_days ?? 0;
        $product->expiry_days             = $request->expiry_days ?? 0;
        $product->product_category_id     = $validated['category_id'];
        $product->product_sub_category_id = $validated['sub_category_id'];
        $product->is_published            = Product::IS_PUBLISHED_YES;
        $product->is_featured             = $request->is_featured ? Product::IS_FEATURED_YES : Product::IS_FEATURED_NO;
        $product->is_best_sell            = $request->is_best_sell ? Product::IS_BEST_SELL_YES : Product::IS_BEST_SELL_NO;
        $product->is_new_arrival          = $request->is_new_arrival ? Product::IS_NEW_ARRIVAL_YES : Product::IS_NEW_ARRIVAL_NO;
        $product->status                  = Product::STATUS_ACTIVE;
        $product->updated_by              = Auth::id();
        $product->updated_at              = now();
        $product->deleted                 = Product::DELETED_NO;
        $product->save();

        // Handle deleted images
        if ($request->has('deleted_images') && !empty($request->deleted_images)) {
            $deletedImageIds = json_decode($request->deleted_images, true);
            if (is_array($deletedImageIds)) {
                foreach ($deletedImageIds as $imageId) {
                    $image = ProductImage::where('id', $imageId)
                        ->where('product_id', $product->id)
                        ->first();
                    
                    if ($image) {
                        // Delete file from storage
                        if (Storage::disk('public')->exists($image->image)) {
                            Storage::disk('public')->delete($image->image);
                        }
                        
                        // Soft delete record
                        $image->deleted = ProductImage::DELETED_YES;
                        $image->deleted_at = now();
                        $image->deleted_by = Auth::id();
                        $image->save();
                    }
                }
            }
        }

        // Handle cropped images (base64 encoded)
        if ($request->has('cropped_images') && !empty($request->cropped_images)) {
            $croppedImages = json_decode($request->cropped_images, true);

            foreach ($croppedImages as $index => $croppedImage) {
                // Extract base64 data
                $imageData              = $croppedImage['dataUrl'];
                list($type, $imageData) = explode(';', $imageData);
                list(, $imageData)      = explode(',', $imageData);
                $imageData              = base64_decode($imageData);

                // Generate filename
                $extension = pathinfo($croppedImage['name'], PATHINFO_EXTENSION);
                $filename  = uniqid() . '.' . $extension;
                $path      = 'products/' . $product->id . '/' . $filename;

                // Store the image
                Storage::disk('public')->put($path, $imageData);

                $productImage                       = new ProductImage();
                $productImage->product_id           = $product->id;
                $productImage->type                 = ProductImage::IMAGE_TYPE_OTHER;
                $productImage->image                = $path;
                $productImage->status               = ProductImage::STATUS_ACTIVE;
                $productImage->created_by           = Auth::id();
                $productImage->updated_by           = Auth::id();
                $productImage->updated_at           = now();
                $productImage->created_at           = now();
                $productImage->deleted              = ProductImage::DELETED_NO;
                $productImage->save();
            }
        }

        // Handle variations
        if ($product->type == Product::VARIATION_TYPE_SINGLE) {
            $this->syncSingleProductVariation($product, $validated);
        } else {
            $this->syncVariableProductVariations($product, $request, $validated);
        }

        DB::commit();

        return $product;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function publish($request, $id) {
        $product = Product::where('id', $id)
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->first();
        if (! $product) {
            throw new \Exception('Product not found');
        }

        $product->is_published = $request->status == 0 ? Product::IS_PUBLISHED_YES : Product::IS_PUBLISHED_NO;
        $product->updated_by   = Auth::user()->id;
        $product->updated_at   = now();
        $product->save();
    }

    public function delete($id) {
        $product = Product::where('id', $id)
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->first();
        if (! $product) {
            throw new \Exception('Product not found');
        }
        $product->deleted    = Product::DELETED_YES;
        $product->deleted_by = Auth::user()->id;
        $product->deleted_at = now();
        $product->save();
    }
    public function getTemplateValue($request) {
        $template = VariationTemplate::where('id', $request->id)
            ->where('deleted', VariationTemplate::DELETED_NO)
            ->where('status', VariationTemplate::STATUS_ACTIVE)
            ->first();

        $data['template_values'] = VariationTemplateValue::where('variation_template_id', $template->id)
            ->where('deleted', VariationTemplateValue::DELETED_NO)
            ->where('status', VariationTemplateValue::STATUS_ACTIVE)
            ->get();

        return $data;
    }
    public function getSubCategoriesByCategory($id) {
        $data['subcategories'] = SubCategory::where('category_id', $id)
            ->where('deleted', SubCategory::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->get();

        return $data;
    }

    protected function syncSingleProductVariation($product, array $validated) {
        $existingVariableVariations = ProductVariation::where('product_id', $product->id)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('type', ProductVariation::VARIATION_TYPE_VARIANT)
            ->get();

        foreach ($existingVariableVariations as $variation) {
            if ($this->variationIsUsed($variation->id)) {
                throw new \Exception('This product has used variation combinations, so it cannot be converted to single.');
            }

            ProductVariationDetails::where('product_variation_id', $variation->id)
                ->where('deleted', ProductVariationDetails::DELETED_NO)
                ->update([
                    'deleted' => ProductVariationDetails::DELETED_YES,
                    'deleted_at' => now(),
                    'deleted_by' => Auth::id(),
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);

            $variation->deleted = ProductVariation::DELETED_YES;
            $variation->deleted_at = now();
            $variation->deleted_by = Auth::id();
            $variation->updated_at = now();
            $variation->updated_by = Auth::id();
            $variation->save();
        }

        $variation = ProductVariation::where('product_id', $product->id)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('type', ProductVariation::VARIATION_TYPE_SINGLE)
            ->first();

        if (! $variation) {
            $variation = new ProductVariation();
            $variation->product_id = $product->id;
            $variation->type = ProductVariation::VARIATION_TYPE_SINGLE;
            $variation->created_by = Auth::id();
            $variation->created_at = now();
            $variation->deleted = ProductVariation::DELETED_NO;
            $variation->purchase_qty = $variation->purchase_qty ?? 0;
            $variation->sell_qty = $variation->sell_qty ?? 0;
            $variation->purchase_return_qty = $variation->purchase_return_qty ?? 0;
            $variation->sale_return_qty = $variation->sale_return_qty ?? 0;
            $variation->damage_qty = $variation->damage_qty ?? 0;
            $variation->expired_qty = $variation->expired_qty ?? 0;
            $variation->available_qty = $variation->available_qty ?? 0;
            $variation->alert_qty = $variation->alert_qty ?? 0;
        }

        $variation->name = $validated['name'];
        $variation->sku = $validated['sku'];
        $variation->cost_price = $product->cost_price;
        $variation->base_price = $product->base_price;
        $variation->sell_price = $product->sell_price;
        $variation->discount_type = ProductVariation::DISCOUNT_TYPE_PERCENT;
        $variation->discount_value = $validated['discount'] ?? 0;
        $variation->discount_amount = $product->base_price * (($validated['discount'] ?? 0) / 100);
        $variation->status = ProductVariation::STATUS_ACTIVE;
        $variation->updated_by = Auth::id();
        $variation->updated_at = now();
        $variation->save();
    }

    protected function syncVariableProductVariations($product, $request, array $validated) {
        $existingVariations = ProductVariation::where('product_id', $product->id)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('type', ProductVariation::VARIATION_TYPE_VARIANT)
            ->with([
                'details' => function ($query) {
                    $query->where('deleted', ProductVariationDetails::DELETED_NO)
                        ->where('status', ProductVariationDetails::STATUS_ACTIVE);
                },
            ])
            ->get();

        $existingBySignature = [];
        foreach ($existingVariations as $variation) {
            $signature = $this->buildVariationSignatureFromDetails($variation->details);
            $existingBySignature[$signature] = $variation;
        }

        $keptVariationIds = [];

        foreach (($validated['variations'] ?? []) as $variationIndex => $variationJson) {
            $variationData = json_decode($variationJson, true);

            if (! isset($variationData['combination']) || ! isset($variationData['attributeData'])) {
                throw new \Exception('Invalid variation data structure');
            }

            $resolvedDetails = $this->resolveVariationDetailIds($variationData);
            $signature = $this->buildVariationSignature($resolvedDetails);

            $tableRowData = [];
            if (isset($request->variation_prices[$variationIndex])) {
                $tableRowData['cost_price'] = is_numeric($request->variation_prices[$variationIndex]['cost'] ?? null)
                    ? (float) $request->variation_prices[$variationIndex]['cost']
                    : null;
                $tableRowData['base_price'] = is_numeric($request->variation_prices[$variationIndex]['base'] ?? null)
                    ? (float) $request->variation_prices[$variationIndex]['base']
                    : null;
                $tableRowData['sell_price'] = is_numeric($request->variation_prices[$variationIndex]['sell'] ?? null)
                    ? (float) $request->variation_prices[$variationIndex]['sell']
                    : null;
                $tableRowData['sku'] = $request->variation_prices[$variationIndex]['sku'] ?? null;
            }

            $variationName = $validated['name'] . implode(', ', array_map(
                function ($key, $value) {
                    return "-$value";
                },
                array_keys($variationData['combination']),
                array_values($variationData['combination'])
            ));

            $variationSku = $tableRowData['sku'] ?? ($product->sku . '-' . Str::slug($variationName));
            $variation = $existingBySignature[$signature] ?? new ProductVariation();

            if (! $variation->exists) {
                $variation->product_id = $product->id;
                $variation->type = ProductVariation::VARIATION_TYPE_VARIANT;
                $variation->purchase_qty = 0;
                $variation->sell_qty = 0;
                $variation->purchase_return_qty = 0;
                $variation->sale_return_qty = 0;
                $variation->damage_qty = 0;
                $variation->expired_qty = 0;
                $variation->available_qty = 0;
                $variation->alert_qty = 0;
                $variation->created_by = Auth::id();
                $variation->created_at = now();
                $variation->deleted = ProductVariation::DELETED_NO;
            }

            $variation->name = $variationName;
            $variation->sku = $variationSku;
            $variation->cost_price = $tableRowData['cost_price'] ?? $product->cost_price;
            $variation->base_price = $tableRowData['base_price']
                ?? $tableRowData['sell_price']
                ?? $product->base_price;
            $variation->sell_price = $tableRowData['sell_price'] ?? $product->sell_price;
            $variation->discount_type = ProductVariation::DISCOUNT_TYPE_PERCENT;
            $variation->discount_value = $product->discount_value ?? 0;
            $variation->discount_amount = $variation->base_price * (($variation->discount_value ?? 0) / 100);
            $variation->status = ProductVariation::STATUS_ACTIVE;
            $variation->updated_by = Auth::id();
            $variation->updated_at = now();
            $variation->save();

            $keptVariationIds[] = $variation->id;

            if ($request->hasFile("variation_images.$variationIndex")) {
                $path = $request->file("variation_images.$variationIndex")->store('products/' . $product->id, 'public');
                if ($path === false) {
                    throw new \RuntimeException('Could not store variation image');
                }
                ProductImage::where('product_variation_id', $variation->id)
                    ->where('type', ProductImage::IMAGE_TYPE_VARIATION)
                    ->where('deleted', ProductImage::DELETED_NO)
                    ->update(['deleted' => ProductImage::DELETED_YES, 'deleted_at' => now(), 'deleted_by' => Auth::id()]);
                $image = new ProductImage();
                $image->product_id = $product->id;
                $image->product_variation_id = $variation->id;
                $image->type = ProductImage::IMAGE_TYPE_VARIATION;
                $image->image = $path;
                $image->status = ProductImage::STATUS_ACTIVE;
                $image->created_by = Auth::id();
                $image->updated_by = Auth::id();
                $image->created_at = now();
                $image->updated_at = now();
                $image->deleted = ProductImage::DELETED_NO;
                $image->save();
            }

            if (! isset($existingBySignature[$signature])) {
                foreach ($resolvedDetails as $detail) {
                    $variationDetail = new ProductVariationDetails();
                    $variationDetail->product_variation_id = $variation->id;
                    $variationDetail->product_id = $product->id;
                    $variationDetail->variation_template_id = $detail['template_id'];
                    $variationDetail->variation_template_value_id = $detail['value_id'];
                    $variationDetail->status = ProductVariationDetails::STATUS_ACTIVE;
                    $variationDetail->created_by = Auth::id();
                    $variationDetail->updated_by = Auth::id();
                    $variationDetail->updated_at = now();
                    $variationDetail->created_at = now();
                    $variationDetail->deleted = ProductVariationDetails::DELETED_NO;
                    $variationDetail->save();
                }
            }
        }

        $activeSingleVariations = ProductVariation::where('product_id', $product->id)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->where('type', ProductVariation::VARIATION_TYPE_SINGLE)
            ->get();

        foreach ($activeSingleVariations as $singleVariation) {
            if ($this->variationIsUsed($singleVariation->id)) {
                throw new \Exception('This product has already-used single variation data, so it cannot be converted to variable.');
            }

            $singleVariation->deleted = ProductVariation::DELETED_YES;
            $singleVariation->deleted_at = now();
            $singleVariation->deleted_by = Auth::id();
            $singleVariation->updated_at = now();
            $singleVariation->updated_by = Auth::id();
            $singleVariation->save();
        }

        foreach ($existingVariations as $variation) {
            if (in_array($variation->id, $keptVariationIds)) {
                continue;
            }

            if ($this->variationIsUsed($variation->id)) {
                throw new \Exception('One or more existing product variation combinations are already used, so they cannot be removed.');
            }

            ProductVariationDetails::where('product_variation_id', $variation->id)
                ->where('deleted', ProductVariationDetails::DELETED_NO)
                ->update([
                    'deleted' => ProductVariationDetails::DELETED_YES,
                    'deleted_at' => now(),
                    'deleted_by' => Auth::id(),
                    'updated_at' => now(),
                    'updated_by' => Auth::id(),
                ]);

            $variation->deleted = ProductVariation::DELETED_YES;
            $variation->deleted_at = now();
            $variation->deleted_by = Auth::id();
            $variation->updated_at = now();
            $variation->updated_by = Auth::id();
            $variation->save();
        }
    }

    protected function resolveVariationDetailIds(array $variationData) {
        $resolvedDetails = [];

        foreach ($variationData['attributeData'] as $attribute) {
            $templateId = $attribute['id'];
            $valueNames = $attribute['valueNames'];
            $valueIds = $attribute['valueIds'];
            $attributeName = $attribute['name'];

            if (! isset($variationData['combination'][$attributeName])) {
                continue;
            }

            $selectedValueName = $variationData['combination'][$attributeName];
            $valueIndex = array_search($selectedValueName, $valueNames);

            if ($valueIndex === false || ! isset($valueIds[$valueIndex])) {
                throw new \Exception('Invalid variation combination selected.');
            }

            $resolvedDetails[] = [
                'template_id' => (int) $templateId,
                'value_id' => (int) $valueIds[$valueIndex],
            ];
        }

        if (empty($resolvedDetails)) {
            throw new \Exception('No valid variation details found.');
        }

        return $resolvedDetails;
    }

    protected function buildVariationSignature(array $resolvedDetails) {
        usort($resolvedDetails, function ($a, $b) {
            return $a['template_id'] <=> $b['template_id'];
        });

        return collect($resolvedDetails)
            ->map(function ($detail) {
                return $detail['template_id'] . ':' . $detail['value_id'];
            })
            ->implode('|');
    }

    protected function buildVariationSignatureFromDetails($details) {
        $resolvedDetails = $details->map(function ($detail) {
            return [
                'template_id' => (int) $detail->variation_template_id,
                'value_id' => (int) $detail->variation_template_value_id,
            ];
        })->all();

        return $this->buildVariationSignature($resolvedDetails);
    }

    protected function variationIsUsed($variationId) {
        $usedInPurchases = PurchaseDetails::where('variation_id', $variationId)
            ->where('deleted', PurchaseDetails::DELETED_NO)
            ->where('status', PurchaseDetails::STATUS_ACTIVE)
            ->exists();

        if ($usedInPurchases) {
            return true;
        }

        return OrderDetail::where('variation_id', $variationId)
            ->where('deleted', OrderDetail::DELETED_NO)
            ->where('status', OrderDetail::STATUS_ACTIVE)
            ->exists();
    }

    protected function generateSuggestedSku() {
        $latestNumericSku = Product::query()
            ->where('sku', 'regexp', '^[0-9]+$')
            ->orderByRaw('CAST(sku AS UNSIGNED) DESC')
            ->value('sku');

        if ($latestNumericSku !== null) {
            return (string) ((int) $latestNumericSku + 1);
        }

        return (string) rand(1000, 99999);
    }
}
