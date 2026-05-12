<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function store(Request $request)
    {
        return Trajet::create([
            'user_id'=>auth()->id(),
            'depart'=>$request->depart,
            'destination'=>$request->destination,
            'trajet_data'=>json_encode($request->trajet_data)
        ]);
    }

    public function index()
    {
        return auth()->user()->trajets;
    }
}