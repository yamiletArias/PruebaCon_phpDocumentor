<?php

/**
 * Archivo de prueba para las clases Usuario y Calculadora
 */

require_once 'src/usuario.php';
require_once 'src/calculadora.php';

echo "CLASE CALCULAR \n\n";

$calc = new Calculadora();

echo "10 + 5 = " . $calc->sumar(10, 5) . "\n";
echo "10 - 5 = " . $calc->restar(10, 5) . "\n";
echo "10 * 5 = " . $calc->multiplicar(10, 5) . "\n";
echo "10 / 5 = " . $calc->dividir(10, 5) . "\n";

echo "CLASE USUARIO \n\n";

$usuario1 = new Usuario("Deyanira Yamilet", "deyanira@prueba.com");
echo "Nombre    : " . $usuario1->getNombre() . "\n";
echo "Email     : " . $usuario1->getEmail() . "\n";

