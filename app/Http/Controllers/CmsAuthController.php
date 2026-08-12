<?php

namespace App\Http\Controllers;

use App\Services\TrackxApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CmsAuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, TrackxApi $api): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $result = $api->login($credentials['email'], $credentials['password']);
        if (! $result['ok']) {
            return back()->withInput($request->except('password'))->withErrors(['email' => $result['message']]);
        }

        Session::put('cms_user', $result['user']);
        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('cms_user');
        $request->session()->regenerateToken();
        return redirect()->route('cms.login');
    }
}
