<?php

namespace App\Exceptions;

use Exception;

class WordpressInvalidToken extends Exception
{
    public function __construct()
    {
        parent::__construct('invalid token', 401);
    }
}
