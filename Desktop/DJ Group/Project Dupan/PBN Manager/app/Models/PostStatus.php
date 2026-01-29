<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PostStatus extends Model
{
    use \Sushi\Sushi, HasUuids;

    protected $rows = [
        [
            'slug' => 'publish',
            'name' => 'Publish',
        ],
        [
            'slug' => 'pending',
            'name' => 'Pending',
        ],
        [
            'slug' => 'draft',
            'name' => 'Draft',
        ],
        [
            'slug' => 'private',
            'name' => 'Private',
        ],
        [
            'slug' => 'trash',
            'name' => 'Trash',
        ],
    ];
}
