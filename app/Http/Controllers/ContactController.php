<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use App\Models\ContactUs;
use App\Models\SiteConfig;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    
    public function index(){

        $setting = SiteConfig::find(1);

        return view('contact',compact('setting'));
    }


    public function store(Request $request)
    {

        $validation = $request->validate([
            'full_name' =>  'required|string|max:20',
            'email'     =>  'required|email',
            'subject'   =>  'required|string|max:40',
            'message'   =>  'required|string'
        ]);
    
        $contact = ContactUs::create( $request->all());
        $user = User::find(1);
        $admin_mail = $user->email;

        $data = [
            'id'        =>  $contact['id'],
            'full_name' =>  $contact['full_name'],
            'email'     =>  $contact['email'],
            'subject'   =>  $contact['subject'],
            'message'   =>  $contact['message'],
            'status'    =>  'un readen'
        ];
        
        Mail::to($admin_mail)->send(new ContactMessageMail($data));

        return redirect()->back()->with('success', 'Message sent successfully!'); 

    }

    
}
