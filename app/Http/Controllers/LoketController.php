<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use Illuminate\Http\Request;

class LoketController extends Controller
{
    public function index()
    {
        return Loket::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_loket' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        return Loket::create($validated);
    }

    public function show(Loket $loket)
    {
        return $loket;
    }

    public function update(Request $request, Loket $loket)
    {
        $loket->update($request->only('nama_loket', 'deskripsi'));
        return $loket;
    }

    public function destroy(Loket $loket)
    {
        $loket->delete();
        return response()->noContent();
    }
}
