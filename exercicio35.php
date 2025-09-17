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
// Descritivo: Exercício 35 - Faça um programa que mostre mensagem diferente para manhã, tarde e noite
//******************************************************************************
<?php

date_default_timezone_set('America/Sao_Paulo');
$hora = (int) date("H");

echo "Hora atual (servidor): $hora<br>";

if ($hora >= 6 && $hora < 12) {
    echo "35) Bom dia!<br>";
} elseif ($hora >= 12 && $hora < 18) {
    echo "35) Boa tarde!<br>";
} else {
    echo "35) Boa noite!<br>";
}
?>

