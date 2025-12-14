<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use App\Models\User;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'icno' => 'required |digits:12',
    //     ]);

    //     // We will send the password reset link to this user. Once we have attempted
    //     // to send the link, we will examine the response then see the message we
    //     // need to show to the user. Finally, we'll send out a proper response.
    //     $status = Password::sendResetLink(
    //         $request->only('email', 'username')
    //     );

    //     return $status == Password::RESET_LINK_SENT
    //                 ? back()->with('status', __($status))
    //                 : back()->withInput($request->only('email', 'username'))
    //                         ->withErrors(['email' => __($status)]);
    // }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);
    
        // Retrieve the user by email (you may adjust this based on your data structure)
        $user = User::where('email', $request->email)
                    ->first();
    
        if (!$user) {
            return back()->withErrors(['email' => 'Pengguna tidak ditemui dengan emel yang diberikan.']);
        }
    
        // Send the password reset link to the updated email
        $status = Password::sendResetLink(
            ['email' => $user->email] // Ensure we use the updated email
        );
    
        return $status == Password::RESET_LINK_SENT
                    ? back()->with('email_success', 'Link reset kata laluan berjaya dihantar ke emel anda !!')
                    : back()->withInput($request->only('email', 'new_email'))
                            ->withErrors(['email' => __($status)]);
    }
    
}
