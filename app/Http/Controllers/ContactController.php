<?php

namespace App\Http\Controllers;

use App\Models\Contact;         // Import our Contact model so we can use it here
use Illuminate\Http\Request;    // Import Request — carries all form data sent by the browser

// ─────────────────────────────────────────────────────────────────────────────
// WHAT IS A CONTROLLER?
//
// A Controller is the "brain" of your feature. It:
//   1. Receives a request from the browser (via a Route)
//   2. Talks to the Model to read/write data from the database
//   3. Returns a View (the HTML page) back to the browser
//
// Think of it like a restaurant:
//   - Route    = the front door / waiter (directs traffic)
//   - Controller = the kitchen manager (decides what to do)
//   - Model    = the fridge/pantry (stores the data)
//   - View     = the plated dish sent back to the customer
// ─────────────────────────────────────────────────────────────────────────────

class ContactController extends Controller
{
    /**
     * INDEX — Show the phonebook list
     *
     * This runs when a user visits: GET /phonebook
     * It fetches all contacts from the database and passes them to the view.
     */
    public function index()
    {
        // Contact::latest() fetches all rows from the "contacts" table,
        // ordered by "created_at" descending (newest contacts appear first).
        //
        // ->get() actually EXECUTES the SQL query and returns a Collection
        // (think of a Collection as a supercharged PHP array with extra methods).
        //
        // Behind the scenes, Eloquent runs:
        //   SELECT * FROM contacts ORDER BY created_at DESC;
        $contacts = Contact::latest()->get();

        // return view('phonebook.index', [...])
        //   - 'phonebook.index' → loads the file: resources/views/phonebook/index.blade.php
        //   - The second argument is an array of data to pass INTO the view.
        //     The key 'contacts' becomes the variable $contacts inside the blade file.
        return view('phonebook.index', ['contacts' => $contacts]);
    }

    /**
     * CREATE — Show the "Add New Contact" form
     *
     * This runs when a user visits: GET /phonebook/create
     * We just return the blank form — no database interaction needed.
     */
    public function create()
    {
        // Simply load and return the form view.
        // No data needs to be passed — the form starts empty.
        return view('phonebook.create');
    }

    /**
     * STORE — Save a new contact to the database
     *
     * This runs when the user SUBMITS the "Add New Contact" form: POST /phonebook
     *
     * Laravel automatically injects the Request object here, which contains
     * everything the user typed into the form (name, phone, email, etc.)
     */
    public function store(Request $request)
    {
        // ─────────────────────────────────────────────────────────────────────
        // STEP 1: VALIDATE
        //
        // Before we save anything, we check the data is correct.
        // $request->validate() checks each field against the rules.
        // If any rule FAILS, Laravel automatically redirects back to the form
        // and flashes the error messages — you don't have to do that manually.
        //
        // Rule breakdown:
        //   'required'   → the field must not be empty
        //   'string'     → must be plain text
        //   'max:15'     → no more than 15 characters
        //   'nullable'   → this field is optional (can be left blank)
        //   'email'      → must look like a valid email address
        // ─────────────────────────────────────────────────────────────────────
        $request->validate([
            'first_name'   => 'required|string|max:50',
            'last_name'    => 'required|string|max:50',
            'phone_number' => 'required|string|max:20',
            'email'        => 'nullable|email|max:100',
            'address'      => 'nullable|string|max:255',
            'category'     => 'nullable|string|max:50',
        ]);

        // ─────────────────────────────────────────────────────────────────────
        // STEP 2: SAVE TO DATABASE
        //
        // Contact::create() is an Eloquent method that:
        //   1. Creates a new Contact object in memory
        //   2. Fills it with the provided data (only columns listed in $fillable)
        //   3. Runs INSERT INTO contacts (...) VALUES (...) behind the scenes
        //   4. Returns the newly created Contact object (with its new id)
        //
        // $request->only([...]) is safer than $request->all() because it
        // picks ONLY the fields we explicitly name — ignoring anything extra
        // the user might have injected into the request.
        // ─────────────────────────────────────────────────────────────────────
        Contact::create($request->only([
            'first_name',
            'last_name',
            'phone_number',
            'email',
            'address',
            'category',
        ]));

        // ─────────────────────────────────────────────────────────────────────
        // STEP 3: REDIRECT WITH A SUCCESS MESSAGE
        //
        // redirect()->route('phonebook.index') → sends the user to the phonebook list
        // ->with('success', '...') → flashes a one-time message to the session.
        //
        // A "flash message" is data stored in the session that only survives
        // for ONE request. After you read it once (in the view), it disappears.
        // This is how you show "Contact saved!" without it reappearing on reload.
        // ─────────────────────────────────────────────────────────────────────
        return redirect()->route('phonebook.index')->with('success', 'Contact added successfully!');
    }

    /**
     * DESTROY — Delete a contact from the database
     *
     * This runs when the user clicks "Delete": DELETE /phonebook/{contact}
     *
     * Laravel's "Route Model Binding" is used here — instead of receiving a
     // plain integer $id, Laravel automatically finds the Contact record in the
     // database that matches the {contact} segment in the URL, and injects it
     // directly as a Contact object. No manual Contact::find($id) needed!
     */
    public function destroy(Contact $contact)
    {
        // ->delete() runs: DELETE FROM contacts WHERE id = ?
        $contact->delete();

        // Redirect back to the phonebook list with a goodbye message
        return redirect()->route('phonebook.index')->with('success', 'Contact deleted.');
    }
}
