<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $validateData = $req->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',

        ]);

        $user = JWTAuth::parseToken()->authenticate();

        $validateData['user_id'] = $user->id;
        $post = Post::create($validateData);

        return response()->json(['message' => "post create successfully", 'post' => $post], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $post = Post::findOrFail($id);
        return response()->json(['message' => "this is your search post :", "post" => $post], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return response()->json(['message' => "user delete successfully", 'user' => $post], 200);
    }
}
