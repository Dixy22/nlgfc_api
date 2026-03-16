<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Newsletter;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    // Show newsletter admin page
    public function index()
    {
        $newsletters = Newsletter::latest()->get();
        return view('admin.newsletters.index', compact('newsletters'));
    }

    // Upload newsletter PDF
    public function store(Request $request)
    {
    $path = $request->file('filename')->store('newsletters', 'public');

    Newsletter::create([
        'title' => $request->title,
        'filename' => $path
    ]);

    return redirect()->back();
    }

    // Send newsletter to all subscribers
    public function send($id)
    {
        $newsletter = Newsletter::findOrFail($id);
        $subscribers = NewsletterSubscriber::all();

        foreach ($subscribers as $subscriber) {
            Mail::raw("Please find the newsletter attached.", function ($message) use ($subscriber, $newsletter) {
                $message->to($subscriber->email)
                        ->subject('NLGFC Newsletter')
                        ->attach(storage_path('app/' . $newsletter->pdf_path));
            });
        }

        return back()->with('success', 'Newsletter sent to all subscribers!');
    }
}