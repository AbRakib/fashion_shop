<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Products\Product;
use App\Models\Products\ProductVariation;
use App\Models\Products\VariationTemplateValue;
use Illuminate\Http\Request;

class CartController extends Controller {
    protected function buildFacebookCartPayload(array $cart): array {
        $contents = [];
        $contentIds = [];
        $value = 0;

        foreach ($cart as $item) {
            $quantity = (int) ($item['quantity'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $id = (string) ($item['id'] ?? '');

            if ($id === '' || $quantity <= 0) {
                continue;
            }

            $contentIds[] = $id;
            $contents[] = [
                'id' => $id,
                'quantity' => $quantity,
                'item_price' => $price,
            ];
            $value += $price * $quantity;
        }

        return [
            'content_ids' => array_values(array_unique($contentIds)),
            'contents' => $contents,
            'content_type' => 'product',
            'currency' => 'BDT',
            'num_items' => array_sum(array_column($contents, 'quantity')),
            'value' => round($value, 2),
        ];
    }

    public function indexFiltered(Request $request) {
        $products = $request->session()->get('cart', []);
        $view = view('pages.render._cart_items', compact('products'))->render();
        
        return response()->json([
            'status' => 200,
            'view' => $view,
            'items' => array_values($products),
            'cart_count' => count($products),
            'facebook_event' => $this->buildFacebookCartPayload($products),
        ]);
    }

    public function store(Request $request) {
        $request->validate([
            'id' => 'required',
            'quantity' => 'nullable|integer|min:1'
        ]);
        $variation = ProductVariation::with(['product.productImages', 'product.unit', 'details.variationTemplate', 'details.variationTemplateValue'])
            ->where('id', $request->id)
            ->where('deleted', ProductVariation::DELETED_NO)
            ->where('status', ProductVariation::STATUS_ACTIVE)
            ->first();

        if (! $variation) {
            $product = Product::with(['productImages', 'unit', 'variations.details.variationTemplate', 'variations.details.variationTemplateValue'])
                ->where('id', $request->id)
                ->where('deleted', Product::DELETED_NO)
                ->where('status', Product::STATUS_ACTIVE)
                ->first();

            if ($product) {
                $variation = $product->variations->first();
            }
        }

        if (! $variation || ! $variation->product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product variation not found.'
            ], 404);
        }

        $product = $variation->product;
        
        $quantity = $request->quantity ?? 1;
        $cart = $request->session()->get('cart', []);

        // Get variation attributes as a string
        $variationAttributes = '';
        if ($variation->details && count($variation->details) > 0) {
            $attributes = [];
            foreach ($variation->details as $detail) {
                if ($detail->variationTemplate && $detail->variationTemplateValue) {
                    $attributes[] = $detail->variationTemplate->name . ': ' . $detail->variationTemplateValue->name;
                }
            }
            $variationAttributes = implode(', ', $attributes);
        } else {
            $variationAttributes = '';
        }

        if (array_key_exists($variation->id, $cart)) {
            $cart[$variation->id]['quantity'] += $quantity;
        } else {
            $cart[$variation->id] = [
                'id' => $variation->id,
                'product_id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'sku' => $variation->sku,
                'image' => optional($product->productImages->first())->show_image ?? 'https://placehold.co/400x400?text=No+Image',
                'quantity' => $quantity,
                'price' => $variation->sell_price,
                'unit' => optional($product->unit)->name ?? '',
                'variation_item' => $variationAttributes
            ];
        }
        $request->session()->put('cart', $cart);
        return response()->json([
            'status' => 200,
            'message' => 'Product added to cart',
            'cart_count' => count($cart),
            'facebook_event' => [
                'content_name' => $product->name,
                'content_ids' => [(string) $variation->id],
                'content_type' => 'product',
                'contents' => [[
                    'id' => (string) $variation->id,
                    'quantity' => (int) $quantity,
                    'item_price' => (float) $variation->sell_price,
                ]],
                'currency' => 'BDT',
                'value' => round((float) $variation->sell_price * (int) $quantity, 2),
            ],
        ]);
    }

    // Additional useful methods:

    public function update(Request $request) {
        $request->validate([
            'id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = $request->session()->get('cart', []);
        $productId = $request->id;

        if (array_key_exists($productId, $cart)) {
            $cart[$productId]['quantity'] = $request->quantity;
            $request->session()->put('cart', $cart);

            return response()->json([
                'status' => 200,
                'message' => 'Cart updated successfully'
            ]);
        }

        return response()->json([
            'status' => 404,
            'message' => 'Product not found in cart'
        ], 404);
    }

    public function destroy(Request $request) {
        $cart = session()->get('cart', []);
        if (array_key_exists($request->id, $cart)) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
            return response()->json([
                'status' => 200,
                'message' => 'Product removed from cart',
                'cart_count' => count($cart)
            ]);
        }

        return response()->json([
            'status' => 404,
            'message' => 'Product not found in cart'
        ], 404);
    }

    public function clear(Request $request) {
        $request->session()->forget('cart');
        
        return response()->json([
            'status' => 200,
            'message' => 'Cart cleared successfully',
            'cart_count' => 0
        ]);
    }

    // Helper method to get cart totals
    public function getCartSummary(Request $request) {
        $cart = $request->session()->get('cart', []);
        $total = 0;
        $count = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }

        return response()->json([
            'status' => 200,
            'total' => $total,
            'item_count' => $count,
            'unique_items' => count($cart)
        ]);
    }
}
