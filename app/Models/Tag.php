<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;

class Tag extends Model
{
    use HasFactory, HasTranslations, HasSlug;

    public $translatable = ['name'];
    protected $fillable = ['name', 'slug'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name.uk')
            ->saveSlugsTo('slug');
    }

    public function movies()
    {
        return $this->belongsToMany(Movie::class, 'movie_tag');
    }

    public function persons()
    {
        return $this->belongsToMany(Person::class, 'person_tag');
    }
}
