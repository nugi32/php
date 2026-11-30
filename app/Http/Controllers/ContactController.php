<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function store(Request $request) {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
        ]);
        Contact::create($validate);

        return redirect('/')->with('success');
    }

public function index()
{
    $contacts = Contact::all();

    return Inertia::render('main', [
        'contacts' => $contacts,
    ]);
}
}
