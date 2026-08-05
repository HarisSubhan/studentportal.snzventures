<?php

namespace Webkul\StudentPortal\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $table = 'portal_documents';

    protected $guarded = [];

    protected $connection = 'student_portal';

    public function user()
    {
        return $this->belongsTo(PortalUser::class, 'user_id');
    }
}
