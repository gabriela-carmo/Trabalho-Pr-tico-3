//******************************************************************************
// Curso: Engenharia de Software
// Disciplina: Linguagem e Técnicas de Programação
// Professor: Flores
// Turma: ESOFT-2A
// Componentes: 
//             25061054-2 -  Ana Luiza Ferreira Braga 
//             25178005-2 -  Gabriela Oliveira do Carmo
//             25089796-2 -  Yuri Menegat  
// Data: 29 de Agosto de 2025
// Descritivo: Exercício 40 - Crie uma calculadora simples com switch case
//******************************************************************************
<?php
$operacao = "+"; // pode ser +, -, *, /
$a = 10;
$b = 5;

switch ($operacao) {
    case "+":
        $resultado = $a + $b;
        break;
    case "-":
        $resultado = $a - $b;
        break;
    case "*":
        $resultado = $a * $b;
        break;
    case "/":
        $resultado = $a / $b;
        break;
    default:
        $resultado = "Operação inválida";
}

echo "40) Resultado da operação: $resultado<br>";
?>

