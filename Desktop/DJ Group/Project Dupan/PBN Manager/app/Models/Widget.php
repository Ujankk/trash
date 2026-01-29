<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Widget extends Model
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
        'format' => 'array',
    ];

    public function getBlock()
    {
        $container = [];
        $block = [];
        $inc = 2;

        foreach ($this->format as $format) {
            $base = BaseWidget::where('name', $format['name'])->first();
            $content = $base->format($format['label'], $format['description'] ?? null);
            $container[$base->number] = $content;

            $block[] = "block-{$base->number}";
            $inc++;
        }

        $container["_multiwidget"] = 1;

        return [
            'container' => $container,
            'block' => $block
        ];
    }
}
