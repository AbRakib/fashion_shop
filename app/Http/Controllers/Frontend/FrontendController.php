<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Products\Brand;
use App\Models\Products\Category;
use App\Models\Products\Product;
use App\Models\Products\SubCategory;
use App\Models\Order\Order;
use App\Models\Sales\Wishlist;
use App\Models\Settings\DeliveryCharge;
use App\Models\Settings\PaymentMethod;
use App\Models\Settings\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller {
    public function index() {
        $sliders = Slider::where('deleted', Slider::DELETED_NO)
            ->where('status', Slider::STATUS_ACTIVE)
            ->get();

        $categories = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->get();

        $subCategories = SubCategory::where('deleted', Category::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->take(16)
            ->get();

        $homeCategorySections = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->whereHas('products', function ($query) {
                $query->where('status', Product::STATUS_ACTIVE)
                    ->where('is_published', Product::IS_PUBLISHED_YES);
            })
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                $category->latestProducts = Product::with('productImages')
                    ->where('deleted', Product::DELETED_NO)
                    ->where('status', Product::STATUS_ACTIVE)
                    ->where('is_published', Product::IS_PUBLISHED_YES)
                    ->where('product_category_id', $category->id)
                    ->latest('created_at')
                    ->take(12)
                    ->get();

                return $category;
            })
            ->filter(function ($category) {
                return $category->latestProducts->isNotEmpty();
            })
            ->values();

        $bestSellers = Product::where('deleted', Category::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->where('is_best_sell', Product::IS_BEST_SELL_YES)
            ->where('is_published', Product::IS_PUBLISHED_YES)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        $featured = Product::where('deleted', Category::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->where('is_featured', Product::IS_FEATURED_YES)
            ->where('is_published', Product::IS_PUBLISHED_YES)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('home', compact('categories', 'subCategories', 'homeCategorySections', 'bestSellers', 'featured', 'sliders'));
    }

    public function shop() {
        $categories = Category::where('deleted', Category::DELETED_NO)
            ->where('status', Category::STATUS_ACTIVE)
            ->get();
        $brands = Brand::where('deleted', Brand::DELETED_NO)
            ->where('status', Brand::STATUS_ACTIVE)
            ->get();
        $maxShopPrice = (float) Product::where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('is_published', Product::IS_PUBLISHED_YES)
            ->max('sell_price');

        $products = $this->shopProductsQuery(request())
            ->paginate(16);

        return view('pages.shop', compact('products', 'categories', 'brands', 'maxShopPrice'));
    }

    public function shopData(Request $request) {
        $products = $this->shopProductsQuery($request)
            ->paginate(16)
            ->appends($request->query());

        $view = view('pages.render._shop')->with(['products' => $products])->render();
        return response()->json([
            'status' => 200,
            'view'   => $view,
        ]);
    }

    public function homeProductsData(Request $request) {
        $limit = 20;
        $offset = max((int) $request->query('offset', 20), 0);
        $productsQuery = $this->publishedProductsQuery();
        $products = (clone $productsQuery)
            ->skip($offset)
            ->take($limit)
            ->get();
        $view = view('partials.render._products')->with(['products' => $products])->render();

        return response()->json([
            'status'      => 200,
            'view'        => $view,
            'count'       => $products->count(),
            'next_offset' => $offset + $products->count(),
            'has_more'    => $productsQuery->count() > ($offset + $products->count()),
        ]);
    }

    public function collections() {
        return view('pages.collections');
    }

    public function details($slug) {
        $product = Product::with([
            'category',
            'productImages',
            'variations.details.variationTemplate',
            'variations.details.variationTemplateValue',
        ])->where('slug', $slug)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('deleted', Product::DELETED_NO)
            ->first();
        $products = Product::where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->latest()
            ->get();
        return view('pages.details', compact('product', 'products'));
    }

    public function checkout() {
        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('frontend.shop');
        }

        $customer = Auth::guard('customer')->user();

        $delivery_charges = DeliveryCharge::where('status', DeliveryCharge::STATUS_ACTIVE)
            ->where('deleted', DeliveryCharge::DELETED_NO)
            ->get();

        $payment_methods = PaymentMethod::where('status', PaymentMethod::STATUS_ACTIVE)
            ->where('deleted', PaymentMethod::DELETED_NO)
            ->get();

        return view('pages.checkout', compact('delivery_charges', 'payment_methods', 'customer'));
    }

    public function about() {
        return view('pages.about');
    }

    public function contact() {
        return view('pages.contact');
    }
    public function account() {
        if (! Auth::guard('customer')->check()) {
            return redirect()->back();
        }

        $customer = Auth::guard('customer')->user();
        $orders = Order::with('orderItems.product')
            ->where('customer_id', $customer->id)
            ->where('deleted', Order::DELETED_NO)
            ->where('status', Order::STATUS_ACTIVE)
            ->latest('id')
            ->get();

        $wishlistCount = Wishlist::where('customer_id', $customer->id)
            ->where('deleted', Wishlist::DELETED_NO)
            ->where('status', Wishlist::STATUS_ACTIVE)
            ->count();

        return view('pages.account', compact('customer', 'orders', 'wishlistCount'))
            ->with('message', 'Login successful.');
    }

    public function conditions() {
        return view('pages.conditions');
    }

    public function wishlist() {
        if (! Auth::guard('customer')->check()) {
            return redirect()->route('frontend.home');
        }

        $customer = Auth::guard('customer')->user();
        $wishlistItems = Wishlist::with(['product.productImages'])
            ->where('customer_id', $customer->id)
            ->where('status', Wishlist::STATUS_ACTIVE)
            ->where('deleted', Wishlist::DELETED_NO)
            ->latest('id')
            ->get();

        $wishlistProducts = $wishlistItems
            ->pluck('product')
            ->filter()
            ->values();

        $wishlistProductIds = $wishlistProducts->pluck('id')->filter()->all();
        $recommendedProducts = Product::with('productImages')
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->when(!empty($wishlistProductIds), function ($query) use ($wishlistProductIds) {
                $query->whereNotIn('id', $wishlistProductIds);
            })
            ->latest()
            ->take(4)
            ->get();

        $wishlistCount = $wishlistProducts->count();
        $wishlistTotalValue = $wishlistProducts->sum(function ($product) {
            return (float) ($product->sell_price ?? 0);
        });

        return view('pages.wishlist', compact(
            'wishlistItems',
            'wishlistProducts',
            'recommendedProducts',
            'wishlistCount',
            'wishlistTotalValue'
        ));
    }

    private function publishedProductsQuery() {
        return Product::with('productImages')
            ->where('deleted', Category::DELETED_NO)
            ->where('status', SubCategory::STATUS_ACTIVE)
            ->where('is_published', Product::IS_PUBLISHED_YES)
            ->orderBy('created_at', 'desc');
    }

    private function shopProductsQuery(Request $request) {
        $query = Product::with(['productImages', 'category'])
            ->where('deleted', Product::DELETED_NO)
            ->where('status', Product::STATUS_ACTIVE)
            ->where('is_published', Product::IS_PUBLISHED_YES);

        if ($request->filled('category_id')) {
            $query->where('product_category_id', $request->category_id);
        }

        if ($request->filled('sub_category_id')) {
            $query->where('product_sub_category_id', $request->sub_category_id);
        }

        if ($request->filled('max_amount') && is_numeric($request->max_amount)) {
            $query->where('sell_price', '<=', (float) $request->max_amount);
        }

        if ($request->sort === 'price_low_to_high') {
            $query->orderBy('sell_price', 'asc');
        } elseif ($request->sort === 'price_high_to_low') {
            $query->orderBy('sell_price', 'desc');
        } else {
            $query->latest('created_at');
        }

        return $query;
    }
}
