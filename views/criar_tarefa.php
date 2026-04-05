<title>Criar Tarefa - ToDo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<form method="POST" action="../controllers/TarefaController.php">

<h3>Criar nova tarefa</h3>

<input class="form-control mb-2" type="text" name="titulo" placeholder="Título" required>

<textarea class="form-control mb-2" name="descricao"></textarea>

<button class="btn btn-primary" type="submit" name="criar">Criar Tarefa</button>

</form>