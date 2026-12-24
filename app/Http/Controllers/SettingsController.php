<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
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
            'locale' => ['required', 'string', Rule::in(SetLocale::SUPPORTED)],
        ]);

        $request->user()->update($validated);
        $request->session()->put('locale', $validated['locale']);
        app()->setLocale($validated['locale']);

        return redirect()
            ->route('settings.edit')
            ->with('success', __('Store settings updated successfully.'));
    }
}
