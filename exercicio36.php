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
// Descritivo: Exercício 36 - Escreva um código que calcule o IMC e classifique o resultado
//******************************************************************************
<?php
$peso = 70;   // kg
$altura = 1.75; // metros

$imc = $peso / ($altura ** 2);

if ($imc < 18.5) {
    $classificacao = "Abaixo do peso";
} elseif ($imc < 25) {
    $classificacao = "Peso normal";
} elseif ($imc < 30) {
    $classificacao = "Sobrepeso";
} else {
    $classificacao = "Obesidade";
}

echo "36) Seu IMC é $imc - $classificacao<br>";
?>
