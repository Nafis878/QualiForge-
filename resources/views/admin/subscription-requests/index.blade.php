<x-app-layout>
    <div class="container-fluid py-4 px-3 px-lg-4">

        <style>
            .sr-page {
                --sr-orange: #c66a35;
                --sr-ink: #39332e;
                --sr-muted: #82766b;
                background: #f5f0e8;
                color: var(--sr-ink);
                min-height: 75vh;
                padding: 24px;
                border-radius: 14px;
            }

            .sr-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                flex-wrap: wrap;
                margin-bottom: 22px;
            }

            .sr-heading {
                display: flex;
                align-items: center;
                gap: 13px;
            }

            .sr-heading-icon {
                width: 44px;
                height: 44px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 12px;
                background: #fce5d5;
                color: #c66a35;
                font-size: 1.25rem;
            }

            .sr-title {
                margin: 0;
                color: #39332e;
                font-size: 1.4rem;
                font-weight: 750;
                letter-spacing: -.4px;
            }

            .sr-subtitle {
                margin: 4px 0 0;
                color: #82766b;
                font-size: .84rem;
            }

            .sr-total {
                padding: 8px 13px;
                border: 1px solid #ead4c3;
                border-radius: 8px;
                background: #fcebdd;
                color: #a65327;
                font-size: .8rem;
                font-weight: 700;
            }

            .sr-panel {
                overflow: hidden;
                background: #fbf8f3;
                border: 1px solid #e8ded1;
                border-radius: 12px;
                box-shadow: 0 3px 14px rgba(74,55,36,.045);
            }

            .sr-toolbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 15px;
                padding: 17px 20px;
                flex-wrap: wrap;
                border-bottom: 1px solid #eee4d9;
                background: #f8f3ec;
            }

            .sr-tabs {
                display: flex;
                align-items: center;
                gap: 5px;
                flex-wrap: wrap;
            }

            .sr-tab {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 8px 11px;
                border: 1px solid transparent;
                border-radius: 7px;
                color: #74675d;
                font-size: .8rem;
                font-weight: 650;
                text-decoration: none;
                transition: .18s ease;
            }

            .sr-tab:hover {
                background: #f2e8dc;
                color: #a65327;
            }

            .sr-tab.active {
                background: #fcebdd;
                border-color: #edcfb7;
                color: #a65327;
            }

            .sr-tab-count {
                min-width: 20px;
                padding: 2px 5px;
                border-radius: 5px;
                background: #eee6dc;
                color: #82766b;
                font-size: .7rem;
                text-align: center;
            }

            .sr-tab.active .sr-tab-count {
                background: #f5d7c0;
                color: #a65327;
            }

            .sr-search {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .sr-search input {
                width: 245px;
                height: 38px;
                padding: 7px 11px;
                border: 1px solid #e5d9cc;
                border-radius: 7px;
                outline: none;
                background: #fbf8f3;
                color: #39332e;
                font-size: .81rem;
            }

            .sr-search input::placeholder {
                color: #a4978b;
            }

            .sr-search input:focus {
                border-color: #d69a72;
                box-shadow: 0 0 0 3px rgba(198,106,53,.09);
            }

            .sr-search button {
                height: 38px;
                padding: 0 14px;
                border: 0;
                border-radius: 7px;
                background: #bd6634;
                color: #fffaf5;
                font-size: .82rem;
                transition: .18s;
            }

            .sr-search button:hover {
                background: #a65327;
            }

            .sr-clear {
                color: #82766b;
                font-size: .78rem;
                text-decoration: none;
            }

            .sr-clear:hover {
                color: #a65327;
            }

            .sr-table-wrapper {
                overflow-x: auto;
                background: #fbf8f3;
            }

            .sr-table {
                width: 100%;
                min-width: 760px;
                border-collapse: collapse;
            }

            .sr-table thead th {
                padding: 13px 17px;
                background: #f1e9df;
                border-bottom: 1px solid #e8ded1;
                color: #77695e;
                font-size: .7rem;
                font-weight: 750;
                letter-spacing: .6px;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .sr-table tbody td {
                padding: 15px 17px;
                border-bottom: 1px solid #eee5db;
                color: #62574e;
                font-size: .82rem;
                vertical-align: middle;
            }

            .sr-table tbody tr {
                background: #fbf8f3;
                transition: background .15s ease;
            }

            .sr-table tbody tr:hover {
                background: #f7efe5;
            }

            .sr-table tbody tr:last-child td {
                border-bottom: 0;
            }

            .sr-company {
                color: #39332e;
                font-weight: 750;
                font-size: .84rem;
            }

            .sr-id {
                margin-top: 3px;
                color: #a4978b;
                font-size: .72rem;
            }

            .sr-contact {
                color: #51463e;
                font-weight: 650;
            }

            .sr-secondary {
                margin-top: 3px;
                color: #a4978b;
                font-size: .74rem;
            }

            .sr-status {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 5px 9px;
                border-radius: 6px;
                font-size: .72rem;
                font-weight: 750;
                white-space: nowrap;
            }

            .sr-status-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            .sr-new {
                background: #fce5d5;
                color: #a65327;
            }

            .sr-reviewing {
                background: #f5ebd4;
                color: #95702c;
            }

            .sr-approved {
                background: #e2eddf;
                color: #4f7650;
            }

            .sr-rejected {
                background: #f1dfdc;
                color: #a04f49;
            }

            .sr-view {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 11px;
                border: 1px solid #e6d4c3;
                border-radius: 7px;
                background: #f7efe5;
                color: #a65327;
                font-size: .76rem;
                font-weight: 700;
                text-decoration: none;
                transition: .18s ease;
            }

            .sr-view:hover {
                background: #fce5d5;
                border-color: #dfb99e;
                color: #87431f;
            }

            .sr-empty {
                padding: 55px 20px;
                text-align: center;
                color: #82766b;
            }

            .sr-empty i {
                font-size: 2rem;
                color: #c5b5a5;
            }

            .sr-pagination {
                padding: 13px 18px;
                border-top: 1px solid #eee4d9;
                background: #f8f3ec;
            }

            .sr-footer {
                margin-top: 13px;
                color: #a4978b;
                font-size: .75rem;
            }

            @media(max-width: 768px) {
                .sr-page {
                    padding: 16px;
                }

                .sr-toolbar {
                    align-items: stretch;
                }

                .sr-tabs {
                    overflow-x: auto;
                    flex-wrap: nowrap;
                    padding-bottom: 4px;
                }

                .sr-tab {
                    white-space: nowrap;
                }

                .sr-search {
                    width: 100%;
                }

                .sr-search input {
                    width: 100%;
                    flex: 1;
                }
            }

            @media(max-width: 480px) {
                .sr-page {
                    padding: 12px;
                }

                .sr-title {
                    font-size: 1.15rem;
                }

                .sr-subtitle {
                    font-size: .75rem;
                }
            }
        </style>

        <div class="sr-page">

            <div class="sr-header">
                <div class="sr-heading">
                    <div class="sr-heading-icon">
                        <i class="bi bi-inbox"></i>
                    </div>

                    <div>
                        <h1 class="sr-title">Subscription Inbox</h1>
                        <p class="sr-subtitle">
                            Manage incoming company requests
                        </p>
                    </div>
                </div>

                <div class="sr-total">
                    <i class="bi bi-envelope me-1"></i>
                    {{ $requestCounts['all'] }} Total Requests
                </div>
            </div>

            <div class="sr-panel">

                <div class="sr-toolbar">

                    <div class="sr-tabs">
                        @foreach ([
                            'all' => 'All',
                            'new' => 'New',
                            'reviewing' => 'Reviewing',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ] as $key => $label)

                            <a href="{{ route('admin.subscription-requests.index', array_filter([
                                'status' => $key === 'all' ? null : $key,
                                'search' => request('search'),
                            ])) }}"
                               class="sr-tab {{ request('status', 'all') === $key ? 'active' : '' }}">

                                {{ $label }}

                                <span class="sr-tab-count">
                                    {{ $requestCounts[$key === 'all' ? 'all' : $key] }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <form method="GET"
                          action="{{ route('admin.subscription-requests.index') }}"
                          class="sr-search">

                        @if(request('status'))
                            <input type="hidden"
                                   name="status"
                                   value="{{ request('status') }}">
                        @endif

                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search requests...">

                        <button type="submit" aria-label="Search">
                            <i class="bi bi-search"></i>
                        </button>

                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('admin.subscription-requests.index') }}"
                               class="sr-clear">
                                Clear
                            </a>
                        @endif
                    </form>

                </div>

                <div class="sr-table-wrapper">
                    <table class="sr-table">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Industry</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($subscriptionRequests as $subscriptionRequest)
                                <tr>
                                    <td>
                                        <div class="sr-company">
                                            {{ $subscriptionRequest->company_name }}
                                        </div>
                                        <div class="sr-id">
                                            #{{ $subscriptionRequest->id }}
                                        </div>
                                    </td>

                                    <td>
                                        <div class="sr-contact">
                                            {{ $subscriptionRequest->contact_name }}
                                        </div>
                                        <div class="sr-secondary">
                                            {{ $subscriptionRequest->phone ?: 'No phone' }}
                                        </div>
                                    </td>

                                    <td>{{ $subscriptionRequest->email }}</td>

                                    <td>
                                        {{ $subscriptionRequest->industry ?: '—' }}
                                    </td>

                                    <td>
                                        <div>
                                            {{ $subscriptionRequest->created_at->format('d M Y') }}
                                        </div>
                                        <div class="sr-secondary">
                                            {{ $subscriptionRequest->created_at->format('h:i A') }}
                                        </div>
                                    </td>

                                    <td>
                                        <span class="sr-status sr-{{ $subscriptionRequest->status }}">
                                            <span class="sr-status-dot"></span>
                                            {{ ucfirst(str_replace('_', ' ', $subscriptionRequest->status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#"
                                           class="sr-view"
                                           title="Request details will be enabled in the next step">
                                            View
                                            <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="sr-empty">
                                            <i class="bi bi-inbox d-block mb-3"></i>
                                            <strong>No requests found</strong>
                                            <div class="small mt-2">
                                                Incoming subscription requests will appear here.
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($subscriptionRequests->hasPages())
                    <div class="sr-pagination">
                        {{ $subscriptionRequests->links() }}
                    </div>
                @endif

            </div>

            <div class="sr-footer">
                <i class="bi bi-shield-lock me-1"></i>
                Restricted to System Administrators
            </div>

        </div>
    </div>
</x-app-layout>
