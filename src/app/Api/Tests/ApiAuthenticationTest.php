<?php

namespace App\Api\Tests;

use App\Api\Services\Authenticator;

class ApiAuthenticationTest extends \PHPUnit\Framework\TestCase
{
    private Authenticator $authenticator;
    public function __construct(string $name)
    {
        parent::__construct($name);
        $this->authenticator = new Authenticator();
    }

    public function testValidKey()
    {
        $key = '12312385851414';
        $this->assertSame(
            true,
            $this->authenticator->authenticate($key)
        );
    }

    public function testNonExistingKey()
    {
        $key = '1111888111888111';
        $this->assertSame(
            false,
            $this->authenticator->authenticate($key)
        );
    }

    public function testExpiredKey()
    {
        $key = '858181081803190';
        $this->assertSame(
            false,
            $this->authenticator->authenticate($key)
        );
    }
}