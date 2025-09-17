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
// Descritivo: Exercício 34 - Crie uma condição que verifique se um ano é bissexto
//******************************************************************************
<?php
$ano = 2024;
$bissexto = ($ano % 400 == 0 || ($ano % 4 == 0 && $ano % 100 != 0)) ? "Sim" : "Não";
echo "Ano $ano é bissexto? $bissexto";
?>
