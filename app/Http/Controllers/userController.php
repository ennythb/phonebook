<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

//Controller Logic
// Route::get('/home', function () {
//     $name = 'Eniola Ayelagbe';

//     // With,compact, direct 
//     // return view('home')->with('username', $name);
//     // return view('home', compact('name'));
//     return view('home', ['username' => $name]);
// });


class userController extends Controller
{
    public $username = "Eniola Ayelagbe";
    public $login = true;
    public $studentList = ['Tolu', 'Dara', 'Bola', 'Sunkami', 'Taiwo'];

    public function index()
    {
        // for ($i=0; $i < count($this->studentList); $i++){
        //     echo $this->studentList[$i];
        //     #code...
        // }
        return view("welcome")->with('login', $this->login)->with('students', $this->studentList);
    }

    public function home()
    {
        $name = 'Eniola';

        //With, Compact, direct
        return view('home', ['username' => $name]);
    }

    public function register(Request $req)
    {
        //Verify the information and take it to the database
        $validate = Validator::make($req->all(), [
            'firstname' => ['required', 'max:15'],
            'lastname' => 'required|max:15',
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6']
        ], [
            'password' => 'This is an incorrect password'
        ])->validate();


        // if ($validate->fails()) {
        //     return redirect('/home')->with('errors', $validate->errors())->withInput();

            //view - takes in only the name of the file, with input doesn't work with
            //Redirect - redirect takes in route of the file, works with withInput
        // }

        $full_name = $req->firstname . ' ' . $req->lastname;

        $createUser = User::create([
            'name' => $full_name,
            'email' => $req->email,
            'password' => $req->password
        ]);

        if ($createUser) {
            return view('login');
        } else {
            return view('home')->with('error', 'Error occured during
            signup. Try again.');
        }
        // ORM - object Relational model
    }

    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $req)
    {
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->password === $credentials['password']) {
            return redirect('/home');
        }

        return back()->withErrors(['email' => 'Invalid login credentials'])->withInput();
    }

    public function showLogin() {
        return view('login');
    }

    public function loginUser(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $foundUser = User::where('email',
        $request->email)->first();

        if ($foundUser) {
            //check for password
            $verify = password_verify
            ($request->password, $foundUser->password);

            if ($verify) {
                echo 'Login successful';
            } else{
                return redirect('/login')->with
                ('error', 'Incorrect password. Kindly try again');
            }
            }else {
            return redirect('/login')->withErrors
            ('error', 'User not found. Kindly create an
            account');
            }
    }
    //SPA Application, single page application
    //Model - middleman between controllers and database tables
}
