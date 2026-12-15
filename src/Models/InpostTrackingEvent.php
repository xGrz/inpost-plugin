<?php

namespace Xgrz\InPost\Models;

use Illuminate\Database\Eloquent\Model;
use Xgrz\InPost\Enums\StatusType;

class InpostTrackingEvent extends Model
{
    protected $table = 'inpost_tracking_events';
    protected $guarded = [];

    protected $casts = [
        'status' => 'string',
        'event_date' => 'datetime',
    ];

    public function getStatus(): StatusType
    {
        return StatusType::from($this->getAttribute('status'));
    }


}
