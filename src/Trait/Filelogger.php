<?php

namespace App\Trait;

class FileLogger implements LoggerInterface
{
    public function log(string $message): void
    {
        echo "[LOG] $message<br>";
    }
}
