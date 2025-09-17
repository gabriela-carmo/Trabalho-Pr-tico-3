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
// Descritivo: Exercício 32 - Faça um programa que classifique notas (A, B, C, D, F)
//******************************************************************************
<?php
$nota = 8;

if ($nota >= 9 && $nota <= 10) {
    $classificacao = "A";
} elseif ($nota >= 7 && $nota < 9) {
    $classificacao = "B";
} elseif ($nota >= 5 && $nota < 7) {
    $classificacao = "C";
} elseif ($nota >= 3 && $nota < 5) {
    $classificacao = "D";
} else {
    $classificacao = "F";
}

echo "Nota $nota = $classificacao";
?>
