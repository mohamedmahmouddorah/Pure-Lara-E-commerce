<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Helpers\CartHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    /**
     * Process login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if (!$user->is_active) {
                return back()->with('error', 'This account is currently inactive.');
            }

            Auth::login($user);

            // Sync cart from cookie to session
            $cookieCart = Cookie::get('cart');
            if ($cookieCart) {
                $cart = json_decode($cookieCart, true);
                if (is_array($cart)) {
                    session(['cart' => $cart]);
                    CartHelper::saveCart($cart);
                }
            }

            return redirect()->route('home');
        }

        return back()->with('error', 'Invalid email or password!');
    }

    /**
     * Show register form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Process registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'national_id' => 'required|string|size:14',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:buyer,seller',
        ]);

        // Check national_id uniqueness per role
        $exists = User::where('national_id', $request->national_id)
            ->where('role', $request->role)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', "This National ID is already registered as a {$request->role}!");
        }

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'national_id' => $request->national_id,
            'phone' => $request->phone,
            'role' => $request->role,
            'is_active' => 1,
        ]);

        return redirect()->route('login')->with('success', 'Account created successfully! Please login.');
    }

    /**
     * Logout
     */
    public function logout()
    {
        Auth::logout();
        session()->forget('cart');
        Cookie::queue(Cookie::forget('cart'));
        return redirect()->route('login');
    }
}
