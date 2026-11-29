<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;

class SubscriptionRequestController extends Controller
{
    /**
     * Display the public subscription request form.
     */
    public function create()
    {
        return view('subscription-requests.create');
    }

    /**
     * Store a new public subscription request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'industry' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:100'],
            'requirements' => ['nullable', 'string', 'max:5000'],

            // Hidden anti-spam honeypot field
            'website' => ['nullable', 'string', 'max:0'],
        ]);

        SubscriptionRequest::create([
            'company_name' => $validated['company_name'],
            'contact_name' => $validated['contact_name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'industry' => $validated['industry'] ?? null,
            'country' => $validated['country'] ?? null,
            'requirements' => $validated['requirements'] ?? null,
            'status' => SubscriptionRequest::STATUS_NEW,
        ]);

        return redirect()
            ->route('subscription-requests.create')
            ->with('success', 'Your request has been submitted successfully. Our team will contact you soon.');
    }
}
