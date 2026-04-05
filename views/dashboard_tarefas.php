<title>Todas as tarefas - ToDo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<?php

session_start();

require_once "../config/database.php";
require_once "../models/Tarefa.php";

$tarefas = Tarefa::listarPorUsuario($pdo, $_SESSION['user_id']);

?>

<div class="container mt-4">

<h2 class="display-4">Bem-vindo, <?= $_SESSION['nome']?></h2>
<a href="criar_tarefa.php" class="btn btn-primary mb-3">Nova tarefa</a>
<h2 class="mb-4">Minhas tarefas</h2>



<table class="table table-striped">

<tr>
<th>Título</th>
<th>Descrição</th>
<th>Status</th>
</tr>

<?php foreach ($tarefas as $t): ?>

    <tr>

    <td><?= $t['titulo'] ?></td>

    <td><?= $t['descricao'] ?></td>

    <td>
    <?php if ($t['status'] == "pendente"): ?>
        <div class="dropdown">
        
        <button class="btn btn-warning btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">Pendente</button>

        <ul class="dropdown-menu">

        <li> 
        <form method="POST" action="../controllers/TarefaController.php">
            <input type="hidden" name="id" value="<?= $t['id'] ?>">
            <button class="dropdown-item" type="submit" name="concluir">Concluir</button>
        </form>
        </li>

        </ul>
        </div>

    <?php else: ?>
    <span class="badge bg-success">Concluída</span>
    <?php endif ?>
</td>
</tr>

<?php endforeach ?>

</table>


<a href="../logout.php" class="btn btn-danger">Sair</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>