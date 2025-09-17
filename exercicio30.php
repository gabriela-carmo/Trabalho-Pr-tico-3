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
// Descritivo: Exercício 30 - Verifique se NÃO é fim de semana (usando operador lógico NOT)
//******************************************************************************
<?php
$dia = date("5"); // pega o dia da semana

if (!($dia == 0 || $dia == 6)) {
    echo "30) NÃO é fim de semana<br>";
} else {
    echo "30) É fim de semana<br>";
}
?>

