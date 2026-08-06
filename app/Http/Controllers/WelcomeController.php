<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function index(Request $request):Response
    {
        $posts = Post::with('author')->lastet()->get();

        return Inertia::render('Welcome',[
            'posts'=>$posts,
            'canRegister'=>config('services.registration.enabled',true)
        ]);
    }
}
