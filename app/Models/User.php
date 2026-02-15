<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Illuminate\Auth\Notifications\VerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Notification;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasFactory, Notifiable;
    use SoftDeletes;
    use HasProfilePhoto;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted()
    {
        parent::booted();

        static::deleting(function ($user) {
            // Soft delete related posts
            $user->posts()->update(['deleted_at' => now()]);
        });
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->email === 'khan.sheraz11222@gmail.com';
    }

    public function sendEmailVerificationNotification()
    {
        Notification::sendNow($this, new VerifyEmail);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function pointTransactions()
    {
        return $this->hasMany(PointTransaction::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function techProfile()
    {
        return $this->hasOne(TechProfile::class);
    }

    public function isOrganizer()
    {
        return OrganizerPoll::where('user_id', $this->id)->where('is_approved', true)->exists();
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function liveSessions(): HasMany
    {
        return $this->hasMany(LiveSession::class, 'expert_id');
    }
}
