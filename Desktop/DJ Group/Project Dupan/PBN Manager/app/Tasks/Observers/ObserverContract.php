<?php

namespace App\Tasks\Observers;

interface ObserverContract
{
    public static function complete($observer): void;
}
