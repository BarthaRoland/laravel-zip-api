<?php

namespace App\Http\Controllers\Api;

use App\Models\Iranyitoszam;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class IranyitoszamController extends Controller
{
    public function index()
    {
        return Iranyitoszam::with('megye')->get();
    }

    public function show($id)
    {
        return Iranyitoszam::with('megye')->findOrFail($id);
    }

    public function store(Request $request)
    {
        $request->validate([
            'iranyitoszam' => 'required|integer',
            'telepules' => 'required|string|max:255',
            'megye_id' => 'nullable|exists:megyek,id',
        ]);

        return Iranyitoszam::create($request->only(['iranyitoszam', 'telepules', 'megye_id']));
    }

    public function update(Request $request, $id)
    {
        $irsz = Iranyitoszam::findOrFail($id);
        $irsz->update($request->only(['iranyitoszam', 'telepules', 'megye_id']));
        return $irsz;
    }

    public function destroy($id)
    {
        $irsz = Iranyitoszam::findOrFail($id);
        $irsz->delete();
        return response()->json(['message' => 'Deleted']);
    }
}