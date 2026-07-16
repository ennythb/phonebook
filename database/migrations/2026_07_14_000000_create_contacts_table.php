<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// ─────────────────────────────────────────────────────────────────────────────
// WHAT IS A MIGRATION?
//
// Think of a migration as a "version control system" for your database.
// Instead of manually logging into MySQL and typing SQL commands like:
//   CREATE TABLE contacts (id INT, name VARCHAR(100), ...);
// you write PHP code here, and Laravel runs it for you with:
//   php artisan migrate
//
// The beauty: any teammate (or future you) can run the same command and get
// the exact same database structure. No more "it works on my machine" chaos.
// ─────────────────────────────────────────────────────────────────────────────

// This class MUST extend Migration — that's the Laravel base class that gives
// us the `up()` and `down()` lifecycle methods.
return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * `up()` is called when you run: php artisan migrate
     * This is where you DEFINE what your table should look like.
     */
    public function up(): void
    {
        // Schema::create() tells Laravel:
        //   "Hey, create a brand new table named 'contacts'."
        // The second argument is a closure (anonymous function) that receives
        // a $table Blueprint object — think of it as a "table builder" tool.
        Schema::create('contacts', function (Blueprint $table) {

            // $table->id() is a shortcut that creates:
            //   - An auto-incrementing UNSIGNED BIGINT column named "id"
            //   - Sets it as the PRIMARY KEY
            // Every row in the table gets a unique number automatically.
            $table->id();

            // $table->string('column_name') creates a VARCHAR(255) column.
            // These store text — names, phone numbers, email addresses, etc.
            $table->string('first_name');
            $table->string('last_name');

            // Phone number stored as a string (not a number!) because:
            // - Numbers starting with 0 would lose the leading zero if stored as INT
            // - Phone numbers can have +, -, (, ) characters
            $table->string('phone_number');

            // ->nullable() means this column is OPTIONAL — the row can be
            // saved even if the user leaves the email field blank.
            $table->string('email')->nullable();

            // A longer text field for addresses (more than 255 characters possible)
            $table->text('address')->nullable();

            // A short label to group contacts, e.g. "Family", "Work", "Friend"
            $table->string('category')->nullable();

            // $table->timestamps() automatically creates TWO columns:
            //   - created_at: set automatically when a record is first inserted
            //   - updated_at: updated automatically every time a record is changed
            // Laravel's Eloquent ORM manages these for you — you never touch them.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * `down()` is called when you run: php artisan migrate:rollback
     * It should UNDO exactly what `up()` did.
     * This is your "undo button" — drop the table and go back to before.
     */
    public function down(): void
    {
        // Schema::dropIfExists() deletes the table only if it exists,
        // preventing an error if you roll back before the table was created.
        Schema::dropIfExists('contacts');
    }
};
