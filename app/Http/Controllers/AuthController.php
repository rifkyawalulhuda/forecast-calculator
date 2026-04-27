<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Job;
use App\Models\User;
use App\Models\UserSetting;
use App\Services\JobProfitCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly JobProfitCalculator $calculator)
    {
    }

    public function createLogin(Request $request): View
    {
        return view('auth.login', [
            'hideNavigation' => true,
            'title' => 'Masuk',
            'guestSave' => $request->boolean('guest_save'),
        ]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectAfterAuthentication($request, 'Selamat datang kembali.');
    }

    public function createRegister(Request $request): View
    {
        return view('auth.register', [
            'hideNavigation' => true,
            'title' => 'Daftar',
            'guestSave' => $request->boolean('guest_save'),
        ]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => Hash::make($request->string('password')->toString()),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterAuthentication($request, 'Akun berhasil dibuat.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('calculator.index')
            ->with('status', 'Anda telah keluar dari aplikasi.');
    }

    private function redirectAfterAuthentication(Request $request, string $message): RedirectResponse
    {
        $guestPayload = $request->session()->pull('guest_calculation_payload');

        if (is_array($guestPayload)) {
            $user = $request->user() ?? Auth::user();

            if (! $user) {
                return redirect()
                    ->route('dashboard')
                    ->with('status', $message);
            }

            $estimate = $this->guestEstimate($guestPayload, $user);
            $job = Job::create(array_merge([
                'user_id' => $user->id,
                'name' => $this->guestInput($guestPayload)['name'] ?? null,
                'status' => 'estimated',
            ], $this->persistableEstimateAttributes($estimate)));

            return redirect()
                ->route('jobs.show', $job)
                ->with('status', 'Kalkulasi tamu berhasil disimpan sebagai pekerjaan.');
        }

        if ($request->boolean('guest_save')) {
            return redirect()
                ->route('calculator.index')
                ->with('status', 'Data kalkulasi sebelumnya sudah kedaluwarsa. Silakan hitung ulang.');
        }

        return redirect()
            ->route('dashboard')
            ->with('status', $message);
    }

    private function guestInput(array $guestPayload): array
    {
        if (isset($guestPayload['input']) && is_array($guestPayload['input'])) {
            return $guestPayload['input'];
        }

        return $guestPayload;
    }

    private function guestEstimate(array $guestPayload, User $user): array
    {
        if (isset($guestPayload['result']) && is_array($guestPayload['result'])) {
            return $guestPayload['result'];
        }

        $settings = $user->setting()->firstOrCreate(
            ['user_id' => $user->id],
            UserSetting::defaults()
        );

        return $this->calculator->calculateEstimate($this->guestInput($guestPayload), $settings);
    }

    private function persistableEstimateAttributes(array $estimate): array
    {
        return [
            'currency_code' => $estimate['currency_code'],
            'tax_country_code' => $estimate['tax_country_code'],
            'tax_label' => $estimate['tax_label'],
            'tax_percent' => $estimate['tax_percent'],
            'tax_amount' => $estimate['tax_amount'],
            'total_invoice_amount' => $estimate['total_invoice_amount'],
            'quote_price' => $estimate['quote_price'],
            'target_hourly_rate_used' => $estimate['target_hourly_rate_used'],
            'vehicle_cost_per_km_used' => $estimate['vehicle_cost_per_km_used'],
            'estimated_labor_hours' => $estimate['estimated_labor_hours'],
            'estimated_materials' => $estimate['estimated_materials'],
            'estimated_distance_km' => $estimate['estimated_distance_km'],
            'use_default_overhead' => $estimate['use_default_overhead'],
            'estimated_overhead_cost' => $estimate['estimated_overhead_cost'],
            'assistant_required' => $estimate['assistant_required'],
            'assistant_method' => $estimate['assistant_method'],
            'assistant_daily_rate_used' => $estimate['assistant_daily_rate_used'],
            'assistant_hourly_rate_used' => $estimate['assistant_hourly_rate_used'],
            'assistant_estimated_days' => $estimate['assistant_estimated_days'],
            'assistant_estimated_hours' => $estimate['assistant_estimated_hours'],
            'estimated_labor_cost' => $estimate['estimated_labor_cost'],
            'estimated_vehicle_cost' => $estimate['estimated_vehicle_cost'],
            'estimated_assistant_cost' => $estimate['estimated_assistant_cost'],
            'estimated_total_cost' => $estimate['estimated_total_cost'],
            'estimated_profit' => $estimate['estimated_profit'],
            'estimated_margin_percent' => $estimate['estimated_margin_percent'],
            'estimated_hourly_return' => $estimate['estimated_hourly_return'],
        ];
    }
}
