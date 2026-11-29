<x-app-layout>
    <div class="container-fluid py-4 px-3 px-lg-4">

        <style>
            .sd-page {
                background: #f5f0e8;
                min-height: 75vh;
                padding: 24px;
                border-radius: 14px;
                color: #39332e;
            }

            .sd-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                margin-bottom: 22px;
            }

            .sd-back {
                color: #a65327;
                font-size: .82rem;
                font-weight: 700;
                text-decoration: none;
            }

            .sd-back:hover { color: #87431f; }

            .sd-title {
                margin: 8px 0 3px;
                font-size: 1.4rem;
                font-weight: 750;
                color: #39332e;
            }

            .sd-subtitle {
                color: #82766b;
                font-size: .83rem;
                margin: 0;
            }

            .sd-status {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 7px 12px;
                border-radius: 7px;
                font-size: .76rem;
                font-weight: 750;
                background: #fce5d5;
                color: #a65327;
            }

            .sd-card {
                background: #fbf8f3;
                border: 1px solid #e8ded1;
                border-radius: 12px;
                overflow: hidden;
                margin-bottom: 18px;
            }

            .sd-card-header {
                padding: 15px 19px;
                border-bottom: 1px solid #eee4d9;
                background: #f8f3ec;
                font-size: .9rem;
                font-weight: 750;
                color: #51463e;
            }

            .sd-card-body { padding: 20px; }

            .sd-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px 28px;
            }

            .sd-field-label {
                display: block;
                color: #97887a;
                font-size: .7rem;
                font-weight: 750;
                letter-spacing: .45px;
                text-transform: uppercase;
                margin-bottom: 5px;
            }

            .sd-field-value {
                color: #39332e;
                font-size: .86rem;
                font-weight: 600;
                overflow-wrap: anywhere;
            }

            .sd-requirements {
                color: #62574e;
                font-size: .86rem;
                line-height: 1.75;
                white-space: pre-line;
            }

            .sd-muted {
                color: #a4978b;
                font-size: .82rem;
            }

            .sd-input, .sd-textarea {
                width: 100%;
                border: 1px solid #e2d5c7;
                border-radius: 8px;
                background: #fffdf9;
                color: #39332e;
                padding: 10px 12px;
                font-size: .85rem;
                outline: none;
            }

            .sd-input:focus, .sd-textarea:focus {
                border-color: #c66a35;
                box-shadow: 0 0 0 3px rgba(198,106,53,.10);
            }

            .sd-textarea {
                min-height: 105px;
                resize: vertical;
            }

            .sd-btn {
                border: 0;
                border-radius: 7px;
                padding: 9px 15px;
                font-size: .79rem;
                font-weight: 750;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
            }

            .sd-btn-primary {
                background: #c66a35;
                color: white;
            }

            .sd-btn-primary:hover {
                background: #a65327;
                color: white;
            }

            .sd-btn-secondary {
                background: #eee5da;
                color: #62574e;
            }

            .sd-btn-danger {
                background: #f7e5df;
                color: #a34432;
            }

            .sd-note {
                border: 1px solid #e8ded1;
                background: #fffdf9;
                border-radius: 9px;
                padding: 16px;
                margin-bottom: 13px;
            }

            .sd-note-meta {
                display: flex;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 8px;
                color: #928477;
                font-size: .73rem;
                margin-bottom: 10px;
            }

            .sd-note-content {
                color: #51463e;
                font-size: .85rem;
                line-height: 1.7;
                white-space: pre-line;
                overflow-wrap: anywhere;
                margin-bottom: 14px;
            }

            .sd-alert {
                border-radius: 8px;
                padding: 11px 14px;
                font-size: .82rem;
                margin-bottom: 16px;
            }

            .sd-alert-success {
                background: #e8f1e5;
                color: #426343;
                border: 1px solid #d4e5d0;
            }

            .sd-alert-error {
                background: #f8e7e2;
                color: #984936;
                border: 1px solid #edd2c9;
            }

            .sd-divider {
                border: 0;
                border-top: 1px solid #eee4d9;
                margin: 18px 0;
            }

            @media(max-width: 600px) {
                .sd-page { padding: 15px; }
                .sd-grid { grid-template-columns: 1fr; gap: 17px; }
                .sd-card-body { padding: 16px; }
            }
        </style>

        <div class="sd-page">

            {{-- PAGE HEADER --}}
            <div class="sd-top">
                <div>
                    <a href="{{ route('admin.subscription-requests.index') }}"
                       class="sd-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Inbox
                    </a>

                    <h1 class="sd-title">
                        Request #{{ $subscriptionRequest->id }}
                    </h1>

                    <p class="sd-subtitle">
                        {{ $subscriptionRequest->company_name }}
                        · Submitted {{ $subscriptionRequest->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <span class="sd-status">
                    <i class="bi bi-circle-fill" style="font-size:7px"></i>
                    {{ ucfirst($subscriptionRequest->status) }}
                </span>
            </div>

            {{-- FEEDBACK --}}
            @if(session('success'))
                <div class="sd-alert sd-alert-success">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="sd-alert sd-alert-error">
                    <strong>Please check the following:</strong>
                    <ul class="mb-0 mt-2 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- COMPANY INFORMATION --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-building me-2" style="color:#c66a35"></i>
                    Company Information
                </div>

                <div class="sd-card-body">
                    <div class="sd-grid">
                        <div>
                            <span class="sd-field-label">Company Name</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->company_name }}
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Industry</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->industry ?: 'Not provided' }}
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Country</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->country ?: 'Not provided' }}
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Submission Date</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CONTACT INFORMATION --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-person me-2" style="color:#c66a35"></i>
                    Contact Information
                </div>

                <div class="sd-card-body">
                    <div class="sd-grid">
                        <div>
                            <span class="sd-field-label">Contact Person</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->contact_name }}
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Business Email</span>
                            <div class="sd-field-value">
                                <a href="mailto:{{ $subscriptionRequest->email }}"
                                   style="color:#a65327;text-decoration:none">
                                    {{ $subscriptionRequest->email }}
                                </a>
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Phone Number</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->phone ?: 'Not provided' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CUSTOMER REQUIREMENTS --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-chat-left-text me-2" style="color:#c66a35"></i>
                    Customer Requirements
                </div>

                <div class="sd-card-body">
                    @if($subscriptionRequest->requirements)
                        <div class="sd-requirements">{{ $subscriptionRequest->requirements }}</div>
                    @else
                        <span class="sd-muted">
                            No additional requirements provided.
                        </span>
                    @endif
                </div>
            </div>

            {{-- STATUS MANAGEMENT --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-sliders me-2" style="color:#c66a35"></i>
                    Request Status Management
                </div>

                <div class="sd-card-body">

                    @if($subscriptionRequest->provisioned_company_id)
                        <div class="sd-alert sd-alert-success">
                            <i class="bi bi-shield-check me-1"></i>
                            This request has already been provisioned.
                            Its status cannot be changed.
                        </div>
                    @else
                        <form method="POST"
                              action="{{ route('admin.subscription-requests.status.update', $subscriptionRequest->id) }}">
                            @csrf
                            @method('PATCH')

                            <div class="sd-grid">
                                <div>
                                    <label class="sd-field-label" for="status">
                                        Request Status
                                    </label>

                                    <select name="status" id="status" class="sd-input" required>
                                        <option value="new"
                                            @selected(old('status', $subscriptionRequest->status) === 'new')>
                                            New
                                        </option>

                                        <option value="reviewing"
                                            @selected(old('status', $subscriptionRequest->status) === 'reviewing')>
                                            Reviewing
                                        </option>

                                        <option value="approved"
                                            @selected(old('status', $subscriptionRequest->status) === 'approved')>
                                            Approved
                                        </option>

                                        <option value="rejected"
                                            @selected(old('status', $subscriptionRequest->status) === 'rejected')>
                                            Rejected
                                        </option>
                                    </select>
                                </div>

                                <div class="d-flex align-items-end">
                                    <button type="submit" class="sd-btn sd-btn-primary">
                                        <i class="bi bi-check2-circle"></i>
                                        Update Status
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif

                    <hr class="sd-divider">

                    <div class="sd-grid">
                        <div>
                            <span class="sd-field-label">Reviewed By</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->reviewer?->name ?? 'Not reviewed yet' }}
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Last Review Date</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->reviewed_at?->format('d M Y, h:i A') ?? 'Not reviewed yet' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- INTERNAL NOTES --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-journal-text me-2" style="color:#c66a35"></i>
                    Internal Notes
                    <span class="sd-muted ms-2">
                        (Visible only to administrators)
                    </span>
                </div>

                <div class="sd-card-body">

                    {{-- ADD NOTE --}}
                    <form method="POST"
                          action="{{ route('admin.subscription-requests.notes.store', $subscriptionRequest->id) }}">
                        @csrf

                        <label class="sd-field-label" for="new-note">
                            Add Internal Note
                        </label>

                        <textarea
                            name="note"
                            id="new-note"
                            class="sd-textarea"
                            maxlength="5000"
                            required
                            placeholder="Write an internal discussion note, follow-up information or review observation..."
                        >{{ old('note') }}</textarea>

                        <div class="mt-3">
                            <button type="submit" class="sd-btn sd-btn-primary">
                                <i class="bi bi-plus-circle"></i>
                                Add Note
                            </button>
                        </div>
                    </form>

                    <hr class="sd-divider">

                    {{-- EXISTING NOTES --}}
                    <h6 class="fw-bold mb-3" style="color:#51463e">
                        Previous Notes ({{ $subscriptionRequest->notes->count() }})
                    </h6>

                    @forelse($subscriptionRequest->notes as $note)
                        <div class="sd-note">

                            <div class="sd-note-meta">
                                <span>
                                    <i class="bi bi-person-circle me-1"></i>
                                    {{ $note->author?->name ?? 'Former administrator' }}
                                </span>

                                <span>
                                    {{ $note->created_at->format('d M Y, h:i A') }}

                                    @if($note->updated_at->gt($note->created_at))
                                        · Edited
                                    @endif
                                </span>
                            </div>

                            <div class="sd-note-content">{{ $note->note }}</div>

                            {{-- EDIT NOTE --}}
                            <form method="POST"
                                  action="{{ route('admin.subscription-requests.notes.update', [$subscriptionRequest->id, $note->id]) }}">
                                @csrf
                                @method('PATCH')

                                <label class="sd-field-label">
                                    Edit Note
                                </label>

                                <textarea
                                    name="note"
                                    class="sd-textarea"
                                    maxlength="5000"
                                    required
                                >{{ $note->note }}</textarea>

                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <button type="submit" class="sd-btn sd-btn-secondary">
                                        <i class="bi bi-pencil"></i>
                                        Save Changes
                                    </button>
                                </div>
                            </form>

                            {{-- DELETE NOTE --}}
                            <form method="POST"
                                  action="{{ route('admin.subscription-requests.notes.destroy', [$subscriptionRequest->id, $note->id]) }}"
                                  class="mt-2"
                                  onsubmit="return confirm('Are you sure you want to delete this internal note?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="sd-btn sd-btn-danger">
                                    <i class="bi bi-trash"></i>
                                    Delete Note
                                </button>
                            </form>

                        </div>
                    @empty
                        <div class="sd-muted text-center py-3">
                            <i class="bi bi-journal fs-4 d-block mb-2"></i>
                            No internal notes yet.
                        </div>
                    @endforelse

                </div>
            </div>

            {{-- PROVISIONING INFORMATION --}}
            <div class="sd-card">
                <div class="sd-card-header">
                    <i class="bi bi-building-check me-2" style="color:#c66a35"></i>
                    Company Provisioning
                </div>

                <div class="sd-card-body">
                    <div class="sd-grid">
                        <div>
                            <span class="sd-field-label">Provisioning Status</span>
                            <div class="sd-field-value">
                                @if($subscriptionRequest->provisioned_company_id)
                                    <span style="color:#52734d">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Provisioned
                                    </span>
                                @else
                                    <span style="color:#a65327">
                                        <i class="bi bi-clock me-1"></i>
                                        Not provisioned
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div>
                            <span class="sd-field-label">Created Company</span>
                            <div class="sd-field-value">
                                {{ $subscriptionRequest->provisionedCompany?->name ?? 'Not created yet' }}
                            </div>
                        </div>
                    </div>

                    @if($subscriptionRequest->status === 'approved' && !$subscriptionRequest->provisioned_company_id)
                        <div class="sd-alert sd-alert-success mt-3 mb-0">
                            <i class="bi bi-info-circle me-1"></i>
                            This request is approved and ready for the company provisioning step.
                            Company creation and administrator setup will be handled separately by the System Administrator.
                        </div>
                    @elseif(!$subscriptionRequest->provisioned_company_id)
                        <div class="sd-muted mt-3">
                            Company provisioning becomes available after approval.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
