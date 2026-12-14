<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index()
    {
        $rombels = Rombel::withCount('murids')->latest()->paginate(5);
        return view('rombels.index', compact('rombels'));
    }

    public function create()
    {
        return view('rombels.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_rombel' => 'required|string|max:255']);
        Rombel::create($request->all());
        return redirect()->route('rombels.index')->with('success', 'Rombel created successfully.');
    }

    public function edit(Rombel $rombel)
    {
        return view('rombels.edit', compact('rombel'));
    }

    public function update(Request $request, Rombel $rombel)
    {
        $request->validate(['nama_rombel' => 'required|string|max:255']);
        $rombel->update($request->all());
        return redirect()->route('rombels.index')->with('success', 'Rombel updated successfully.');
    }

    public function destroy(Rombel $rombel)
    {
        $rombel->delete();
        return redirect()->route('rombels.index')->with('success', 'Rombel deleted successfully.');
    }
}