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
// Descritivo: Exercício 29 - Teste se uma string não está vazia E tem mais de 3 caracteres
//******************************************************************************

<?php
$texto = "Ola";

if (!empty($texto) && strlen($texto) > 3) {
    echo "29) A string não está vazia e tem mais de 3 caracteres<br>";
} else {
    echo "29) A string é vazia OU tem 3 ou menos caracteres<br>";
}
?>
