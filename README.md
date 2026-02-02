# Unit Testing Practice - PHP

This project is for practicing **PHP unit testing** using **PHPUnit**.  
It demonstrates writing **unit tests**, intentionally breaking code, and verifying that tests catch bugs.

---

## Files

- `tax.php` → Contains the `calculateTax` function.
- `tests/TaxTest.php` → PHPUnit test cases for `calculateTax`.

---

## How to Run Tests

1. Install dependencies with Composer:

```bash
composer install
Run the unit tests:

./vendor/bin/phpunit tests/TaxTest.php
If everything works, PHPUnit will show green (OK).

If the code is broken, PHPUnit will show failing tests, demonstrating how unit tests catch bugs.

What This Project Demonstrates
Writing a unit test for a simple function.

The Red → Green → Refactor workflow of TDD:

Red: Write failing test.

Green: Implement code to pass the test.

Refactor: Clean code while keeping tests passing.

How to structure a simple PHP project with Composer and PHPUnit.

Notes
vendor/ is excluded via .gitignore. Use composer install to set it up locally.

This project is meant for learning and practice.
```
