<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Exception;

use App\Exception\ConfigValidationException;
use PHPUnit\Framework\TestCase;

class ConfigValidationExceptionTest extends TestCase
{
    public function testConstructorWithErrors(): void
    {
        $errors = [
            'Field "product_per_page" is missing',
            'Field "create_product" has wrong type',
        ];
        
        $exception = new ConfigValidationException('/path/to/config.json', $errors);
        
        // The message contains the path and the errors
        $this->assertStringContainsString('/path/to/config.json', $exception->getMessage());
        $this->assertStringContainsString('Field "product_per_page" is missing', $exception->getMessage());
        $this->assertStringContainsString('Field "create_product" has wrong type', $exception->getMessage());
    }

    public function testGetErrors(): void
    {
        $errors = [
            'Error 1',
            'Error 2',
        ];
        
        $exception = new ConfigValidationException('/path/to/config.json', $errors);
        
        $this->assertEquals($errors, $exception->getErrors());
    }

    public function testIsValidationException(): void
    {
        $exception = new ConfigValidationException('/path/to/config.json', ['error']);
        
        $this->assertTrue(ConfigValidationException::isValidationException($exception));
    }

    public function testIsValidationExceptionWithOtherException(): void
    {
        $exception = new \RuntimeException('Some error');
        
        $this->assertFalse(ConfigValidationException::isValidationException($exception));
    }
}
