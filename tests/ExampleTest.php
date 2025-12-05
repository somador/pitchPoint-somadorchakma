<?php

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing] 
class ExampleTest extends TestCase
{
    public function test_simple_check(): void
    {
        //  demo test 
        $this->assertTrue(true);
    }
}

