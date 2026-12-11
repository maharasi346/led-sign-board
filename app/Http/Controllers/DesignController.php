<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\Http\Request;

class DesignController extends Controller
{
    public function index()
    {
        $designs = Design::where('session_id', session()->getId())
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('pages.my-designs', compact('designs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'sign_text' => 'required|string|max:60',
            'font_family' => 'required|string',
            'color' => 'required|string',
            'size' => 'required|in:small,medium,large',
            'intensity' => 'required|integer|min:0|max:100',
            'animation' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Design::create([
            'name' => $request->name,
            'sign_text' => $request->sign_text,
            'font_family' => $request->font_family,
            'color' => $request->color,
            'size' => $request->size,
            'intensity' => $request->intensity,
            'animation' => $request->animation,
            'price' => $request->price,
            'session_id' => session()->getId(),
        ]);

        return redirect()->route('designs.index')->with('success', 'Design saved successfully! ✓');
    }

    public function edit(Design $design)
    {
        // Verify ownership
        if ($design->session_id !== session()->getId()) {
            abort(403);
        }

        return view('pages.design-edit', compact('design'));
    }

    public function update(Request $request, Design $design)
    {
        // Verify ownership
        if ($design->session_id !== session()->getId()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'sign_text' => 'required|string|max:60',
            'font_family' => 'required|string',
            'color' => 'required|string',
            'size' => 'required|in:small,medium,large',
            'intensity' => 'required|integer|min:0|max:100',
            'animation' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        $design->update($request->only([
            'name',
            'sign_text',
            'font_family',
            'color',
            'size',
            'intensity',
            'animation',
            'price',
        ]));

        return redirect()->route('designs.index')->with('success', 'Design updated! ✓');
    }

    public function destroy(Design $design)
    {
        // Verify ownership
        if ($design->session_id !== session()->getId()) {
            abort(403);
        }

        $design->delete();

        return redirect()->route('designs.index')->with('success', 'Design deleted.');
    }

    public function load(Design $design)
    {
        // Verify ownership
        if ($design->session_id !== session()->getId()) {
            abort(403);
        }

        // Redirect to customize with design data
        return redirect()->route('customize')->with('design', $design);
    }
}
