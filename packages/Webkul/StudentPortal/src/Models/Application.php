<?php

namespace Webkul\StudentPortal\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'portal_applications';

    protected $guarded = [];

    protected $connection = 'student_portal';

    protected $casts = ['data' => 'array'];

    public function user()
    {
        return $this->belongsTo(PortalUser::class, 'user_id');
    }
}
