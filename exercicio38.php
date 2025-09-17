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
// Descritivo: Exercício 38 - Faça um programa que converta temperatura entre Celsius e Fahrenheit baseado em uma escolha
//******************************************************************************
<?php
$escolha = "C"; // C para Celsius->Fahrenheit, F para Fahrenheit->Celsius
$valor = 100;
if ($escolha == "C") {
    $conv = ($valor * 9/5) + 32;
    echo "$valor °C = $conv °F";
} else {
    $conv = ($valor - 32) * 5/9;
    echo "$valor °F = $conv °C";
}
?>
