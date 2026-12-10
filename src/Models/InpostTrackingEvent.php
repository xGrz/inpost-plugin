<?php

namespace Xgrz\InPost\Models;

use Illuminate\Database\Eloquent\Model;

class InpostTrackingEvent extends Model
{
    protected $table = 'inpost_tracking_events';
    protected $guarded = [];
    
    protected $casts = [
        'event_date' => 'datetime'
    ];


}
