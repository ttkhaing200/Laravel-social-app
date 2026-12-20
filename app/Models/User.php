<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password','avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function getInitialAttribute(): string
{
    $name = trim($this->name ?? '');
    if ($name === '') {
        return '?';
    }

    return mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8');
}
    public function posts(){
        return $this->hasMany(Post::class);
    }
     public function comments(){
        return $this->hasMany(Comment::class);
    }
     public function like(){
        return $this->hasMany(Like::class);
    }
}
