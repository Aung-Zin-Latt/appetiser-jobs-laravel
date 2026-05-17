<?php

namespace App\Repositories;

use App\Contracts\TestInterface;

class TestRepository implements TestInterface
{
    public function hello(): string
    {
        return 'hello';
    }

    // INTENTIONALLY missing bye()

    public function bye(): string
    {
        return 'bye';
    }
}