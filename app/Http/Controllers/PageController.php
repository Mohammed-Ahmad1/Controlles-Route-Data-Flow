<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $title = 'home page';
        $message = 'Welcome to Laravel Controllers';
        return view('home', compact('title', 'message'));
    }

    public function about()
    {
        $title = "About Page";
        $message = "This page talks about our website";
        return view('about', compact('title', 'message'));
    }

    public function contact()
    {
        $title = 'contact page';
        $message = 'you can contact us any time';
        return view('contact', compact('title', 'message'));
    }

    public function user($name)
    {
        return view('user', ['username' => $name]);
    }
//*****************************************************************************
    public function product()
    {
        $products = [
            ['name' => 'Laptop', 'price' => 800],
            ['name' => 'Phone', 'price' => 500],
        ];
        return view('product', compact('products'));
    }

    public function productDetails($name)
    {
        $products = [
            ['name' => 'Laptop', 'price' => 800],
            ['name' => 'Phone', 'price' => 500],
        ];
        // $product = null;
        foreach ($products as $item) {
            if ($item['name'] === $name) {
                $product = $item;
                break;
            }
        }
        return view('productDetails', compact('product'));
    }

}
//*****************************************************************************
