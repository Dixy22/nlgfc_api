<?php

namespace App\Services;

use App\Models\Newsletter;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Mail;

class NewsletterService
{
    public function send(Newsletter $newsletter)
    {
        $subscribers = NewsletterSubscriber::where('confirmed', true)->get();

        foreach ($subscribers as $subscriber) {

            Mail::raw(
                "A new newsletter is available: ".$newsletter->title,
                function ($mail) use ($subscriber, $newsletter) {

                    $mail->to($subscriber->email)
                        ->subject($newsletter->title)
                        ->attach(storage_path('app/public/'.$newsletter->pdf_path));
                }
            );
        }
    }
}