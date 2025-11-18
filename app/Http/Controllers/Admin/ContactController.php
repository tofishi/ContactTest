<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;


class ContactController extends Controller
{



    public function contacts()
    {

   
        return view('admin.contacts.index');
    }


    
}
