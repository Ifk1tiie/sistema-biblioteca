<?php

namespace App\Services;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\DatabaseManager;

class ApplicationDatabase
{
    public function __construct(private DatabaseManager $manager) {}

    public function connection(): Connection
    {
        return $this->manager->connection();
    }

    public function transaction(Closure $work, int $attempts = 1): mixed
    {
        return $this->connection()->transaction($work, $attempts);
    }
}
