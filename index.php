<?php

class Calculadora {

    private $numero01;
    private $numero02;
    private $operacao;

    public function SetNum1($num){
        $this->numero01 = $num;
    }

    public function SetNum2($num){
        $this->numero02 = $num;
    }

    public function SetOperacao($oper){
        $this->operacao = $oper;
    }

    public function Calcular(){

        switch ($this->operacao) {
    case '+':
        return $this->numero01 + $this->numero02;
    case '-':
        return $this->numero01 - $this->numero02;
    case 'x':
    case '*':
        return $this->numero01 * $this->numero02;
    case '/':
        if ($this->numero02 == 0){
            return "Erro divisão por zero";
        }
    return $this->numero01 / $this->numero02;

    default:
            return "Operação invalida";
        }
        $this->numero01 = $num;
    }
}

class Terminal {
    
    function getOper(string $mensagem): string {
        $validos = ['x','*','-','+','/'];

        echo $mensagem;
        $entrada = strtolower(trim(fgets(STDIN)));

        if (!in_array($entrada, $validos)) {
            echo "Valor inválido! Tente novamente.\n";
            return $this->getOper($mensagem);
        }
        return $entrada;
    }

    function lerNumero(string $mensagem): float {
        echo $mensagem;
        $entrada = trim(fgets(STDIN));
        
        if (!is_numeric($entrada)) {
            echo "Valor inválido! Tente novamente.\n";
            return lerNumero($mensagem);
        }
        return (float)$entrada;
    }
}

$terminal = new Terminal();
$calc = new Calculadora();

$oper = $terminal->getOper("Digite a operação (x,/,+,-): ");
$num1 = $terminal->lerNumero("Digite o primeiro número: ");
$num2 = $terminal->lerNumero("Digite o segundo número: ");

$calc->setOperacao($oper);
$calc->setNum1($num1);
$calc->setNum2($num2);

echo "Resultado: " . $calc->calcular() . "\n";