<?php

namespace App\Actions;

interface ActionContract
{
    /**
     * Action handler
     *
     * @return void
     */
    public function action(): void;

    // /**
    //  * Oncomplete Handler
    //  *
    //  * @return void
    //  */
    // public function onComplete(): void;

    // /**
    //  * Onfailed handler
    //  *
    //  * @return void
    //  */
    // public function onFailed(): void;
}
