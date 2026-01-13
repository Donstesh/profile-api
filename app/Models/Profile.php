<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'display_name',
        'profile_image',
        'alternate_phone',
        'address',
        'city',
        'country',
        'date_of_birth',
        'gender',
        'timezone',
        'language',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'deleted_at' => 'datetime',
    ];

    // Computed attribute for formatted date
    protected function formattedDateOfBirth(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->date_of_birth ? $this->date_of_birth->format('F j, Y') : null,
        );
    }

    // Computed attribute for age
    protected function age(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->date_of_birth) {
                    return null;
                }
                return $this->date_of_birth->age;
            },
        );
    }

    // Computed attribute for full address
    protected function fullAddress(): Attribute
    {
        return Attribute::make(
            get: function () {
                $parts = array_filter([$this->address, $this->city, $this->country]);
                return $parts ? implode(', ', $parts) : null;
            },
        );
    }

    // Computed attribute for profile image URL
    protected function profileImageUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if ($this->profile_image) {
                    if (filter_var($this->profile_image, FILTER_VALIDATE_URL)) {
                        return $this->profile_image;
                    }
                    return asset('storage/' . $this->profile_image);
                }
                return null;
            },
        );
    }

    // Computed attribute for gender label
    protected function genderLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                return match($this->gender) {
                    'male' => 'Male',
                    'female' => 'Female',
                    'other' => 'Other',
                    default => null,
                };
            },
        );
    }

    // Computed attribute for timezone abbreviation
    protected function timezoneAbbreviation(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->timezone) {
                    return null;
                }
                
                try {
                    $timezone = new \DateTimeZone($this->timezone);
                    $datetime = new \DateTime('now', $timezone);
                    return $datetime->format('T');
                } catch (\Exception $e) {
                    return null;
                }
            },
        );
    }

    // Computed attribute for language name
    protected function languageName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $languages = [
                    'en' => 'English',
                    'es' => 'Spanish',
                    'fr' => 'French',
                    'de' => 'German',
                    'it' => 'Italian',
                    'pt' => 'Portuguese',
                    'ru' => 'Russian',
                    'zh' => 'Chinese',
                    'ja' => 'Japanese',
                    'ar' => 'Arabic',
                ];
                
                return $languages[$this->language] ?? ucfirst($this->language);
            },
        );
    }

    // Append computed attributes to the model's array form
    protected $appends = [
        'formatted_date_of_birth',
        'age',
        'full_address',
        'profile_image_url',
        'gender_label',
        'timezone_abbreviation',
        'language_name',
    ];
}