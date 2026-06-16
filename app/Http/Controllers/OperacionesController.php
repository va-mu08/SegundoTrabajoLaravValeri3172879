<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function frm_sumar()
    {
        return view('frm_sumar');
    }

    public function sumar(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 + $numero2;

        return $resultado;
    }

    public function frm_restar()
    {
        return view('frm_restar');
    }

    public function restar(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 - $numero2;

        return $resultado;
    }

    public function frm_multiplicar()
    {
        return view('frm_multiplicar');
    }

    public function multiplicar(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 * $numero2;

        return $resultado;
    }

    public function frm_dividir()
    {
        return view('frm_dividir');
    }

    public function dividir(Request $request)
    {
        $numero1 = $request->numero1;
        $numero2 = $request->numero2;

        $resultado = $numero1 / $numero2;

        return $resultado;
    }

    public function frm_cuadratica()
    {
        return view('frm_cuadratica');
    }

    public function cuadratica(Request $request)
    {
        $a = $request->a;
        $b = $request->b;
        $c = $request->c;

        $discriminante = ($b * $b) - (4 * $a * $c);

        $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
        $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

        $resultado = "Las soluciones son: x1 = $x1 y x2 = $x2";

        return $resultado;
    }


    public function frm_triangulo()
{
    return view('frm_triangulo');
}

    public function triangulo(Request $request)
{
    $base = $request->base;
    $altura = $request->altura;

    $resultado = ($base * $altura) / 2;

    return "El área del triángulo es: $resultado";
}

    public function frm_areaCirculo()
{
    return view('frm_areaCirculo');
}

    public function areaCirculo(Request $request)
{
    $radio = $request->radio;

    $resultado = pi() * ($radio * $radio);

    return "El área del círculo con radio $radio es: $resultado";
}


public function frm_factorial()
{
    return view('frm_factorial');
}

public function factorial(Request $request)
{
    $numero = $request->numero;

    $resultado = 1;

    for ($i = 1; $i <= $numero; $i++) {
        $resultado *= $i;
    }

    return "El factorial de $numero es: $resultado";
}


public function frm_primo()
{
    return view('frm_primo');
}

public function primo(Request $request)
{
    $numero = $request->numero;
    $esPrimo = true;

    if ($numero <= 1) {
        $esPrimo = false;
    } else {
        for ($i = 2; $i <= sqrt($numero); $i++) {
            if ($numero % $i == 0) {
                $esPrimo = false;
                break;
            }
        }
    }

    if ($esPrimo) {
        $resultado = "El número $numero es primo.";
    } else {
        $resultado = "El número $numero no es primo.";
    }

    return $resultado;
}


public function frm_amigos()
{
    return view('frm_amigos');
}

public function amigos(Request $request)
{
    $num1 = $request->num1;
    $num2 = $request->num2;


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
        $resultado = "Los números $num1 y $num2 son amigos.";
    } else {
        $resultado = "Los números $num1 y $num2 no son amigos.";
    }

    return $resultado;
}



}
