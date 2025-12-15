<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriasRequest;
use App\Http\Requests\UpdateKategoriasRequest;
use App\Models\Kategorias;

class KategoriasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(
        Kategorias::all()
        );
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
    public function store(StoreKategoriasRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategorias $kategoria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategorias $kategoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKategoriasRequest $request, Kategorias $kategoria)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategorias $kategoria)
    {
        //
    }
}
