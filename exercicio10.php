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
// Descritivo: Exercício 10 - Escreva um script que converta minutos em horas e minutos
//******************************************************************************
<?php
$minutos = 150;
$horas = intdiv($minutos, 60);
$restoMin = $minutos % 60;
echo "$minutos minutos = $horas horas e $restoMin minutos";
?>
