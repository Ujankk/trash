<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Kastanaz\Lutility\Concerns\ProgressableModel;

class Plugin extends Model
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
        static::deleting(function (Plugin $plugin) {
            if ($plugin->path) {
                Storage::disk('plugin')->delete($plugin->path);
            }
        });
    }

    public function getDownloadLink(): string
    {
        if ($this->prefer_external) {
            return $this->external_link;
        }
        return Storage::disk('plugin')->url($this->path);
    }
}
