<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter_subscribers,email'
        ]);

        $subscriber = NewsletterSubscriber::create([
            'email' => $request->email,
            'confirmed' => false,
            'unsubscribe_token' => Str::random(32),
        ]);

        Mail::raw(
            'Thank you for subscribing to NLGFC updates.',
            function ($message) use ($subscriber) {
                $message->to($subscriber->email)
                        ->subject('NLGFC Newsletter Subscription');
            }
        );

        return response()->json([
            'message' => 'Subscription successful. Please check your email.'
        ]);
    }
}