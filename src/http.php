<?php

declare(strict_types=1);

function sendGet(string $url, array $headers)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $server_output = curl_exec($ch);

    curl_close($ch);

    return $server_output;
};

sendGet('https://httpbin.org/uuid', ['accept: application/json']);

// CURLOPT_RETURNTRANSFER
