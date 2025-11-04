<?php

namespace Tests\Unit;

use App\Services\Base62Service;
use PHPUnit\Framework\TestCase;

class Base62ServiceTest extends TestCase
{
    private Base62Service $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new Base62Service();
    }

    public function test_encode_zero_returns_first_character(): void
    {
        $result = $this->service->encode(0);
        $this->assertEquals('0', $result);
    }

    public function test_encode_positive_number(): void
    {
        $result = $this->service->encode(123);
        $this->assertEquals('1Z', $result);
    }

    public function test_encode_large_number(): void
    {
        $result = $this->service->encode(999999);
        $this->assertEquals('4c91', $result);
    }

    public function test_decode_single_character(): void
    {
        $result = $this->service->decode('0');
        $this->assertEquals(0, $result);
    }

    public function test_decode_multiple_characters(): void
    {
        $result = $this->service->decode('1Z');
        $this->assertEquals(123, $result);
    }

    public function test_decode_large_string(): void
    {
        $result = $this->service->decode('4c91');
        $this->assertEquals(999999, $result);
    }

    public function test_encode_decode_reversibility(): void
    {
        $numbers = [1, 10, 100, 1000, 10000, 100000];

        foreach ($numbers as $number) {
            $encoded = $this->service->encode($number);
            $decoded = $this->service->decode($encoded);
            $this->assertEquals($number, $decoded);
        }
    }
}
