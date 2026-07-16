<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Contact — Phonebook</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary:        #4f46e5;
            --primary-light:  #818cf8;
            --bg:             #0f172a;
            --surface:        #1e293b;
            --border:         #334155;
            --text:           #e2e8f0;
            --text-muted:     #94a3b8;
            --danger:         #f87171;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: var(--surface) !important;
            border-bottom: 1px solid var(--border);
            padding: 12px 24px;
        }
        .navbar-brand { font-weight: 700; color: var(--primary-light) !important; }
        .nav-link { color: var(--text-muted) !important; font-size: 0.9rem; }
        .nav-link:hover { color: var(--text) !important; }

        /* Form Card */
        .form-card-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: calc(100vh - 64px);
            padding: 48px 24px;
        }

        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            width: 100%;
            max-width: 560px;
            padding: 40px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            animation: slideUp 0.35s ease both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-card-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .form-card-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
        }
        .form-card-title {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .form-card-subtitle {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 4px;
        }

        /* Form Fields */
        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder { color: var(--text-muted); }
        .form-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
        }
        /* Red border if validation failed */
        .form-input.is-invalid { border-color: var(--danger); }

        /* Validation Error Messages */
        .field-error {
            color: var(--danger);
            font-size: 0.8rem;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Two-column grid for first/last name */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            margin-top: 8px;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.5);
        }

        /* Back Link */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 20px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            transition: color 0.15s;
        }
        .back-link:hover { color: var(--primary-light); }

        /* Category Select */
        select.form-input option {
            background: var(--surface);
        }

        @media (max-width: 480px) {
            .grid-2 { grid-template-columns: 1fr; }
            .form-card { padding: 28px 20px; }
        }
    </style>
</head>
<body>

{{-- ── NAVBAR ── --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">📒 PhoneBook App</a>
        <ul class="navbar-nav me-auto" style="flex-direction: row; gap: 16px; margin-left: 24px;">
            <li class="nav-item">
                <a class="nav-link" href="/">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('phonebook.index') }}">Phonebook</a>
            </li>
        </ul>
    </div>
</nav>

{{-- ── FORM CARD ── --}}
<div class="form-card-wrapper">
    <div class="form-card">

        {{-- Card Header --}}
        <div class="form-card-header">
            <div class="form-card-icon">👤</div>
            <h1 class="form-card-title">Add New Contact</h1>
            <p class="form-card-subtitle">Fill in the details below to save a contact</p>
        </div>

        {{--
            ── THE FORM ──
            action="{{ route('phonebook.store') }}" → the form submits to POST /phonebook
            method="POST" → sends data in the HTTP request body (not visible in the URL)

            IMPORTANT: @csrf must be inside every form that's not GET.
            Laravel generates a unique token per session and checks it on submission.
            This prevents Cross-Site Request Forgery (CSRF) attacks — where a malicious
            website tricks your logged-in users into submitting forms without knowing it.
        --}}
        <form action="{{ route('phonebook.store') }}" method="POST" novalidate>
            @csrf

            {{-- ── FIRST & LAST NAME (side by side) ── --}}
            <div class="grid-2">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    {{--
                        old('first_name') → if validation fails and the user is
                        redirected back to this form, old() repopulates the field
                        with the value they already typed. Great UX — no re-typing!
                    --}}
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        class="form-input {{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                        placeholder="e.g. Eniola"
                        value="{{ old('first_name') }}"
                    >
                    {{--
                        $errors is a special Blade variable that is ALWAYS available.
                        Laravel automatically populates it when validation fails.
                        ->has('field') checks if there's an error for that field.
                        ->first('field') returns the first error message for it.
                    --}}
                    @error('first_name')
                        <p class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        class="form-input {{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                        placeholder="e.g. Ayelagbe"
                        value="{{ old('last_name') }}"
                    >
                    @error('last_name')
                        <p class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ── PHONE NUMBER ── --}}
            <div class="form-group">
                <label for="phone_number">Phone Number *</label>
                <input
                    type="tel"
                    id="phone_number"
                    name="phone_number"
                    class="form-input {{ $errors->has('phone_number') ? 'is-invalid' : '' }}"
                    placeholder="e.g. +234 800 000 0000"
                    value="{{ old('phone_number') }}"
                >
                @error('phone_number')
                    <p class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- ── EMAIL (optional) ── --}}
            <div class="form-group">
                <label for="email">Email <span style="color: var(--text-muted); font-weight: 400;">(optional)</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="e.g. eniola@example.com"
                    value="{{ old('email') }}"
                >
                @error('email')
                    <p class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- ── ADDRESS (optional) ── --}}
            <div class="form-group">
                <label for="address">Address <span style="color: var(--text-muted); font-weight: 400;">(optional)</span></label>
                <textarea
                    id="address"
                    name="address"
                    rows="2"
                    class="form-input {{ $errors->has('address') ? 'is-invalid' : '' }}"
                    placeholder="e.g. 12 Broad Street, Lagos"
                >{{ old('address') }}</textarea>
                @error('address')
                    <p class="field-error"><i class="bi bi-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            {{-- ── CATEGORY (optional) ── --}}
            <div class="form-group">
                <label for="category">Category <span style="color: var(--text-muted); font-weight: 400;">(optional)</span></label>
                <select
                    id="category"
                    name="category"
                    class="form-input"
                >
                    {{-- old('category') repopulates the selected option if the form is returned --}}
                    <option value="" {{ old('category') == '' ? 'selected' : '' }}>— Select category —</option>
                    <option value="Family"    {{ old('category') == 'Family'    ? 'selected' : '' }}>👨‍👩‍👧 Family</option>
                    <option value="Friend"    {{ old('category') == 'Friend'    ? 'selected' : '' }}>👋 Friend</option>
                    <option value="Work"      {{ old('category') == 'Work'      ? 'selected' : '' }}>💼 Work</option>
                    <option value="School"    {{ old('category') == 'School'    ? 'selected' : '' }}>🎓 School</option>
                    <option value="Emergency" {{ old('category') == 'Emergency' ? 'selected' : '' }}>🚨 Emergency</option>
                    <option value="Other"     {{ old('category') == 'Other'     ? 'selected' : '' }}>📌 Other</option>
                </select>
            </div>

            {{-- ── SUBMIT BUTTON ── --}}
            <button type="submit" class="btn-submit">
                <i class="bi bi-person-plus-fill"></i> Save Contact
            </button>
        </form>

        {{-- Back link --}}
        <a href="{{ route('phonebook.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Back to Phonebook
        </a>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>
</html>
