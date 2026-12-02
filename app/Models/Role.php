<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    // Helpers
    public static function getAdmin()
    {
        return self::where('slug', 'admin')->first();
    }

    public static function getUser()
    {
        return self::where('slug', 'user')->first();
    }

    public function isAdmin()
    {
        return $this->slug === 'admin';
    }
}