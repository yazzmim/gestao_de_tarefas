<title>Login - ToDo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">

<div class="row justify-content-center">

<div class="col-md-4">

<h2 class="text-center mt-5 mb-4">Login</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == "login"): ?>

    <div class="alert alert-danger">
        Email ou senha inválidos
    </div>

<?php endif; ?>

<form method="POST" action="../controllers/AuthController.php?action=login">

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Senha</label>
<input type="password" name="senha" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary w-100">
Entrar
</button>

</form>

<div class="text-center mt-3">

<a href="cadastro.php">
Criar conta
</a>

</div>

</div>

</div>

</div>