<?php

namespace Education\App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $fillable = ['classroom_id', 'title', 'scheduled_date', 'content'];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
