<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\BusinessIdea;
use App\Models\BusinessIdeas;
use App\Models\BusinessNews;
use App\Models\Resource;
use Illuminate\Support\Facades\Session as LaravelSession;

class PaymentController extends Controller
{
    public function payForDocument($id)
    {
        $businessIdea = BusinessIdeas::findOrFail($id);

        if ($businessIdea->payment_type !== 'Paid') {
            return redirect()->back()->with('error', 'This document is free.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Download Document',
                    ],
                    'unit_amount' => $businessIdea->price * 100, // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', $businessIdea->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url()->previous(),
        ]);

        return redirect($checkout_session->url);
    }

    public function payForDocumentBusinessNews($id)
    {
        $businessNews = BusinessNews::findOrFail($id);

        if ($businessNews->payment_type !== 'Paid') {
            return redirect()->back()->with('error', 'This document is free.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Download Document',
                    ],
                    'unit_amount' => $businessNews->price * 100, // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success.business.news', $businessNews->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url()->previous(),
        ]);

        return redirect($checkout_session->url);
    }

    public function payForDocumentResources($id)
    {
        $resources = Resource::findOrFail($id);

        if ($resources->payment_type !== 'Paid') {
            return redirect()->back()->with('error', 'This document is free.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Download Document',
                    ],
                    'unit_amount' => $resources->price * 100, // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success', $resources->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url()->previous(),
        ]);

        return redirect($checkout_session->url);
    }

    public function payForBooks($id)
    {
        $resources = Book::findOrFail($id);

        if ($resources->payment_type !== 'Paid') {
            return redirect()->back()->with('error', 'This document is free.');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Download Document',
                    ],
                    'unit_amount' => $resources->price * 100, // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success.books', $resources->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url()->previous(),
        ]);

        return redirect($checkout_session->url);
    }

    public function paymentSuccess(Request $request, $id)
    {
        $businessIdea = BusinessIdeas::findOrFail($id);

        // Store session for persistent download access
        session()->put('payment_success_' . $id, true);

        return redirect()->back()->with('success', 'Payment successful. You can now download the document.');
    }

    public function paymentSuccessBusinessNews(Request $request, $id)
    {
        $businessNews = BusinessNews::findOrFail($id);

        // Store session for persistent download access
        session()->put('payment_success_' . $id, true);

        return redirect()->back()->with('success', 'Payment successful. You can now download the document.');
    }

    public function paymentSuccessResources(Request $request, $id)
    {
        $resource = Resource::findOrFail($id);

        // Store session for persistent download access
        session()->put('payment_success_' . $id, true);

        return redirect()->back()->with('success', 'Payment successful. You can now download the document.');
    }

    public function paymentSuccessBooks(Request $request, $id)
    {
        $resource = Book::findOrFail($id);

        // Store session for persistent download access
        session()->put('book_payment_success_' . $id, true);

        return redirect()->back()->with('success', 'Payment successful. You can now download the document.');
    }
}
