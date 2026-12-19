<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request,Post $post)
    {
        // $request->validate([
        //     'comment' => 'required|string|max:1000',
        // ]);

        // Comment::create([
        //     'post_id' => $post,
        //     'user_id' => Auth::id(),
        //     'body'    => $request->comment,
        // ]);
        // return back()->with('succes');
        $comment =new Comment();
        $comment->body = $request->comment;
        $comment->user_id = Auth::user()->id;
        $comment->post_id = $post->id;
        $comment->save();
        return redirect()->route("posts.index")->with("success","");





    }
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->route("posts.index")->with("success","");
    }
}
