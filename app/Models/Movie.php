<?php
namespace App\Models;

use App\Enums\MovieStatus;
use App\Enums\PersonRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class Movie extends Model implements HasMedia
{
    use HasFactory, HasTranslations, HasSlug, InteractsWithMedia;

    public $translatable = ['title', 'description'];

    protected $fillable = [
        'status',
        'title',
        'description',
        'slug',
        'youtube_trailer_id',
        'release_year',
        'start_datetime',
        'end_datetime',
    ];

    protected $casts = [
        'status' => MovieStatus::class,
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title.en')
            ->saveSlugsTo('slug');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('poster')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('screenshots')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'movie_tag');
    }

    public function cast()
    {
        return $this->belongsToMany(Person::class, 'movie_person')
            ->withPivot('role_type')
            ->withCasts([
                'role_type' => PersonRole::class
            ]);
    }
}
