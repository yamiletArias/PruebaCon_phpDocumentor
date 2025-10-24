<?php

/**
 * Calculadora simple
 * 
 * Esta clase proporciona operaciones matematicas basicas
 */

class Calculadora
{

    /**
     * Funcion para sumar 2 numeros
     * @param float $a
     * @param float $b
     * @return float Obtenemos resultado de la suma
     */
    public function sumar(float $a, float$b): float
    {
        return $a + $b;
    }

    /**
     * Funcion para restar 2 numeros
     * @param float $a
     * @param float $b
     * @return float obtenemos resultado de la resta
     */
    public function restar(float $a, float $b): float  
    {
        return $a - $b;
    }
    
    /**
     * Funcion para multiplicar 2 numeros
     * @param float $a
     * @param float $b
     * @return float obtenemos el resultado de la multiplicacion
     */
    public function multiplicar(float $numero1, float $numero2): float
    {
        return $numero1 * $numero2;
    }

    /**
     * Funcion para dividir 2 numeros
     * @param float $numero1
     * @param float $numero2
     * @return float|int
     */
    public function dividir(float $numero1, float $numero2)
    {
        return $numero1 / $numero2;
    }

}