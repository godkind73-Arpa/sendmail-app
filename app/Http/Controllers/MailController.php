<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\CustomWelcomeMail;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    
    public function showForm() 
    {
        return view('emails.mail_form');
    }


    public function sendEmail(Request $request) 
    {
     
        $request->validate([
            'recipient_name' => 'required',
            'recipient_email' => 'required|email',
            'message_text' => 'required'
        ]);

        $details = [
            'name' => $request->recipient_name,
            'body' => $request->message_text
        ];

        try {
           
            Mail::to($request->recipient_email)->send(new CustomWelcomeMail($details));
            return back()->with('success', 'Success! Your email has been sent successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong.: ' . $e->getMessage());
        }
    }

   
    public function sendEmailApi(Request $request) 
    {
      
        $request->validate([
            'recipient_name' => 'required',
            'recipient_email' => 'required|email',
            'message_text' => 'required'
        ]);

        $details = [
            'name' => $request->recipient_name,
            'body' => $request->message_text
        ];

        try {
          
            Mail::to($request->recipient_email)->send(new CustomWelcomeMail($details));
            return response()->json(['message' => 'Email was sent successfully!.'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }
}