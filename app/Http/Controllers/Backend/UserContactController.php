<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class UserContactController extends Controller
{
    public function index()
    {
         $contacts = ContactUs::latest()->paginate(10);
        return view('backend.layouts.user_contact.index',compact('contacts'));
    }
}
