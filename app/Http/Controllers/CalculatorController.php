<?php

namespace App\Http\Controllers;

use App\Http\Requests\CalculatorRequest;
use App\Models\UserSetting;
use App\Services\JobProfitCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public function __construct(private readonly JobProfitCalculator $calculator)
    {
    }

    public function index(Request $request): View
    {
        $guestPayload = $request->session()->get('guest_calculation_payload');

        return view('calculator.index', [
            'title' => 'Kalkulator',
            'defaults' => $this->defaults(),
            'prefill' => $this->extractPrefill($guestPayload),
        ]);
    }

    public function calculate(CalculatorRequest $request): JsonResponse
    {
        $payload = $this->normalizePayload($request->validated());
        $result = $this->calculator->calculateEstimate($payload);

        return response()->json([
            'message' => 'Perhitungan berhasil.',
            'result' => $result,
            'status' => $this->resolveStatus($result),
        ]);
    }

    public function storeGuestPayload(CalculatorRequest $request): JsonResponse|RedirectResponse
    {
        $payload = $this->normalizePayload($request->validated());
        $estimate = $this->calculator->calculateEstimate($payload);

        $request->session()->put('guest_calculation_payload', [
            'input' => $payload,
            'result' => $estimate,
            'status' => $this->resolveStatus($estimate),
        ]);

        $destination = $payload['destination'] ?? 'login';
        $redirectUrl = $destination === 'register'
            ? route('register', ['guest_save' => 1])
            : route('login', ['guest_save' => 1]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data kalkulasi tersimpan sementara.',
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl)->with('status', 'Data kalkulasi tersimpan sementara. Login untuk menyimpan pekerjaan ini.');
    }

    private function extractPrefill(mixed $guestPayload): array|null
    {
        if (! is_array($guestPayload)) {
            return null;
        }

        if (isset($guestPayload['input']) && is_array($guestPayload['input'])) {
            return $guestPayload['input'];
        }

        return $guestPayload;
    }

    private function defaults(): array
    {
        return array_merge(UserSetting::defaults(), [
            'name' => '',
            'quote_price' => 0,
            'tax_percent' => 11,
            'estimated_labor_hours' => 0,
            'estimated_materials' => 0,
            'estimated_distance_km' => 0,
            'vehicle_cost_per_km' => 0,
            'target_hourly_rate' => 0,
            'overhead_amount' => 0,
            'assistant_required' => false,
            'assistant_method' => 'daily',
            'assistant_rate' => 0,
            'assistant_estimated_days' => 0,
            'assistant_estimated_hours' => 0,
        ]);
    }

    private function normalizePayload(array $payload): array
    {
        $assistantMethod = $payload['assistant_method'] ?? 'daily';

        return array_merge($payload, [
            'use_default_overhead' => false,
            'custom_overhead_amount' => $payload['overhead_amount'] ?? 0,
            'assistant_daily_rate' => $assistantMethod === 'daily' ? ($payload['assistant_rate'] ?? 0) : null,
            'assistant_hourly_rate' => $assistantMethod === 'hourly' ? ($payload['assistant_rate'] ?? 0) : null,
        ]);
    }

    private function resolveStatus(array $result): array
    {
        $targetHourlyRate = (float) ($result['target_hourly_rate_used'] ?? 0);
        $estimatedProfit = (float) ($result['estimated_profit'] ?? 0);
        $estimatedHourlyReturn = (float) ($result['estimated_hourly_return'] ?? 0);

        if ($estimatedProfit < 0) {
            return [
                'label' => 'Rugi',
                'message' => 'Pekerjaan ini berpotensi rugi. Pertimbangkan menaikkan harga atau mengurangi biaya.',
            ];
        }

        if ($estimatedHourlyReturn < $targetHourlyRate) {
            return [
                'label' => 'Di bawah target',
                'message' => 'Pekerjaan ini masih menghasilkan laba, tetapi belum mencapai target penghasilan per jam Anda.',
            ];
        }

        return [
            'label' => 'Sesuai target',
            'message' => 'Pekerjaan ini memenuhi target penghasilan per jam Anda.',
        ];
    }
}
