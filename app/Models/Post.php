<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function comments()
{
    return $this->hasMany(Comment::class)->latest();

}
public function user(){
    return $this->belongsTo(User::class);
}
public function like(){
    return $this->hasMany(Like::class);
}
public function isLikeBy(?User $user): bool{
    return $user && $this->like->contains("user_id", $user->id);
}
public function share(){
    return $this->hasMany(Share::class);
}
}
