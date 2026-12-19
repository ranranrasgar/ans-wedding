<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Vendor;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPackages = Package::with(['vendor', 'category'])
            ->where('status', 'active')
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->whereNotNull('cover_url')
            ->where('cover_url', '!=', '')
            ->where('featured', true)
            ->limit(3)
            ->get();
            
        // If there are no featured packages, just get the top 3
        if ($featuredPackages->isEmpty()) {
            $featuredPackages = Package::with(['vendor', 'category'])
                ->where('status', 'active')
                ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
                ->whereNotNull('cover_url')
                ->where('cover_url', '!=', '')
                ->limit(3)
                ->get();
        }
            
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->withCount(['services' => fn ($s) => $s->where('status', 'active')
                ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
                ->whereHas('media', fn ($m) => $m->whereNotNull('url')->where('url', '!=', ''))])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredVendors = Vendor::where('status', 'active')
            ->where('verification_status', 'verified')
            ->orderByDesc('average_rating')
            ->orderByDesc('total_reviews')
            ->limit(4)
            ->get();

        $featuredPortfolios = Portfolio::with('vendor')
            ->where('status', 'active')
            ->where('is_featured', true)
            ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
            ->latest('wedding_date')
            ->limit(3)
            ->get();

        return view('beranda.index', compact('featuredPackages', 'categories', 'featuredVendors', 'featuredPortfolios'));
    }
}
