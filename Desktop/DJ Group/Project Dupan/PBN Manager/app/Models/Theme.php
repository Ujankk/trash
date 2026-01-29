<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Kastanaz\Lutility\Concerns\ProgressableModel;

class Theme extends Model
{
    use HasFactory, HasUuids, ProgressableModel;

     /**
     * The attributes that aren't mass assignable.
     *
     * @var array<string>|bool
     */
    protected $guarded = [];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::deleting(function (Theme $theme) {
            if ($theme->path) {
                Storage::disk('theme')->delete($theme->path);
            }
        });
    }

    public function getDownloadLink(): string
    {
        if ($this->prefer_external) {
            return $this->external_link;
        }
        return Storage::disk('theme')->url($this->path);
    }
}
