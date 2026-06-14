<?php


namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\PlanLimitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin,owner'])->except(['index', 'search']);
    }

    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'nullable|string|max:100',
            'category_id'        => 'nullable|exists:categories,id',
            'quantity_available' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1',
            'size'               => 'nullable|string|max:50',
            'price'              => 'required|numeric|min:0',
            'cost_price'         => 'nullable|numeric|min:0',
            'tax_rate'           => 'nullable|numeric|min:0|max:100',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if (app(PlanLimitService::class)->productsReached()) {
            $limit = app(PlanLimitService::class)->productLimit();
            return back()->withInput()->with('error', "Your plan allows a maximum of {$limit} products. Upgrade to Pro for unlimited.");
        }

        $data = $request->only([
            'name', 'sku', 'category_id', 'quantity_available', 'low_stock_threshold',
            'size', 'price', 'cost_price', 'tax_rate',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        }

        $product = Product::create($data);
        $product->checkLowStock();

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'nullable|string|max:100',
            'category_id'        => 'nullable|exists:categories,id',
            'quantity_available' => 'required|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:1',
            'size'               => 'nullable|string|max:50',
            'price'              => 'required|numeric|min:0',
            'cost_price'         => 'nullable|numeric|min:0',
            'tax_rate'           => 'nullable|numeric|min:0|max:100',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only([
            'name', 'sku', 'category_id', 'quantity_available', 'low_stock_threshold',
            'size', 'price', 'cost_price', 'tax_rate',
        ]);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        }

        $product->update($data);
        $product->checkLowStock();

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    public function search(Request $request)
    {
        $query = $request->query('q');
        $products = Product::where('name', 'like', "%{$query}%")->get(['id', 'name', 'price']);
        return response()->json($products);
    }
}