<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempTheme extends Model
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
        'author' => 'array',
        'parent' => 'array',
    ];

    /**
     * Set data rows
     *
     * @param array $data
     * @return void
     */
    public static function setData(array $data)
    {
        foreach ($data as $theme) {
            self::updateOrCreate([
                'slug' => $theme['slug'],
            ], [
                'name' => $theme['name'],
                'version' => $theme['version'],
                'preview_url' => $theme['preview_url'],
                'author' => $theme['author'],
                'screenshot_url' => $theme['screenshot_url'],
                'rating' => $theme['rating'],
                'num_ratings' => $theme['num_ratings'],
                'homepage' => $theme['homepage'],
                'description' => $theme['description'],
                'template' => $theme['template'] ?? null,
                'parent' => $theme['parent'] ?? null,
                'requires' => $theme['requires'],
                'requires_php' => $theme['requires_php'],
                'is_commercial' => $theme['is_commercial'],
                'external_support_url' => $theme['external_support_url'],
                'is_community' => $theme['is_community'],
                'external_repository_url' => $theme['external_repository_url'],
                'download_link' => $theme['download_link'] ?? null
            ]);
        }
    }

    public function getDownloadLink(): string|null
    {
        return $this->download_link;
    }
}
