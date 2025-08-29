<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class JournalController extends Controller
{
    // all routes here will require authentication (we'll apply middleware in routes)
    public function index(Request $request)
    {
        // get authenticated user
        $user = $request->user();

        // return an Inertia page and pass the user email as a prop
        return Inertia::render('Journals/Index', [
            'userEmail' => $user->email,
        ]);
    }
}
