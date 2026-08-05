<?php

namespace Webkul\StudentPortal\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'portal_messages';

    protected $guarded = [];

    protected $connection = 'student_portal';

    public function from()
    {
        return $this->belongsTo(PortalUser::class, 'from_id');
    }

    public function to()
    {
        return $this->belongsTo(PortalUser::class, 'to_id');
    }
}
