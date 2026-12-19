<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Like $like)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Like $like)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Like $like)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Like $like)
    {
        //
    }
    public function isLike(Post $post){

    $exist = $post->like()->where("user_id", Auth::user()->id)->first();
    if($exist){
        $exist->delete();

    }
    else{
       $post->like()->create(["user_id"=> Auth::user()->id]);
    //    $like =new Like();
    //    $like->user_id = Auth::user()->id;
    //    $like->post_id = $post->id;
    //    $like->save();
    }
    return back();
}
}
