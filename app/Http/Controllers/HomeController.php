<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPackages = Package::with(['vendor', 'category'])
            ->where('status', 'active')
            ->where('featured', true)
            ->limit(3)
            ->get();
            
        // If there are no featured packages, just get the top 3
        if ($featuredPackages->isEmpty()) {
            $featuredPackages = Package::with(['vendor', 'category'])
                ->where('status', 'active')
                ->limit(3)
                ->get();
        }
            
        return view('beranda.index', compact('featuredPackages'));
    }
}
