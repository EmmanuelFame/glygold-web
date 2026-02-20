<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'max:120'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'max:40'],
            'company' => ['nullable', 'max:120'],
            'message' => ['nullable', 'max:2000'],
            'website' => ['nullable', 'max:0'], // honeypot must stay empty
        ]);

        unset($data['website']);

        Lead::create([
            ...$data,
            'source' => 'website',
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Thanks. Your message has been received.');
    }
}
