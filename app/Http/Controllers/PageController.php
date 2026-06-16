<?php

namespace App\Http\Controllers;
class PageController extends Controller
{
    public function show($slug)
    {
        $allowedPages = ['blog', 'delivery-and-payment'];
        if (!in_array($slug, $allowedPages)) {
            abort(404);
        }
        return view("pages.{$slug}");

    }

}