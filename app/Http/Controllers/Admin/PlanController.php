<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('sort_order')->paginate(20);

        return view('admin.plans.index', compact('plans'));
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'setup_fee_amount' => ['required', 'integer', 'min:0'],
            'monthly_amount' => ['required', 'numeric', 'min:0'],
            'monthly_currency' => ['required', 'in:NGN,USD,RUB'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer'],
            'features_json' => ['nullable', 'string'],
        ]);

        $featuresInput = trim((string) ($data['features_json'] ?? ''));

        if ($featuresInput === '') {
            $features = null;
        } else {
            $decoded = json_decode($featuresInput, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $features = array_values($decoded);
            } else {
                $features = collect(preg_split('/\r\n|\r|\n/', $featuresInput))
                    ->map(fn ($line) => trim((string) $line))
                    ->filter(fn ($line) => $line !== '')
                    ->values()
                    ->all();
            }
        }

        $plan->update([
            'name' => $data['name'],
            'setup_fee_amount' => ((int) $data['setup_fee_amount']) * 100,
            'setup_fee_currency' => 'NGN',
            'monthly_amount' => (int) round(((float) $data['monthly_amount']) * 100),
            'monthly_currency' => $data['monthly_currency'],
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $data['sort_order'],
            'features_json' => $features,
        ]);

        return redirect()->route('admin.plans')->with('success', 'Plan updated successfully.');
    }
}
