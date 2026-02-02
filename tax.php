<?php
// tax.php

function calculateTax($amount, $taxRate) {
    // WRONG: forgot to divide by 100
    return $amount * $taxRate;
}
