<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return back()->with('success', 'Thank you. Your message has been sent.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data + ['ip_address' => $request->ip()]);

        $to = Setting::getValue('email');
        if ($to) {
            try {
                Mail::raw($data['message']."\n\nFrom: {$data['name']} <{$data['email']}>", function ($message) use ($data, $to) {
                    $message->to($to)
                        ->replyTo($data['email'], $data['name'])
                        ->subject('Portfolio contact: '.$data['subject']);
                });
            } catch (\Throwable $exception) {
                Log::warning('Contact message stored but email delivery failed.', ['error' => $exception->getMessage()]);
            }
        }

        return back()->with('success', 'Thank you. Your message has been sent.');
    }
}
