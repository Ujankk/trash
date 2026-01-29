<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    public function getLoginUrl(): string
    {
        return str_contains($this->url, 'http') || str_contains($this->url, 'https') ? $this->url . '/wp-login.php' : 'https://' . $this->url . '/wp-login.php';
    }

    public function roles()
    {
        return $this->hasMany(WebsiteRole::class);
    }

    public function users()
    {
        return $this->hasMany(WebsiteUser::class);
    }

    public function posts()
    {
        return $this->hasMany(WebsitePost::class);
    }
}
