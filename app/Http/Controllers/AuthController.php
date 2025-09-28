<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use App\Models\Cliente; 

class AuthController extends Controller
{
    // This method shows the login page.
    public function showSignUp(){
        return view('signUp'); 
    }

    // This method handles the sign-up process for new users.
    public function signUp(Request $request){
        
        // Validate the incoming request data.
        $request->validate([
            'name' => 'required|string|max:120',
            'lastname' => 'required|string|max:120',
            'phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:155|unique:clientes,email',
            'address' => 'nullable|string|max:155',
            'password' => 'required|string|min:5|confirmed',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Create a new user instance and save it to the database.
        $cliente = new Cliente();
        $cliente->name = $request->name;
        $cliente->lastname = $request->lastname;
        $cliente->phone = $request->phone;
        $cliente->email = $request->email;
        $cliente->address = $request->address;
        // Hash the password before saving it.
        $cliente->password = Hash::make($request->password); 
        
        // Handle profile picture upload if provided.
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);
            $cliente->picture = 'uploads/' . $filename;
        }

        $cliente->save();

        return redirect('/signIn')->with('success', 'Registration successful! Please log in.');
    }


    // This method shows the login page.
    public function showSignIn(){
        return view('signIn'); 
    }

    // This method handles the login process for users.
    public function signIn(Request $request){
        $request->validate([
            'email' => 'required|email|max:155',
            'password' => 'required|string|min:5',
        ]);

        // Retrieve the credentials from the request.
        $cliente = Cliente::where('email', $request->email)->first();

        if ($cliente && Hash::check($request->password, $cliente->password)) {
            // If the credentials are valid, log the user in.
            Auth::login($cliente);
            $request->session()->put('cliente_id', $cliente->id);
            $request->session()->put('cliente_name', $cliente->name);
            $request->session()->put('cliente_picture', $cliente->picture);

            return redirect('/')->with('success', 'Welcome back!');
        }

        // If the credentials are invalid, redirect back with an error message.
        return back()->with('error', 'Invalid credentials. Please try again.');
    }


    // This method handles user logout.
    public function signOut(Request $request)
    {
        // Cierra sesión y limpia la sesión
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Session closed successfully.');
    }
}


