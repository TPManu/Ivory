<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

class UuidTest extends TestCase
{
    public function testCanGenerateNewUuid(): void
    {
        $url     = 'https://httpbin.org/uuid';
        $headers = ['accept: application/json'];

        $response = sendGet($url, $headers);

        var_dump(json_decode($response));
    }
}
