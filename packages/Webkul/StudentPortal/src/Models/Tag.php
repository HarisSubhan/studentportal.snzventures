<?php

namespace Webkul\StudentPortal\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $table = 'tags';

    protected $guarded = [];

    protected $connection = 'student_portal';

    public function user()
    {
        return $this->belongsTo(PortalUser::class, 'user_id');
    }
}
