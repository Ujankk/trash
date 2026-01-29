<?php

namespace App\Models;

use App\Models\PostTag;
use Illuminate\Support\Str;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory, HasUuids;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        // static::registerModelEvent('trigger', function(Post $post) {
        //     self::checkLockedStatus($post);
        // });

        static::deleted(function (Post $post) {
            if ($post->featured_image_file) {
                Storage::disk('image')->delete($post->featured_image_file);
            }
        });

        static::addGlobalScope('unlocked', function (Builder $builder) {
            $builder->where('is_locked', false);
        });
    }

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
        'tags' => 'array',
    ];

    protected $appends = [
        'slug'
    ];

    public function scopeWithLocked(Builder $query)
    {
        return $query->withoutGlobalScope('unlocked');
    }

    // public function trigger()
    // {
    //     self::fireModelEvent('trigger');
    // }

    // public static function checkLockedStatus($post): void
    // {
    //     if ($post->scheduler && $post->scheduler->delete_after) {
    //         $post->lock();
    //     } else {
    //         $post->unlock();
    //     }
    // }

    public function getSlugAttribute()
    {
        return Str::slug($this->title);
    }

    public function getSelectedCategories()
    {
        return $this->categories ? PostCategory::whereIn('slug', $this->categories)->get()->pluck('name', 'slug') : [];
    }

    public function getSelectedTags()
    {
        return $this->tags ? PostTag::whereIn('slug', $this->tags)->get()->pluck('name', 'slug') : [];
    }

    /**
     * Get featured image
     *
     * @return string
     */
    public function getFeaturedImage(): string
    {
        if ($this->featured_image_url) {
            return $this->featured_image_url;
        }
        if ($this->featured_image_file) {
            return Storage::disk('image')->url($this->featured_image_file);
        }
        return '';
    }

    public function scheduler()
    {
        return $this->hasOne(Scheduler::class);
    }

    public function keyword()
    {
        return $this->belongsTo(Keyword::class);
    }

    public function lock()
    {
        $this->is_locked = true;
        $this->save();
    }

    public function unlock()
    {
        $this->is_locked = false;
        $this->save();
    }

    public function isLocked()
    {
        return $this->is_locked == true;
    }
}
