<?php

namespace App\Contracts;

interface TestInterface
{
    public function hello(): string;

    // NEW METHOD
    public function bye(): string;
}