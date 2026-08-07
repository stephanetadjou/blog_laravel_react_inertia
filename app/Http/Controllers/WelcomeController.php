<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function index(Request $request):Response
    {
        $posts = Post::with('author')->latest()->get();


        return Inertia::render('Welcome',[
            //'auth'=>Auth::user(),
            'posts'=>$posts,
            'canRegister'=>config('services.registration.enabled',true)
        ]);
    }
}
