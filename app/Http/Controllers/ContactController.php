<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    
public function contact()
{
    return view('user.contact');

}

public function store(Request $request){





    $contact = new Contact();

    $contact->name = $request->name;
    $contact->email = $request->email;
    $contact->messages = $request->message;


    $contact->save();
return redirect()->back()->with('success', 'Thank you for contacting us!');
}

}
