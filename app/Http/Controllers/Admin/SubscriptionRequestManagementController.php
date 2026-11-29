<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;

class SubscriptionRequestManagementController extends Controller
{
    /**
     * Display subscription requests in the admin inbox.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:new,reviewing,approved,rejected',
            ],
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $query = SubscriptionRequest::query()
            ->with('reviewer');

        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);

            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $subscriptionRequests = $query
            ->orderByRaw("
                CASE status
                    WHEN 'new' THEN 1
                    WHEN 'reviewing' THEN 2
                    WHEN 'approved' THEN 3
                    WHEN 'rejected' THEN 4
                    ELSE 5
                END
            ")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $requestCounts = [
            'all' => SubscriptionRequest::count(),
            'new' => SubscriptionRequest::where('status', 'new')->count(),
            'reviewing' => SubscriptionRequest::where('status', 'reviewing')->count(),
            'approved' => SubscriptionRequest::where('status', 'approved')->count(),
            'rejected' => SubscriptionRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.subscription-requests.index', compact(
            'subscriptionRequests',
            'requestCounts'
        ));
    }
}
