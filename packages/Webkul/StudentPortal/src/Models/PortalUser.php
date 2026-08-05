<?php

namespace Webkul\StudentPortal\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PortalUser extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'portal_users';

    protected $connection = 'student_portal';

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role',
        'counselor_id', 'portal_admin_id', 'status', 'consent_accepted_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'consent_accepted_at' => 'datetime',
    ];

    public function application()
    {
        return $this->hasOne(Application::class, 'user_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'user_id');
    }

    public function counselor()
    {
        return $this->belongsTo(PortalUser::class, 'counselor_id');
    }

    public function students()
    {
        return $this->hasMany(PortalUser::class, 'counselor_id');
    }

    public function portalAdmin()
    {
        return $this->belongsTo(PortalUser::class, 'portal_admin_id');
    }

    public function assignedCounselors()
    {
        return $this->hasMany(PortalUser::class, 'portal_admin_id');
    }

    public function tags()
    {
        return $this->hasMany(Tag::class, 'user_id');
    }

    public function notifications2()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'from_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'to_id');
    }
}
