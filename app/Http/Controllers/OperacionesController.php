<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Add;
use App\Models\Subtraction;
use App\Models\Multiplication;
use App\Models\Division;
use App\Models\QuadraticFormula;
use App\Models\Triangle;
use App\Models\Circle;
use App\Models\Factorial;
use App\Models\PrimeNumber;
use App\Models\FriendlyNumbers;

class OperacionesController extends Controller
{
    public function frm_sumar()
    {
        return view('frm_sumar');
    }

    public function sumar(Request $request)
    {
        $add = new Add();
        $add->num1 = $request->numero1;
        $add->num2 = $request->numero2;
        $add->resul = $add->num1 + $add->num2;
        $add->save();
        return $add;
    }

    public function frm_restar()
    {
        return view('frm_restar');
    }

    public function restar(Request $request)
    {
        $sub = new Subtraction();
        $sub->num1 = $request->numero1;
        $sub->num2 = $request->numero2;
        $sub->resul = $sub->num1 - $sub->num2;
        $sub->save();
        return $sub;
    }

    public function frm_multiplicar()
    {
        return view('frm_multiplicar');
    }

    public function multiplicar(Request $request)
    {
        $mul = new Multiplication();
        $mul->num1 = $request->numero1;
        $mul->num2 = $request->numero2;
        $mul->resul = $mul->num1 * $mul->num2;
        $mul->save();
        return $mul;
    }

    public function frm_dividir()
    {
        return view('frm_dividir');
    }

    public function dividir(Request $request)
    {
        $div = new Division();
        $div->num1 = $request->numero1;
        $div->num2 = $request->numero2;
        $div->resul = $div->num1 / $div->num2;
        $div->save();
        return $div;
    }

    public function frm_cuadratica()
    {
        return view('frm_cuadratica');
    }

    public function cuadratica(Request $request)
    {
        $fc = new QuadraticFormula();
        $a = $request->a;
        $b = $request->b;
        $c = $request->c;
        $fc->a = $a;
        $fc->b = $b;
        $fc->c = $c;
        $delta = ($b * $b) - (4 * $a * $c);
        $fc->x1 = (-$b + sqrt($delta)) / (2 * $a);
        $fc->x2 = (-$b - sqrt($delta)) / (2 * $a);
        $fc->save();
        return $fc;
    }

    public function frm_triangulo()
    {
        return view('frm_triangulo');
    }

    public function triangulo(Request $request)
    {
        $ta = new Triangle();
        $base = $request->base;
        $altura = $request->altura;
        $ta->base = $base;
        $ta->altura = $altura;
        $ta->area = ($base * $altura) / 2;
        $ta->save();
        return $ta;
    }

    public function frm_areaCirculo()
    {
        return view('frm_areaCirculo');
    }

    public function areaCirculo(Request $request)
    {
        $ca = new Circle();
        $radio = $request->radio;
        $ca->radio = $radio;
        $ca->area = pi() * ($radio * $radio);
        $ca->save();
        return $ca;
    }

    public function frm_factorial()
    {
        return view('frm_factorial');
    }

    public function factorial(Request $request)
    {
        $fa = new Factorial();
        $numero = $request->numero;
        $fa->numero = $numero;
        $resultado = 1;
        for ($i = 1; $i <= $numero; $i++) {
            $resultado *= $i;
        }
        $fa->resultado = $resultado;
        $fa->save();
        return $fa;
    }

    public function frm_primo()
    {
        return view('frm_primo');
    }

    public function primo(Request $request)
    {
        $pa = new PrimeNumber();
        $numero = $request->numero;
        $pa->numero = $numero;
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
        $pa->resultado = $esPrimo ? "El número $numero es primo." : "El número $numero no es primo.";
        $pa->save();
        return $pa;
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
        $resultado = ($suma1 == $num2 && $suma2 == $num1)
            ? "Los números $num1 y $num2 son amigos."
            : "Los números $num1 y $num2 no son amigos.";
        $am = new FriendlyNumbers();
        $am->num1 = $num1;
        $am->num2 = $num2;
        $am->resultado = $resultado;
        $am->save();
        return $am;
    }
}
