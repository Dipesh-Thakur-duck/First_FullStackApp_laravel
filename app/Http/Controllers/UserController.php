<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request){
        $incomingFields = $request -> validate([
            'name'=>['required','min:3', 'max:30', Rule::unique('users','name')],
            'email' => ['required', 'email', Rule::unique('users','email')],
            'password' => ['required','min:8', 'max:200'],
            'phone'=>['required','min:7','max:15'],
            'address'=>['required','min:3','max:100'],
            'gender'=>['required'],
            'image'=>['nullable','string','max:255'],
        ]);

        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        auth()->login($user);

        return redirect('/');
    }

    public function login(Request $request){
        $incomingFields = $request -> validate([
            'fullname_login'=>['required'],
            'login_password'=>['required']
        ]);

        if (auth()->attempt([
            'name' => $incomingFields['fullname_login'],
            'password' => $incomingFields['login_password']])){
            $request->session()->regenerate();
            return redirect('/');
        }
    }
    public function logout(){
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }

    public function edit()
    {
        // Show the edit profile form
        $user = auth()->user(); // Get current logged-in user
        return view('edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Validate the incoming request
        $validated = $request->validate([
            'name' => 'required|min:3|max:30',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|min:7|max:15',
            'address' => 'required|min:3|max:100',
            'gender' => 'required',
            'image' => 'nullable|image|max:2048' // optional, max 2MB
        ]);

        // Handle image upload if a new image is uploaded
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename); // Save to public/images
            $validated['image'] = 'images/' . $filename;
        }

        // Update user
        $user->update($validated);

        return redirect('/')->with('success', 'Profile updated successfully!');
    }

    public function destroy(Request $request)
    {
        $user = auth()->user(); // Get logged-in user

        auth()->logout(); // Log out the user
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete(); // Delete the user from the database

        return redirect('/')->with('success', 'Your profile has been deleted successfully!');
    }


}
