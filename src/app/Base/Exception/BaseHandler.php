<?php

namespace App\Base\Exception;

class BaseHandler
{
    public static function handleError(int $errno, string $errstr, string  $errfile, int $errline)
    {
        throw new \ErrorException($errstr, 0, $errno, $errfile,   $errline);
    }

    public static function handleException(\Throwable $exception): void
    {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode(([
            "message" => 'Internal Server Error'
        ]));
        exit(1);
    }
}