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
 Descritivo: Exercício 37 -  Crie uma condição que verifique se um triângulo é válido
 *******************************************************************************/
<?php
$a = 7;
$b = 10;
$c = 5;

if ($a + $b > $c && $a + $c > $b && $b + $c > $a) {
    echo "Triângulo válido";
} else {
    echo "Triângulo inválido";
}
?>
