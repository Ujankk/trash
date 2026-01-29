<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostCategory extends Model
{
    use HasFactory, HasUuids;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * Bulk create category
     *
     * @param array $categories
     * @return array
     */
    public static function bulkCreate(array $categories): array
    {
        $data = [];

        foreach ($categories as $category) {
            $row = self::updateOrCreate([
                'slug' => Str::slug($category)
            ], [
                'name' => $category
            ]);

            $data[$row->slug] = $row->slug;
        }

        return array_values($data);
    }
}
