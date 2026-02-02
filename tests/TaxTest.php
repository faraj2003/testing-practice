<?php
// tests/TaxTest.php

use PHPUnit\Framework\TestCase;

// Include the file where your function is
require __DIR__ . '/../tax.php';

class TaxTest extends TestCase {
    public function testCalculateTax() {
        // normal case
        $this->assertEquals(50, calculateTax(1000, 5));

        // zero amount
        $this->assertEquals(0, calculateTax(0, 5));

        // zero tax rate
        $this->assertEquals(0, calculateTax(1000, 0));
    }
}
