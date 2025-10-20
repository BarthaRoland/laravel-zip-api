<?php

namespace App\Http\Controllers\Api;

use App\Models\Megye;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MegyeController extends Controller
{
    public function index()
    {
        return Megye::all();
    }

    public function show($id)
    {
        return Megye::with('iranyitoszamok')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate(['nev' => 'required|string|max:255']);
        return Megye::create($request->only('nev'));
    }

    public function update(Request $request, $id)
    {
        $megye = Megye::findOrFail($id);
        $megye->update($request->only('nev'));
        return $megye;
    }

    public function destroy($id)
    {
        $megye = Megye::findOrFail($id);
        $megye->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
