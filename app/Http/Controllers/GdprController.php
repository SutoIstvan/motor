<?php

namespace App\Http\Controllers;

use App\Models\Gdpr;
use Illuminate\Http\Request;

/** Админка: редактирование Adatkezelési tájékoztató (/gdpr). */
class GdprController extends Controller
{
    public function edit()
    {
        $gdpr = Gdpr::firstOrFail();

        return view('admin.gdpr.edit', compact('gdpr'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:200000',
        ]);

        Gdpr::firstOrFail()->update($data);

        return redirect()->route('admin.gdpr.edit')->with('success', 'Az adatkezelési tájékoztató frissítése sikeresen megtörtént.');
    }
}
