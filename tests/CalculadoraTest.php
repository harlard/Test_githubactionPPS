<?php
    use PHPUnit\Framework\TestCase;
    require_once __DIR__ . '/../src/calculadora.php';
    class CalculadoraTest extends TestCase
    {
        public function testSuma(): void
        {
            $this->assertEquals(3, suma(1, 2));
            $this->assertEquals(0, suma(-1, 1));
        }
        public function testDivisionEntreCero(): void
        {
            $this->expectException(InvalidArgumentException::class);
            division(5, 0);
        }
    }