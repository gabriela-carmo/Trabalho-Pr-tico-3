/******************************************************************************
 Curso: Engenharia de Software
 Disciplina: Linguagem e Técnicas de Programacão
 Professor: Flores
 Turma: ESOFT-2A
 Componentes: 
             25061054-2 -  Ana Luiza Ferreira Braga 
             25178005-2 -  Gabriela Oliveira do Carmo
             25089796-2 -  Yuri Menegat  
 Data: 29 de Agosto de 2025
 Descritivo: Escreva um script que determine o maior entre três números
 *******************************************************************************/
<?php
$a = 12;
$b = 25;
$c = 18;

$maior = $a;
if ($b > $maior) $maior = $b;
if ($c > $maior) $maior = $c;

echo "Maior número: $maior";
?>
