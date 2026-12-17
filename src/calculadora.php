<?php
    function suma(float $a, float $b): float
    {
        return $a + $b;
    }
    function division(float $a, float $b): float
    {
        if ($b == 0) {
            throw new InvalidArgumentException("No se puede dividir entre cero");
        }
        return $a / $b;
    }