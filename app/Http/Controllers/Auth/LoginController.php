<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:254',
            'password' => 'required|string|max:128',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            Log::channel('security')->notice('auth.login.failed', [
                'event' => 'auth.login.failed',
                'source_ip' => $request->ip(),
            ]);

            return back()->withErrors(['email' => 'ইমেইল বা পাসওয়ার্ড সঠিক নয়।'])->onlyInput('email');
        }

        $request->session()->regenerate();
        Log::channel('security')->info('auth.login.succeeded', [
            'event' => 'auth.login.succeeded',
            'source_ip' => $request->ip(),
            'user_id' => $request->user()?->getAuthIdentifier(),
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
