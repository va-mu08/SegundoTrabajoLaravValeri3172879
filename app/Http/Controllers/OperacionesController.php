<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{



    public function multiplicacion($num1, $num2)
    {

        $resultado = $num1 * $num2;

        return "El resultado de la multiplicacion es: " . $resultado;
    }

    public function division($num1, $num2)
    {

        $resultado = $num1 / $num2;

        return "El resultado de la division es: " . $resultado;
    }

     public function cuadratica($a, $b, $c)
    {

       $discriminante = ($b * $b) - (4 * $a * $c);

    $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
    $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

    return "Las soluciones son: x1 = $x1 y x2 = $x2";
    }

    public function areaTriangulo($base, $altura)
    {
         $area = ($base * $altura) / 2;
    return "El área del triángulo es: " . $area;
    
    }

    public function areaCirculo($radio)
    {
    $area = pi() * ($radio * $radio);
    return "El área del círculo con radio $radio es: " . $area;
    }

    public function factorial($numero)
   {
    

    $resultado = 1;

    for ($i = 1; $i <= $numero; $i++) {
        $resultado *= $i;
    }

    return "El factorial de $numero es: " . $resultado;
    } 

    public function esPrimo($numero)
{
    if ($numero <= 1) {
        return "El número $numero no es primo.";
    }

    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            return "El número $numero no es primo.";
        }
    }

    return "El número $numero es primo.";
}

public function sonAmigos($num1, $num2)
{
    
    $sumaDivisores = function($n) {
        $suma = 0;
        for ($i = 1; $i <= $n / 2; $i++) {
            if ($n % $i == 0) {
                $suma += $i;
            }
        }
        return $suma;
    };

    $suma1 = $sumaDivisores($num1);
    $suma2 = $sumaDivisores($num2);

    if ($suma1 == $num2 && $suma2 == $num1) {
        return "Los números $num1 y $num2 son amigos.";
    } else {
        return "Los números $num1 y $num2 no son amigos.";
    }
}



}