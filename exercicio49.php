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
// Descritivo: Exercício 49 - Use operador ternário aninhado para classificar um número como positivo, negativo ou zero
//******************************************************************************
<?php
$numero = -3;
$resultado = ($numero > 0) ? "Positivo" : (($numero < 0) ? "Negativo" : "Zero");
echo $resultado;
?>

