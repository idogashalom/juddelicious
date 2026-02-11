<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

use App\Models\Product;

class PageController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::where('status', 'active')->latest()->take(3)->get();
        return view('pages.home', compact('featuredProducts'));
    }

    public function menu(Request $request)
    {
        $category = $request->query('category');
        
        $query = Product::where('status', 'active');

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        $products = $query->latest()->paginate(9);
        $categories = Product::where('status', 'active')->distinct()->pluck('category');

        return view('pages.menu', compact('products', 'categories', 'category'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle the contact form submission.
     */
    public function sendContactForm(Request $request)
    {
        // 1. Validate the form inputs
        $validatedData = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // 2. Send the email using the Mail facade
            // Recipient is MAIL_FROM_ADDRESS from .env
            Mail::to(config('mail.from.address'))->send(new ContactMail($validatedData));

            // 3. Redirect back with a success message
            return back()->with('success', 'Thank you for your message! We will get back to you shortly.');
        } catch (\Exception $e) {
            // 4. Handle failure with an error message
            return back()->withInput()->with('error', 'Sorry, something went wrong while sending your message. Please try again later.');
        }
    }

    public function success()
    {
        $order = null;
        if (session('order_id')) {
            $order = \App\Models\Order::find(session('order_id'));
        }
        return view('pages.success', compact('order'));
    }

    public function trackOrder()
    {
        return view('pages.track-order');
    }

    public function productDetails($id)
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();
            
        return view('pages.product-details', compact('product', 'relatedProducts'));
    }
}
