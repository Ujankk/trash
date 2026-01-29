<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebsitePost extends Model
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
        'categories' => 'array',
        'tags' => 'array'
    ];

    public function getCategoryOptions(): array
    {
        $data = [];
        foreach ($this->categories as $key => $value) {
            $data[$value] = $value;
        }
        return $data;
    }

    public function getTagOptions(): array
    {
        $data = [];
        foreach ($this->tags as $key => $value) {
            $data[$value] = $value;
        }
        return $data;
    }
}
