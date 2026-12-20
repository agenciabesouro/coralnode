<?php
/**
 * Tests for coralnode
 */

use PHPUnit\Framework\TestCase;
use Coralnode\Coralnode;

class CoralnodeTest extends TestCase {
    private Coralnode $instance;

    protected function setUp(): void {
        $this->instance = new Coralnode(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Coralnode::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
