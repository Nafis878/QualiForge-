<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Request a Demo | QualiForge AI</title>

    <meta name="description"
        content="Request a QualiForge AI demo and discuss manufacturing quality intelligence solutions for your organization.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --qf-dark: #07111f;
            --qf-dark-2: #0b1728;
            --qf-cyan: #22d3ee;
            --qf-blue: #3b82f6;
            --qf-text: #e5eef8;
            --qf-muted: #91a4b8;
            --qf-border: rgba(148, 163, 184, 0.16);
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 15% 10%, rgba(59,130,246,.12), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(34,211,238,.09), transparent 30%),
                var(--qf-dark);
            color: var(--qf-text);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .qf-navbar {
            background: rgba(7,17,31,.92);
            border-bottom: 1px solid var(--qf-border);
            backdrop-filter: blur(14px);
        }

        .qf-brand {
            color: #fff;
            font-size: 1.25rem;
            font-weight: 750;
            text-decoration: none;
        }

        .qf-brand-mark {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-right: 9px;
            background: linear-gradient(135deg, var(--qf-cyan), var(--qf-blue));
            color: #06111e;
            font-weight: 800;
        }

        .qf-login {
            color: var(--qf-cyan);
            border: 1px solid rgba(34,211,238,.45);
            border-radius: 8px;
            padding: 8px 18px;
            text-decoration: none;
            transition: .2s;
        }

        .qf-login:hover {
            background: var(--qf-cyan);
            color: var(--qf-dark);
        }

        .page-wrapper {
            max-width: 1080px;
            margin: auto;
            padding: 65px 18px 80px;
        }

        .intro { max-width: 700px; margin: 0 auto 32px; }

        .eyebrow {
            color: var(--qf-cyan);
            font-size: .78rem;
            font-weight: 750;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .intro h1 {
            margin: 14px 0;
            font-size: clamp(2rem, 5vw, 3.2rem);
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .intro p {
            color: var(--qf-muted);
            line-height: 1.8;
        }

        .form-card {
            overflow: hidden;
            border: 1px solid var(--qf-border);
            border-radius: 18px;
            background: rgba(11,23,40,.92);
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .form-heading {
            padding: 25px 30px;
            border-bottom: 1px solid var(--qf-border);
            background: rgba(255,255,255,.02);
        }

        .form-heading h2 { font-size: 1.2rem; font-weight: 750; }
        .form-heading p { color: var(--qf-muted); font-size: .9rem; margin: 0; }

        .form-body { padding: 30px; }

        .form-label {
            color: #dce8f5;
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            min-height: 47px;
            background: #071525;
            border: 1px solid rgba(148,163,184,.25);
            border-radius: 8px;
            color: #e5eef8;
        }

        .form-control:focus, .form-select:focus {
            background: #071525;
            color: #fff;
            border-color: var(--qf-cyan);
            box-shadow: 0 0 0 .2rem rgba(34,211,238,.12);
        }

        .form-control::placeholder { color: #71859a; }
        .form-select option { background: #071525; color: #fff; }

        textarea.form-control { min-height: 125px; resize: vertical; }

        .form-text { color: var(--qf-muted); }

        .btn-submit {
            min-height: 49px;
            padding: 11px 25px;
            border: 0;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--qf-cyan), var(--qf-blue));
            color: #06111e;
            font-weight: 750;
            transition: .2s;
        }

        .btn-submit:hover {
            color: #06111e;
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(34,211,238,.18);
        }

        .privacy-note {
            color: var(--qf-muted);
            font-size: .82rem;
            line-height: 1.7;
        }

        .qf-footer {
            padding: 22px;
            border-top: 1px solid var(--qf-border);
            color: var(--qf-muted);
            text-align: center;
            font-size: .85rem;
        }

        .alert-success {
            background: rgba(22,163,74,.12);
            border: 1px solid rgba(74,222,128,.3);
            color: #bbf7d0;
        }

        .invalid-feedback { color: #fca5a5; }

        @media(max-width: 576px) {
            .page-wrapper { padding-top: 42px; }
            .form-body { padding: 22px 18px; }
            .form-heading { padding: 22px 18px; }
        }
    </style>
</head>

<body>

    <nav class="qf-navbar py-3">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="qf-brand">
                <span class="qf-brand-mark">Q</span>QualiForge AI
            </a>

            <a href="{{ route('login') }}" class="qf-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sign in
            </a>
        </div>
    </nav>

    <main class="page-wrapper">

        <div class="intro text-center">
            <div class="eyebrow">Get started with QualiForge AI</div>

            <h1>Let's improve your manufacturing quality.</h1>

            <p>
                Tell us about your organization and quality management needs.
                Our team will review your request and contact you to discuss
                a suitable solution and demonstration.
            </p>
        </div>

        <div class="form-card">

            <div class="form-heading">
                <h2><i class="bi bi-building me-2" style="color:var(--qf-cyan)"></i>
                    Company & Contact Information
                </h2>
                <p>Fields marked with * are required.</p>
            </div>

            <div class="form-body">

                @if (session('success'))
                    <div class="alert alert-success mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <strong>Please review the following information:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('subscription-requests.store') }}">
                    @csrf

                    {{-- Honeypot anti-spam field --}}
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label for="website">Website</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="row g-4">

                        <div class="col-md-6">
                            <label for="company_name" class="form-label">Company Name *</label>
                            <input
                                type="text"
                                id="company_name"
                                name="company_name"
                                class="form-control @error('company_name') is-invalid @enderror"
                                value="{{ old('company_name') }}"
                                maxlength="255"
                                required
                                autocomplete="organization"
                                placeholder="Your company name">
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="contact_name" class="form-label">Contact Person *</label>
                            <input
                                type="text"
                                id="contact_name"
                                name="contact_name"
                                class="form-control @error('contact_name') is-invalid @enderror"
                                value="{{ old('contact_name') }}"
                                maxlength="255"
                                required
                                autocomplete="name"
                                placeholder="Your full name">
                            @error('contact_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Business Email *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                maxlength="255"
                                required
                                autocomplete="email"
                                placeholder="name@company.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                maxlength="30"
                                autocomplete="tel"
                                placeholder="+880 1XXXXXXXXX">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="industry" class="form-label">Industry</label>
                            <select id="industry" name="industry"
                                class="form-select @error('industry') is-invalid @enderror">
                                <option value="">Select industry</option>
                                @foreach ([
                                    'Textile & Garments',
                                    'Food & Beverage',
                                    'Pharmaceuticals',
                                    'Electronics',
                                    'Automotive',
                                    'Plastic & Packaging',
                                    'Steel & Metal',
                                    'Other'
                                ] as $industry)
                                    <option value="{{ $industry }}" @selected(old('industry') === $industry)>
                                        {{ $industry }}
                                    </option>
                                @endforeach
                            </select>
                            @error('industry')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="country" class="form-label">Country</label>
                            <input
                                type="text"
                                id="country"
                                name="country"
                                class="form-control @error('country') is-invalid @enderror"
                                value="{{ old('country', 'Bangladesh') }}"
                                maxlength="100"
                                placeholder="Country">
                            @error('country')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="requirements" class="form-label">
                                Tell us about your requirements
                            </label>
                            <textarea
                                id="requirements"
                                name="requirements"
                                class="form-control @error('requirements') is-invalid @enderror"
                                maxlength="5000"
                                placeholder="Describe your manufacturing operations, quality challenges, or what you would like to explore with QualiForge AI...">{{ old('requirements') }}</textarea>
                            <div class="form-text">
                                Share any relevant information to help us understand your needs.
                            </div>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="privacy-note mb-3">
                                <i class="bi bi-shield-check me-1"></i>
                                Your information will be used only to review this request
                                and contact you about QualiForge AI.
                                Submitting this form does not automatically create an account
                                or activate a subscription.
                            </div>

                            <button type="submit" class="btn-submit w-100">
                                Submit Request
                                <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>

                    </div>
                </form>

            </div>

            <div class="qf-footer">
                © {{ date('Y') }} QualiForge AI. Manufacturing Quality Intelligence.
            </div>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
