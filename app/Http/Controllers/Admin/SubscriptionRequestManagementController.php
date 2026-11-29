<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;
use App\Models\SubscriptionRequestNote;
use Illuminate\Support\Facades\Auth;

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

    /**
     * Display a single subscription request.
     */

    public function show(int $id)
    {
        $subscriptionRequest = SubscriptionRequest::with([
            'reviewer',
            'provisionedCompany',
            'notes.author',
        ])->findOrFail($id);

        return view('admin.subscription-requests.show', compact('subscriptionRequest'));
    }



    public function updateStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,reviewing,approved,rejected'],
        ]);

        $subscriptionRequest = SubscriptionRequest::findOrFail($id);

        // A provisioned request must remain approved.
        if (
            $subscriptionRequest->provisioned_company_id !== null &&
            $validated['status'] !== SubscriptionRequest::STATUS_APPROVED
        ) {
            return back()->withErrors([
                'status' => 'This request is already provisioned and cannot be moved to another status.',
            ]);
        }

        $subscriptionRequest->update([
            'status' => $validated['status'],
            'reviewed_by' => $validated['status'] === SubscriptionRequest::STATUS_NEW
                ? null
                : Auth::id(),
            'reviewed_at' => $validated['status'] === SubscriptionRequest::STATUS_NEW
                ? null
                : now(),
        ]);

        return back()->with('success', 'Request status updated successfully.');
    }

    public function storeNote(Request $request, int $id)
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:5000'],
        ]);

        $subscriptionRequest = SubscriptionRequest::findOrFail($id);

        $subscriptionRequest->notes()->create([
            'user_id' => Auth::id(),
            'note' => $validated['note'],
        ]);

        return back()->with('success', 'Internal note added successfully.');
    }

    public function updateNote(Request $request, int $id, int $noteId)
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:5000'],
        ]);

        SubscriptionRequest::findOrFail($id);

        $note = SubscriptionRequestNote::where('subscription_request_id', $id)
            ->findOrFail($noteId);

        $note->update([
            'note' => $validated['note'],
        ]);

        return back()->with('success', 'Internal note updated successfully.');
    }

    public function destroyNote(int $id, int $noteId)
    {
        SubscriptionRequest::findOrFail($id);

        $note = SubscriptionRequestNote::where('subscription_request_id', $id)
            ->findOrFail($noteId);

        $note->delete();

        return back()->with('success', 'Internal note deleted successfully.');
    }
}
