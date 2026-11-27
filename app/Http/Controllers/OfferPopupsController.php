<?php

namespace App\Http\Controllers;

class OfferPopupsController extends Controller
{   

    public function __construct()
    {
        $this->middleware('auth');
    }
    
    // LIST PAGE
    public function index($id = '')
    {
        return view("offer_popups.index")->with('id', $id);        
    }

    // EDIT PAGE
    public function edit($id)
    {
        return view('offer_popups.edit')->with('id', $id);
    }

    // CREATE PAGE
    public function create($id = '')
    {
        return view('offer_popups.create')->with('id', $id);
    }

}