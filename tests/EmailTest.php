<?php

declare(strict_types=1);

namespace Tests;
use Email;

use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase
{
    public function testCanBeCreatedFromValidEmail(): void
    {
        $string = 'user@example.org';

        $email = Email::fromString($string);

        $this->assertSame($string, $email->asString());
    }
}
