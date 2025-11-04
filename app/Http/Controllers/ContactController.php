<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    // Footer mini form: one-line message (email auto from user if logged-in)
    public function footer(Request $request)
    {
        // use a separate error bag so it doesn’t conflict with other forms
        $v = Validator::make($request->all(), [
            'message' => 'required|string|max:4000',
            'email'   => 'nullable|email|max:255',
            'nom'     => 'nullable|string|max:255',
        ]);
        $v->validateWithBag('footer');

        $user = Auth::user();

        ContactMessage::create([
            'user_id' => $user?->id,                                   // nullable
            'nom'     => $request->input('nom')
                          ?: trim(($user->prenom ?? '').' '.($user->nom ?? '')) ?: null,
            'email'   => $request->input('email') ?: ($user->email ?? null),
            'message' => $request->input('message'),
        ]);

        return back()->with('footer_success', 'Merci ! Votre message a bien été envoyé.');
}
}