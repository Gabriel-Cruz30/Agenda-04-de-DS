<?php

$tarefas = [
    "Estudar PHP", 
    "Fazer atividades da ETEC",
    "Revisar HTML e CSS",
    "Enviar as atividades"
];

function mostrarTarefas($lista) {
    echo "<h2>Lista de tarefas</h2>";
    echo "<ul>";

    foreach ($lista as $tarefa) {
        echo "<li>$tarefa</li>";
    }

    echo "</ul>";    
}

function contarTarefas($lista) {
    return count($lista);
}

mostrarTarefas($tarefas);

$total = contarTarefas($tarefas);

echo "<p>Total de tarefas: $total</p>";
?>