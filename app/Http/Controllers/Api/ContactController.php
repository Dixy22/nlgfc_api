<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Handle contact form submission
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function submit(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:5000',
            'g-recaptcha-response' => 'required|string',
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'message.required' => 'Message is required.',
            'g-recaptcha-response.required' => 'Please complete the CAPTCHA verification.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify reCAPTCHA (optional - you can add server-side verification here)
        // For now, we'll trust the client-side verification

        try {
            // Send email
            Mail::to('precioumnn@gmail.com')->send(
                new ContactFormMail(
                    $request->name,
                    $request->email,
                    $request->message
                )
            );

            return response()->json([
                'success' => true,
                'message' => 'Thank you for contacting us! Your message has been sent successfully.'
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Contact form submission error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Sorry, there was an error sending your message. Please try again later.'
            ], 500);
        }
    }
}

