<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('settings.edit', [
            'user' => $request->user(),
        ]);
    }

    public function updateStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:120'],
            'currency_symbol' => ['required', 'string', Rule::in(['$', '€', '£', '¥', 'Rp'])],
        ]);

        $request->user()->update($validated);

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Store settings updated successfully.');
    }
}
