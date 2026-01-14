<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Modules\Main\Models\EkycProgressbar;
use App\Modules\UserManagement\Models\Scopes\UserScope;
use App\Modules\Main\Utilities\ActivityLogTrait;
use App\Modules\Main\Utilities\ModelSignatureTrait;
use App\Modules\System\Models\Media;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, ModelSignatureTrait, ActivityLogTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'photo',
        'password',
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

    protected static function booted(): void
    {
        static::addGlobalScope(new UserScope());
    }

    public static function list()
    {
        return self::selectRaw("id, CONCAT(name, ' (', email, ')') AS uname")
            ->whereNotNull("email")
            ->orderBy("name", "ASC")
            ->pluck('uname', 'id')
            ->toArray();
    }

    public static function agentDropdown()
    {
        return self::whereHas("roles", function ($query) {
            $query->whereIn("name", ["Agent"]);
        })
            ->selectRaw("id, CONCAT(name, ' (', email, ')') AS uname")
            ->whereNotNull("email")
            ->orderBy("name", "ASC")
            ->pluck('uname', 'id')
            ->toArray();
    }

    public function isSuperadmin()
    {
        return $this->hasRole("Super Admin");
    }

    public function agent()
    {
        return $this->hasOne(User::class, 'id', 'agent_id')
            ->withDefault();
    }

    public function createdBy()
    {
        return $this->hasOne(User::class, 'id', 'created_by')
            ->withDefault();
    }

    public function updatedBy()
    {
        return $this->hasOne(User::class, 'id', 'updated_by')
            ->withDefault();
    }

    public function ekyc()
    {
        return $this->hasOne(EkycProgressbar::class, 'user_id', 'id')
            ->withDefault();
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'model');
    }

    public function getStatusClassAttribute()
    {
        return match ($this->status) {
            \App\Modules\Main\Enums\UserStatusEnum::Pending    => 'warning',
            \App\Modules\Main\Enums\UserStatusEnum::Verified   => 'success',
            \App\Modules\Main\Enums\UserStatusEnum::Inprogress => 'info',
            \App\Modules\Main\Enums\UserStatusEnum::Completed  => 'success',
            \App\Modules\Main\Enums\UserStatusEnum::Approved   => 'success',
            \App\Modules\Main\Enums\UserStatusEnum::Rejected   => 'danger',
            default => 'info',
        };
    }
}
