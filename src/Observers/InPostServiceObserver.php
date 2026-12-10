<?php

namespace Xgrz\InPost\Observers;

use Illuminate\Database\Eloquent\Model;

class InPostServiceObserver
{
    /** @param Model&object{position: ?int} $inPostService */
    public function creating(Model $inPostService): void
    {
        if (empty($inPostService->position)) {
            $inPostService->setAttribute('position', $inPostService::max('position') + 1);
        }
    }

    /** @param Model&object{position: ?int, active: bool} $inPostService */
    public function updating(Model $inPostService): void
    {
        if ($inPostService->active === false) {
            $inPostService->setAttribute('position', null);
        }
        if ($inPostService->active === true && is_null($inPostService->position)) {
            $inPostService->setAttribute('position', $inPostService::max('position') + 1);
        }
    }

    /** @param Model&object{position: ?int} $inPostService */
    public function deleting(Model $inPostService): void
    {
        $inPostService->setAttribute('position', null);
    }

    /** @param Model&object{position: ?int} $inPostService */
    public function restoring(Model $inPostService): void
    {
        $inPostService->setAttribute('position', $inPostService::max('position') + 1);
    }
}
