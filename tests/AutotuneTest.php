<?php
/**
 * Tests for AutoTune
 */

use PHPUnit\Framework\TestCase;
use Autotune\Autotune;

class AutotuneTest extends TestCase {
    private Autotune $instance;

    protected function setUp(): void {
        $this->instance = new Autotune(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Autotune::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
