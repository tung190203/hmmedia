<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';
    protected $fillable = ['state'];

    const TYPE_SUBSCRIBER = 0;
    const TYPE_FEEDBACK = 1;
    const TYPE_REQUEST_FOR_QUOT = 2;

    public static function getFeedbackNotSeen()
    {
        return Feedback::where('state', 0)->limit(10)->get();
    }
}
