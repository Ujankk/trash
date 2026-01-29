<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempPlugin extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'requires_plugins' => 'array',
        'ratings' => 'array',
        'tags' => 'array',
        'icons' => 'array',
    ];

    /**
     * Set data rows
     *
     * @param array $data
     * @return void
     */
    public static function setData(array $data)
    {
        foreach ($data as $plugin) {
            self::updateOrCreate([
                'slug' => $plugin['slug'],
            ], [
                'name' => $plugin['name'],
                'author' => $plugin['author'],
                'author_profile' => $plugin['author_profile'],
                'requires' => $plugin['requires'],
                'tested' => $plugin['tested'],
                'requires_php' => $plugin['requires_php'],
                'requires_plugins' => $plugin['requires_plugins'],
                'rating' => $plugin['rating'],
                'ratings' => $plugin['ratings'],
                'num_ratings' => $plugin['num_ratings'],
                'support_threads' => $plugin['support_threads'],
                'support_threads_resolved' => $plugin['support_threads_resolved'],
                'active_installs' => $plugin['active_installs'],
                'downloaded' => $plugin['downloaded'],
                'last_updated' => $plugin['last_updated'],
                'added' => $plugin['added'],
                'homepage' => $plugin['homepage'],
                'short_description' => $plugin['short_description'],
                'description' => $plugin['description'],
                'tags' => $plugin['tags'],
                'donate_link' => $plugin['donate_link'],
                'icons' => $plugin['icons'],
                'download_link' => $plugin['download_link'],
            ]);
        }
    }

    public function getDownloadLink(): string
    {
        return $this->download_link;
    }
}
