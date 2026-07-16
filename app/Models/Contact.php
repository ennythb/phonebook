<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─────────────────────────────────────────────────────────────────────────────
// WHAT IS A MODEL?
//
// A Model is the "middleman" between your PHP code and your database table.
//
// Without a model, you'd have to write raw SQL everywhere:
//   DB::select("SELECT * FROM contacts WHERE id = 1");
//
// With Eloquent (Laravel's ORM), you just write:
//   Contact::find(1);
//
// Laravel automatically knows that the "Contact" model maps to the "contacts"
// table (it pluralizes the class name by convention). Magic!
//
// ORM = Object-Relational Mapping
//   - "Object"   → a PHP object (your Contact instance)
//   - "Relational" → a relational database (MySQL table)
//   - "Mapping"  → Eloquent bridges the two, translating PHP ↔ SQL
// ─────────────────────────────────────────────────────────────────────────────

class Contact extends Model
{
    // ─────────────────────────────────────────────────────────────────────────
    // $fillable — THE SECURITY GUARD
    //
    // This array lists the columns that are ALLOWED to be mass-assigned.
    // "Mass assignment" means passing an entire array of data at once, like:
    //   Contact::create($request->all());
    //
    // Without $fillable, Laravel blocks this entirely (to prevent hackers from
    // injecting unexpected fields like "is_admin = true" into your form data).
    // This protection is called "Mass Assignment Protection".
    //
    // By listing columns here, you're telling Laravel:
    //   "I trust these fields — go ahead and fill them from user input."
    // ─────────────────────────────────────────────────────────────────────────
    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'email',
        'address',
        'category',
    ];

    // ─────────────────────────────────────────────────────────────────────────
    // A HANDY COMPUTED PROPERTY (accessor)
    //
    // This is not a database column — it's a virtual attribute we compute on
    // the fly by combining first_name + last_name.
    //
    // You can call it like: $contact->full_name
    // Laravel sees the "get...Attribute" naming pattern and knows this is
    // an Eloquent "accessor" (a getter).
    // ─────────────────────────────────────────────────────────────────────────
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
