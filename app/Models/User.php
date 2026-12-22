<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Core\Traits\HasMediaLibrary;
use App\Modules\MediaLibarary\Models\MediaLibrary;
use App\Modules\UserManagement\Models\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasMediaLibrary, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'email_verification_token',
        'is_superadmin',
        'status',
        'last_login',
        'display_order',
        'profile_image',
        'profile_image_id',
        'provider',
        'provider_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // In your Model
    public function getGalleryImages()
    {
        // Assuming you have a relationship or JSON field
        $imageIds = json_decode($this->gallery_image_ids, true) ?? [];

        return MediaLibrary::whereIn('id', $imageIds)->get()->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->url,
            ];
        })->toArray();
    }
}
