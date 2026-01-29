<?php

namespace App\Tasks\Observers;

use App\Models\Observer as ModelsObserver;

class Observer
{
    /**
     * Initialize Observer
     *
     * @param integer $total
     * @return ModelsObserver
     */
    public static function init(int $total): ModelsObserver
    {
        return ModelsObserver::create([
            'observer' => static::class,
            'total' => $total,
        ]);
    }
}
