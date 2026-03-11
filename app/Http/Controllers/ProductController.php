<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Helpers\CartHelper;
use App\Helpers\ImageValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Home page - product listing with search and category filter
     */
    public function index(Request $request)
    {
        $categoryId = $request->input('category', 0);
        $search = $request->input('search', '');

        $categories = Category::orderBy('name')->get();

        $query = Product::with(['category', 'seller'])
            ->where('is_active', 1);

        if ($categoryId > 0) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->orderByDesc('created_at')->get();

        return view('products.index', compact('products', 'categories', 'categoryId', 'search'));
    }

    /**
     * Product detail page
     */
    public function show(int $id)
    {
        $product = Product::with(['category', 'seller'])
            ->where('is_active', 1)
            ->findOrFail($id);

        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', 1)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'related'));
    }

    /**
     * Show add product form
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    /**
     * Store new product
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'image' => 'required|file',
        ]);

        // Validate image by content
        $validation = ImageValidator::validate($request->file('image'));
        if (!$validation['success']) {
            return back()->withInput()->with('error', 'Image Upload Failed: ' . $validation['error']);
        }

        $imageFilename = ImageValidator::store($request->file('image'));

        Product::create([
            'seller_id' => Auth::id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageFilename,
            'stock' => $request->stock,
            'is_active' => 1,
        ]);

        return back()->with('success', 'Product added successfully!');
    }

    /**
     * Show edit product form
     */
    public function edit(int $id)
    {
        $product = Product::where('id', $id)
            ->where(function ($q) {
                $q->where('seller_id', Auth::id());
                if (Auth::user()->isAdmin()) {
                    $q->orWhereNotNull('id');
                }
            })->firstOrFail();

        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update product
     */
    public function update(Request $request, int $id)
    {
        $product = Product::where('id', $id)
            ->where(function ($q) {
                $q->where('seller_id', Auth::id());
                if (Auth::user()->isAdmin()) {
                    $q->orWhereNotNull('id');
                }
            })->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
        ]);

        $imageFilename = $product->image;

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $validation = ImageValidator::validate($request->file('image'));
            if (!$validation['success']) {
                return back()->withInput()->with('error', $validation['error']);
            }
            ImageValidator::delete($product->image);
            $imageFilename = ImageValidator::store($request->file('image'));
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageFilename,
            'stock' => $request->stock,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('my-products')->with('success', 'Product updated successfully!');
    }

    /**
     * Delete product
     */
    public function destroy(int $id)
    {
        $product = Product::where('id', $id)
            ->where(function ($q) {
                $q->where('seller_id', Auth::id());
                if (Auth::user()->isAdmin()) {
                    $q->orWhereNotNull('id');
                }
            })->firstOrFail();

        ImageValidator::delete($product->image);
        $product->delete();

        return redirect()->route('my-products')->with('success', 'Product deleted successfully!');
    }

    /**
     * My products dashboard
     */
    public function myProducts()
    {
        $products = Product::with('category')
            ->withCount(['orderItems as sales_count'])
            ->where('seller_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('products.my_products', compact('products'));
    }
}
