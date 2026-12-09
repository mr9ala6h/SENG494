<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'specialty',
        'email',
        'phone',
        'bio',
        'photo_path',
    ];

    /** A doctor has many appointments. */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /** Public URL of the uploaded photo, or null. Usage: $doctor->photo_url */
    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->photo_path
            ? Storage::disk('public')->url($this->photo_path)
            : null);
    }

    /** Doctor::search('derma') — matches name or specialty. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        return $query->when($term !== '', function (Builder $q) use ($term) {
            $q->where(function (Builder $q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('specialty', 'like', "%{$term}%");
            });
        });
    }
}
