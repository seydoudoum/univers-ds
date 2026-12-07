<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StorefrontController extends Controller
{
    public function home()
    {
        // Catégories populaires (avec cache)
        $categories = Cache::remember('home_categories', 3600, function () {
            return Category::where('is_popular', true)->take(6)->get();
        });

        // Nouveautés (avec cache)
        $products = Cache::remember('home_products', 3600, function () {
            return Product::latest()->take(4)->get();
        });

        // Meilleures ventes (avec cache)
        $popularProducts = Cache::remember('home_popular', 3600, function () {
            return Product::orderBy('sales_count', 'desc')->take(4)->get();
        });

        // Produits en promotion (avec cache)
        $promoProducts = Cache::remember('home_promos', 3600, function () {
            return Product::where('is_promo', true)->whereNotNull('promo_price')->take(8)->get();
        });

        // Slides du carrousel (SANS CACHE pour éviter les erreurs)
        $slides = Slide::orderBy('order')->get();

        return view('store.home', compact('categories', 'products', 'popularProducts', 'promoProducts', 'slides'));
    }

    public function products(Request $request)
    {
        $categories = Cache::remember('all_categories', 3600, function () {
            return Category::all();
        });
        
        $query = Product::query();

        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'name_asc': $query->orderBy('name', 'asc'); break;
            case 'sales': $query->orderBy('sales_count', 'desc'); break;
            default: $query->latest(); break;
        }

        $products = $query->paginate(12)->withQueryString();

        return view('store.products', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('images');
        
        $relatedProducts = Cache::remember('related_products_' . $product->id, 3600, function () use ($product) {
            return Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->take(4)
                ->get();
        });

        return view('store.show', compact('product', 'relatedProducts'));
    }
}