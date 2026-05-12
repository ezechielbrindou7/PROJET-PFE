<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        return Zone::all();
    }

    public function store(Request $request)
    {
        return Zone::create($request->all());
    }

    public function show($id)
    {
        return Zone::findOrFail($id);
    }

    public function update(Request $request,$id)
    {
        $zone = Zone::findOrFail($id);

        $zone->update($request->all());

        return $zone;
    }

    public function destroy($id)
    {
        Zone::destroy($id);

        return response()->json([
            'message'=>'Zone deleted'
        ]);
    }
}