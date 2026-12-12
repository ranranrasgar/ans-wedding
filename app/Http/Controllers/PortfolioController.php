<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioMedia;
use Illuminate\Http\Request;

/** Portofolio = pernikahan nyata yang diunggah vendor; Inspirasi = galeri fotonya. */
class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $style = $request->string('gaya')->trim()->value() ?: null;

        $portfolios = $this->activePortfolios()
            ->with('vendor')
            ->when($style, fn ($q) => $q->where('wedding_style', $style))
            ->orderByDesc('is_featured')
            ->orderByDesc('wedding_date')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('portofolio.index', [
            'portfolios' => $portfolios,
            'styles' => $this->styles(),
            'style' => $style,
        ]);
    }

    public function show(string $slug)
    {
        $portfolio = $this->activePortfolios()
            ->with(['vendor', 'media', 'services.vendor', 'services.category'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Vendor pemilik portofolio + vendor dari layanan yang terlibat, tanpa duplikat.
        $vendors = collect([$portfolio->vendor])
            ->merge($portfolio->services->pluck('vendor'))
            ->filter()
            ->unique('id')
            ->values();

        $related = $this->activePortfolios()
            ->where('id', '!=', $portfolio->id)
            ->where(fn ($q) => $q->where('vendor_id', $portfolio->vendor_id)
                ->when($portfolio->wedding_style, fn ($w) => $w->orWhere('wedding_style', $portfolio->wedding_style)))
            ->latest()
            ->limit(3)
            ->get();

        return view('portofolio.detail', compact('portfolio', 'vendors', 'related'));
    }

    public function inspiration(Request $request)
    {
        $style = $request->string('gaya')->trim()->value() ?: null;

        $media = PortfolioMedia::with('portfolio.vendor')
            ->where('media_type', 'image')
            ->whereHas('portfolio', fn ($q) => $q->where('status', 'active')
                ->whereHas('vendor', fn ($v) => $v->where('status', 'active'))
                ->when($style, fn ($w) => $w->where('wedding_style', $style)))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('inspirasi.index', [
            'media' => $media,
            'styles' => $this->styles(),
            'style' => $style,
        ]);
    }

    private function activePortfolios()
    {
        return Portfolio::where('status', 'active')
            ->whereHas('vendor', fn ($q) => $q->where('status', 'active'));
    }

    private function styles()
    {
        return Portfolio::where('status', 'active')
            ->whereNotNull('wedding_style')->where('wedding_style', '!=', '')
            ->distinct()->orderBy('wedding_style')->pluck('wedding_style');
    }
}
