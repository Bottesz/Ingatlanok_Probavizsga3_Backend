<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIngatlanoksRequest;
use App\Http\Requests\UpdateIngatlanoksRequest;
use App\Models\Ingatlanoks;

class IngatlanoksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ingatlanok=Ingatlanoks::with('kategorias')->get();
        return response()->json($ingatlanok);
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
    public function store(StoreIngatlanoksRequest $request)
    {
        $data = $request->validated();
        $ingatlan = Ingatlanoks::create([
            'kategoria_id'=> $data['kategoria_id'],
            'leiras'=> $data['leiras'],
            'datum'=> $data['datum'],
            'tehermentes'=> $data['tehermentes'],
            'ar'=> $data['ar'],
            'kepUrl'=> $data['kepUrl'],
        ]);
        return response()->json([
            'message'=> 'Ingatlan sikeresen létrehozva',
            'data'=> $ingatlan
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ingatlanoks $ingatlanok)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ingatlanoks $ingatlanok)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIngatlanoksRequest $request, Ingatlanoks $ingatlanok)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ingatlanoks $ingatlanok)
    {
        $ingatlanok->delete();
        return response()->json([
            'message'=>'Ingatlan törlése'
        ]);
    }
}
