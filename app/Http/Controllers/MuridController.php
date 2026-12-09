<?php

namespace App\Http\Controllers;

use App\Http\Requests\MuridStoreRequest;
use App\Http\Requests\MuridUpdateRequest;
use App\Models\Murid;
use App\Models\Rombel;
use App\Models\Rayon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MuridController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $murids = Murid::latest()->paginate(5);
        $rombels = Rombel::all();
        $rayons = Rayon::all();

        return view('murids.index', compact('murids', 'rombels', 'rayons'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $rombels = Rombel::all();
        $rayons = Rayon::all();
        return view('murids.create', compact('rombels', 'rayons'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MuridStoreRequest $request): RedirectResponse
    {
        Murid::create($request->validated());

        return redirect()->route('murids.index')
            ->with('success', 'Murid added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Murid $murid): View
    {
        return view('murids.show', compact('murid'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Murid $murid): View
    {
        $rombels = Rombel::all();
        $rayons = Rayon::all();
    return view('murids.edit', compact('murid', 'rombels', 'rayons'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MuridUpdateRequest $request, Murid $murid): RedirectResponse
    {
        $murid->update($request->validated());

        return redirect()->route('murids.index')
            ->with('success', 'Murid updated successfully.');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Murid $murid): RedirectResponse
    {
        $murid->delete();

        return redirect()->route('murids.index')
            ->with('success', 'Murid deleted successfully');
    }
}
