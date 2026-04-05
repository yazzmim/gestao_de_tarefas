<?php

session_start();

require_once "../config/database.php";
require_once "../models/Tarefa.php";

// criar tarefa
if(isset($_POST['criar'])){

    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];

    Tarefa::create($pdo, $_SESSION['user_id'], $titulo, $descricao);

}
// concluir tarefa
if(isset($_POST['concluir'])){
    $id = $_POST['id'];

    Tarefa::concluir($pdo,$id);
}

header("Location: ../views/dashboard_tarefas.php");
exit;