<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📒 My Phonebook</title>

    {{-- Bootstrap CSS from CDN — gives us ready-made styling classes --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">

    {{-- Google Fonts — Inter for a clean modern look --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons for the action buttons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ── DESIGN SYSTEM ── */
        :root {
            --primary:        #4f46e5;   /* Indigo — our brand colour */
            --primary-light:  #818cf8;
            --primary-dark:   #3730a3;
            --bg:             #0f172a;   /* Very dark navy background */
            --surface:        #1e293b;   /* Card / surface colour */
            --surface-hover:  #263347;
            --border:         #334155;
            --text:           #e2e8f0;
            --text-muted:     #94a3b8;
            --success:        #10b981;
            --danger:         #ef4444;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--surface) !important;
            border-bottom: 1px solid var(--border);
            padding: 12px 24px;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-light) !important;
            letter-spacing: 0.5px;
        }
        .nav-link { color: var(--text-muted) !important; font-size: 0.9rem; }
        .nav-link:hover { color: var(--text) !important; }
        .nav-link.active { color: var(--primary-light) !important; }

        /* ── PAGE WRAPPER ── */
        .page-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .page-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 4px;
        }

        /* ── ADD CONTACT BUTTON ── */
        .btn-add {
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 10px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: transform 0.15s, box-shadow 0.15s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.5);
            color: #fff;
        }

        /* ── FLASH MESSAGE (success / error) ── */
        .alert-custom {
            border-radius: 10px;
            border: none;
            font-size: 0.9rem;
            padding: 14px 18px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success-custom {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6ee7b7;
        }

        /* ── SEARCH BAR ── */
        .search-wrap {
            margin-bottom: 24px;
        }
        .search-input {
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 10px;
            padding: 10px 16px 10px 42px;
            width: 100%;
            font-size: 0.9rem;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .search-input::placeholder { color: var(--text-muted); }
        .search-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.15);
        }
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1rem;
        }

        /* ── CONTACT CARD TABLE ── */
        .contacts-table-wrap {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        table.contacts-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Table Header */
        .contacts-table thead th {
            background: rgba(79, 70, 229, 0.12);
            color: var(--primary-light);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        /* Table Rows */
        .contacts-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        .contacts-table tbody tr:last-child { border-bottom: none; }
        .contacts-table tbody tr:hover { background: var(--surface-hover); }

        .contacts-table tbody td {
            padding: 14px 20px;
            font-size: 0.9rem;
            color: var(--text);
            vertical-align: middle;
        }

        /* Avatar circle — generated from initials */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #fff;
            flex-shrink: 0;
        }

        .contact-name-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .contact-name {
            font-weight: 600;
        }

        /* Category badge */
        .badge-category {
            display: inline-block;
            background: rgba(79, 70, 229, 0.18);
            color: var(--primary-light);
            border-radius: 20px;
            padding: 3px 12px;
            font-size: 0.78rem;
            font-weight: 500;
        }

        /* Action Buttons */
        .btn-delete {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            border-radius: 8px;
            padding: 5px 12px;
            font-size: 0.82rem;
            cursor: pointer;
            transition: background 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.25);
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
            color: var(--text-muted);
        }
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 16px;
            opacity: 0.4;
        }
        .empty-state h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--text);
        }

        /* ── STATS BAR ── */
        .stats-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .stat-pill {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .stat-pill .stat-value {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary-light);
        }
    </style>
</head>
<body>

{{--
    ─────────────────────────────────────────────────────────────────────────────
    BLADE TEMPLATE BASICS

    Blade is Laravel's templating engine. It lets you write PHP logic inside
    your HTML files using simple, readable syntax:

    {{ $variable }}         → Echo/print a variable (auto-escapes HTML for safety)
    {!! $variable !!}       → Echo without escaping (only use for trusted data!)
    @if / @elseif / @else   → Conditional blocks
    @foreach / @endforeach  → Loops
    @csrf                   → Generates a hidden security token field (required in forms)
    @method('DELETE')       → Spoofs an HTTP method since HTML forms only support GET/POST
    ─────────────────────────────────────────────────────────────────────────────
--}}

{{-- ── NAVBAR ── --}}
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="/">📒 PhoneBook App</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    {{-- route('phonebook.index') generates the URL for our named route --}}
                    <a class="nav-link active" href="{{ route('phonebook.index') }}">Phonebook</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ── MAIN CONTENT ── --}}
<div class="page-wrapper">

    {{-- ── PAGE HEADER ── --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">📒 My Phonebook</h1>
            <p class="page-subtitle">All your contacts in one place</p>
        </div>
        {{-- Link to the "Add New Contact" form --}}
        <a href="{{ route('phonebook.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Add Contact
        </a>
    </div>

    {{--
        ── FLASH MESSAGE ──
        @session('success') checks if a flash message named 'success' exists
        in the session. Remember: flash messages only last for ONE request.
        After the ContactController redirected here with ->with('success', '...'),
        this block reads that message and then it disappears forever.
    --}}
    @if(session('success'))
        <div class="alert-custom alert-success-custom">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── STATS BAR ── --}}
    <div class="stats-bar">
        <div class="stat-pill">
            <i class="bi bi-people" style="color: var(--primary-light)"></i>
            <span>Total Contacts</span>
            {{-- $contacts is the collection passed from the controller --}}
            {{-- ->count() counts how many records are in the collection --}}
            <span class="stat-value">{{ $contacts->count() }}</span>
        </div>
    </div>

    {{-- ── SEARCH ── --}}
    <div class="search-wrap position-relative">
        <i class="bi bi-search search-icon"></i>
        <input
            type="text"
            id="searchInput"
            class="search-input"
            placeholder="Search by name, phone, email…"
        >
    </div>

    {{-- ── CONTACTS TABLE ── --}}
    <div class="contacts-table-wrap">

        {{--
            @if / @else / @endif — just like PHP's if/else but cleaner.
            $contacts->isEmpty() returns true if no contacts exist in the database.
        --}}
        @if($contacts->isEmpty())
            {{-- Show a friendly empty state when there are no contacts yet --}}
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>No contacts yet</h3>
                <p>Add your first contact to get started.</p>
                <a href="{{ route('phonebook.create') }}" class="btn-add" style="display:inline-flex; margin-top: 16px;">
                    <i class="bi bi-plus-lg"></i> Add Contact
                </a>
            </div>
        @else
            <table class="contacts-table" id="contactsTable">
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Category</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    {{--
                        @foreach loops through the $contacts collection.
                        Each iteration gives us one $contact object.
                        We can access its properties with $contact->first_name etc.
                        (These match the column names in our migration.)
                    --}}
                    @foreach($contacts as $contact)
                        <tr class="contact-row">
                            {{-- Name Column with Avatar --}}
                            <td>
                                <div class="contact-name-wrap">
                                    {{-- Generate initials for the avatar --}}
                                    <div class="avatar">
                                        {{-- substr() gets the first character; strtoupper makes it capital --}}
                                        {{ strtoupper(substr($contact->first_name, 0, 1)) }}{{ strtoupper(substr($contact->last_name, 0, 1)) }}
                                    </div>
                                    <span class="contact-name">
                                        {{-- $contact->full_name uses the accessor we defined in the Model --}}
                                        {{ $contact->full_name }}
                                    </span>
                                </div>
                            </td>

                            {{-- Phone Column --}}
                            <td>
                                <a href="tel:{{ $contact->phone_number }}"
                                   style="color: var(--primary-light); text-decoration: none; font-weight: 500;">
                                    <i class="bi bi-telephone"></i> {{ $contact->phone_number }}
                                </a>
                            </td>

                            {{-- Email Column --}}
                            <td style="color: var(--text-muted);">
                                {{-- ?? is the null coalescing operator: if email is null, show '—' --}}
                                {{ $contact->email ?? '—' }}
                            </td>

                            {{-- Address Column --}}
                            <td style="color: var(--text-muted); max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $contact->address ?? '—' }}
                            </td>

                            {{-- Category Column --}}
                            <td>
                                @if($contact->category)
                                    <span class="badge-category">{{ $contact->category }}</span>
                                @else
                                    <span style="color: var(--text-muted);">—</span>
                                @endif
                            </td>

                            {{-- Delete Action --}}
                            <td>
                                {{--
                                    HTML forms only support GET and POST methods.
                                    To send a DELETE request (as REST conventions require),
                                    we use a hidden input: @method('DELETE')
                                    This tells Laravel to treat this POST as a DELETE.

                                    @csrf generates: <input type="hidden" name="_token" value="...">
                                    This is a security token Laravel checks on every POST/DELETE/PUT
                                    request to prevent CSRF attacks (Cross-Site Request Forgery).
                                    Without it, Laravel rejects the request with a 419 error.
                                --}}
                                <form
                                    action="{{ route('phonebook.destroy', $contact->id) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Delete {{ $contact->full_name }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        <i class="bi bi-trash3"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

{{-- Bootstrap JS bundle --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

<script>
    // ── LIVE SEARCH ──
    // Pure JavaScript filter — no page reload needed.
    // Reads each row's text content and hides rows that don't match the query.
    const searchInput = document.getElementById('searchInput');
    const rows        = document.querySelectorAll('.contact-row');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();

        rows.forEach(row => {
            // Check if ANY text in the row contains the search query
            const rowText = row.textContent.toLowerCase();
            // Toggle the row's visibility
            row.style.display = rowText.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>
