<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Share;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(Request $request)
    {
        // $posts = Post::all();

        // return view("post.home", compact('posts'));

        $posts = Post::with(['user', 'like', 'comments.user'])->get()->map(function ($post) {
            $post->feed_type = 'post';
            $post->feed_date = $post->created_at;

            return $post;
        });

        $shares = Share::with(['user', 'post.user', 'post.like', 'post.comments.user'])->get()->map(function ($share) {
            $share->feed_type = 'share';
            $share->feed_date = $share->created_at;

            return $share;
        });

        $feedItems = $posts->concat($shares)->sortByDesc('feed_date')->values();

        return view('post.home', compact('feedItems'));
    }
    public function show(Request $request)
    {
        return view("post.newpost");
    }

    public function store(Request $request)
    {
        $post = new Post();

$post->body=$request->body;


$post->image= $request->image;
$post->user_id=Auth::user()->id;
$image = $request->image;
if($request->image){
    $imagename = time() .".". $request->image->getClientOriginalExtension();
    $request->image->move(public_path("upload"), $imagename);
    $post->image = $imagename;

}
$post->save();
return redirect()->route('posts.index');
    }

public function edit($id)
{
    $post = Post::findOrFail($id);
    return view('post.edit', compact('post'));
}
public function update(Request $request, $id){
    $post = Post::findOrFail($id);
    $post->body=$request->body;
    $image = $request->image;
    if($image){
        $imagename = time() .'.'. $request->image->getClientOriginalExtension();
        $request->image->move(public_path('upload'),$imagename);
        $post->image = $imagename;
    }
    $post->update();
    return redirect()->route('posts.index');
}
public function destroy($id)
{
    $post = Post::findOrFail($id);
    $post->delete();
    return redirect()->route('posts.index');
}

}
