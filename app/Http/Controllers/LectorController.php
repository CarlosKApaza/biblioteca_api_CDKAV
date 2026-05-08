<?php

namespace App\Http\Controllers;

use App\Models\Lector;
use Illuminate\Http\Request;

class LectorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Lector::all(),200);  // Get 
    }

    /**
     * Store a newly created resource in storage.
     */

    // Post para guardar un lector nuevo desde postman
    public function store(Request $request)
    {
        $lector = Lector::create($request->all());
        return response()->json($lector, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Lector $lector)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lector $lector)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lector $lector)
    {
        //
    }
}
