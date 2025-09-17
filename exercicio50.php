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
// Descritivo: Exercício 50 - Crie uma expressão ternária que verifique se um ano é bissexto
//******************************************************************************
<?php
$ano = 2024;

$bissexto = ($ano % 4 == 0 && ($ano % 100 != 0 || $ano % 400 == 0)) 
    ? "Ano bissexto" 
    : "Ano comum";

echo "50) $ano é: $bissexto<br>";
?>
