<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messages = ContactUs::all();
        return view('dashboard.contacts.index',['messages' => $messages]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        ContactUs::create( $request->all());

        return redirect()->back()->with('success', 'Message sent successfully!'); 

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function change_status($id){
        
        $contact = ContactUs::find($id);

        if($contact->status == 1 ){
            $contact->status = 0;
            $message = " Message of $contact->full_name un readen successfully ";
        }else{
            $contact->status = 1;
            $message = " Message of $contact->full_name was readen successfully ";
        }

        $contact->save();
      
        return redirect()->route('contacts.index')->with('success', $message); 

        
    }
}
