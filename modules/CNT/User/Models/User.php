<?php

namespace CNT\User\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use CNT\Media\Model\Media;
use CNT\User\Database\Factories\UserFactory;
use CNT\User\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    protected $fillable = [
        'name',
        'email',
        'username',
        'mobile',
        'headline',
        'bio',
        'status',
        'ip',
        'telegram',
        'national_code',
        'email_verified_at',
        'mobile_verified_at',
        'password',
        "username_code",
        "remember_token"
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'mobile_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    public function image(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable');
    }

    public function routeNotificationForSmsir()
    {
        return $this->mobile;
    }
}
