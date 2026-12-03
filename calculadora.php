<?php
class Calculadora{

    public function somar($a, $b){
        return $a + $b;
    }

    public function subtrair($a, $b){
        return $a - $b;
    }

    public function multiplicar($a, $b){
        return $a * $b;
    }

    public function dividir($a, $b){
        return $a / $b;
    }
}
$calculadora = new Calculadora();

echo "Soma: " . $calculadora->somar(10, 5) . "<br>";
echo "Subtração: " . $calculadora->subtrair(10, 5) . "<br>";
echo "Multiplicação: " . $calculadora->multiplicar(10, 5) . "<br>";
echo "Divisão: " . $calculadora->dividir(10, 5);
?>