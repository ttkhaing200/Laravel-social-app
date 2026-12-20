<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Share;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShareController extends Controller
{
    public function shareForm(Post $post)
    {
        return view('post.share', compact('post'));
    }

    public function share(Request $request, Post $post)
    {
        $share = new Share();
        $share->body = $request->body;
        $share->user_id = Auth::id();
        $share->post_id = $post->id;

        if ($request->hasFile('image')) {
            $imagename = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('upload'), $imagename);
            $share->image = $imagename;
        }

        $share->save();

        return redirect()->route('posts.index')->with('success', '');
    }
    public function destroy(Share $share)
{
    abort_if($share->user_id !== auth()->id(), 403);

    $share->delete();

    return back()->with('success', 'Share post ကို ဖျက်လိုက်ပါပြီ။');
}
}
