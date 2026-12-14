<?php

namespace App\Http\Controllers;

use App\Models\Rayon;
use Illuminate\Http\Request;

class RayonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rayons = Rayon::withCount('murids')->latest()->paginate(5);
        return view('rayons.index', compact('rayons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rayons.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['nama_rayon' => 'required|string|max:255']);
        Rayon::create($request->all());
        return redirect()->route('rayons.index')->with('success', 'Rayon created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(rayon $rayon)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(rayon $rayon)
    {
        return view('rayons.edit', compact('rayon'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, rayon $rayon)
    {
        $request->validate(['nama_rayon' => 'required|string|max:255']);
        $rayon->update($request->all());
        return redirect()->route('rayons.index')->with('success', 'Rayon updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(rayon $rayon)
    {
        $rayon->delete();
        return redirect()->route('rayons.index')->with('success', 'Rayon deleted successfully.');
    }
}
