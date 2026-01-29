<?php

namespace App\Tasks;

interface TaskContract
{
    /**
     * Get Property
     *
     * @return array
     */
    public function getProperty(): array;

    /**
     * Action
     *
     * @return void
     */
    public function init(): void;
}
