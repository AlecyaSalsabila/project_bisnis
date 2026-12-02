<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\ServicePackage;
use App\Models\Faq;
class SiteController extends Controller
{
   public function home()
{
    $featured = Portfolio::where('is_featured', true)
        ->latest()
        ->take(4)
        ->get();

    $packages = ServicePackage::take(3)->get();

    return view('pages.home', compact('featured', 'packages'));
}

public function portfolio()
{
    $items = Portfolio::where('is_featured', 0)
        ->orderBy('id', 'asc')
        ->get();

    return view('pages.portfolio', compact('items'));
}

    public function services()
{
    $packages = ServicePackage::all();

    return view('pages.services', compact('packages'));
}

    public function about()
    {
        $faqs = Faq::orderBy('sort_order')->get();

        return view('pages.about', compact('faqs'));
    }
}