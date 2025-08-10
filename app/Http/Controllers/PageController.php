<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;

class PageController extends Controller
{
    /**
     * Show the home page.
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * Show the about page.
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        $content = SiteSetting::getValue('about_content', '');
        return view('pages.about', compact('content'));
    }

    /**
     * Show the products page.
     *
     * @return \Illuminate\View\View
     */
    public function products()
    {
        return view('pages.products');
    }

    /**
     * Show the product detail page.
     *
     * @return \Illuminate\View\View
     */
    public function productDetail()
    {
        return view('pages.product-detail');
    }

    /**
     * Show the process page.
     *
     * @return \Illuminate\View\View
     */
    public function process()
    {
        $content = SiteSetting::getValue('process_content', '');
        return view('pages.process', compact('content'));
    }

    /**
     * Show the gallery page.
     *
     * @return \Illuminate\View\View
     */
    public function gallery()
    {
        return view('pages.gallery');
    }

    /**
     * Show the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('pages.contact');
    }
}