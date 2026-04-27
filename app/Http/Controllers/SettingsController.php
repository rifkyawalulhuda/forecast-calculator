<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingsRequest;
use App\Models\UserSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $settings = $request->user()
            ->setting()
            ->firstOrCreate(
                ['user_id' => $request->user()->id],
                UserSetting::defaults()
            );

        return view('settings.edit', [
            'title' => 'Pengaturan',
            'settings' => $settings,
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $request->user()
            ->setting()
            ->updateOrCreate(
                ['user_id' => $request->user()->id],
                $request->validated()
            );

        return redirect()
            ->route('settings.edit')
            ->with('status', 'Pengaturan berhasil disimpan.');
    }
}
