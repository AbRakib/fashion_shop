<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Products\Product;
use App\Models\Sales\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function store(Request $request)
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json([
                'status' => 401,
                'message' => 'Please login or register first.',
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $customer = Auth::guard('customer')->user();
        $product = Product::where('id', $request->product_id)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('deleted', Product::DELETED_NO)
            ->first();

        if (!$product) {
            return response()->json([
                'status' => 404,
                'message' => 'Product not found.',
            ], 404);
        }

        $existingWishlist = Wishlist::where('customer_id', $customer->id)
            ->where('product_id', $product->id)
            ->where('deleted', Wishlist::DELETED_NO)
            ->first();

        if ($existingWishlist) {
            return response()->json([
                'status' => 200,
                'message' => 'Product is already in your wishlist.',
                'wishlist_id' => $existingWishlist->id,
            ]);
        }

        $wishlist = new Wishlist();
        $wishlist->customer_id = $customer->id;
        $wishlist->product_id = $product->id;
        $wishlist->status = Wishlist::STATUS_ACTIVE;
        $wishlist->created_at = now();
        $wishlist->save();

        return response()->json([
            'status' => 200,
            'message' => 'Product added to wishlist successfully.',
            'wishlist_id' => $wishlist->id,
        ]);
    }

    public function destroy(Request $request)
    {
        if (!Auth::guard('customer')->check()) {
            return response()->json([
                'status' => 401,
                'message' => 'Please login first.',
            ], 401);
        }

        $request->validate([
            'wishlist_id' => 'required|integer',
        ]);

        $wishlist = Wishlist::where('id', $request->wishlist_id)
            ->where('customer_id', Auth::guard('customer')->id())
            ->where('deleted', Wishlist::DELETED_NO)
            ->first();

        if (!$wishlist) {
            return response()->json([
                'status' => 404,
                'message' => 'Wishlist item not found.',
            ], 404);
        }

        $wishlist->deleted = Wishlist::DELETED_YES;
        $wishlist->deleted_at = now();
        $wishlist->save();

        return response()->json([
            'status' => 200,
            'message' => 'Product removed from wishlist successfully.',
        ]);
    }
}
