<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class CatalogController extends Controller
{
    public function packages()
    {
        $packages = Package::with(['vendor', 'category'])->where('status', 'active')->get();
        return view('paket.index', compact('packages'));
    }

    public function packageDetail($slug)
    {
        $package = Package::with(['vendor', 'category', 'items.service.media'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('paket.detail', compact('package'));
    }

    public function vendorDetail($slug)
    {
        $vendor = \App\Models\Vendor::with(['services', 'packages', 'portfolios'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('vendor.detail', compact('vendor'));
    }
}
