<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
   public function send(Request $request)
    {
        // تحقق من البيانات
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // نص الرسالة الذي سيتم إرساله
        $text = "Subject: " . $request->subject . "\n\n" .
                "Email: " . $request->email . "\n" .
                 "Name: " . $request->name . "\n" .
                "Message:\n" . $request->message;

        // ارسال البريد كنص خام
        Mail::raw($text, function($mail) use ($request) {
            $mail->from('fatimalkhl33@gmail.com', 'Your Website Resume'); // بريدك الرسمي
            $mail->to('fatimalkhl33@gmail.com')                        // البريد الذي تريد استقبال الرسائل عليه
                 ->replyTo($request->email, $request->name)            // تقدر ترد عليه
                 ->subject($request->subject);
        });

        return back()->with('success', 'Your message has been sent. Thank you!');
    }
}
