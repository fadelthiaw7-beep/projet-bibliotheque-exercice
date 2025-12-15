<?php

namespace App\Trait;

interface LoggerInterface
{
    public function log(string $message): void;
}
