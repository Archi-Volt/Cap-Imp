<?php
require __DIR__.'/../vendor/autoload.php';

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class MinimalTest extends WebTestCase
{
    public function testOk(): void
    {
        $this->assertTrue(true);
    }
}