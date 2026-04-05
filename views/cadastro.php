<title>Criar Conta - ToDo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">

<div class="row justify-content-center">
<div class="col-md-4">

    <h2 class="text-center mt-5 mb-4">Criar Conta</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == "email"): ?>
    
    <div class="alert alert-danger">
        Este email já está cadastrado.
    </div>
    
<?php endif; ?>

<?php if (isset($_GET['erro']) && $_GET['erro'] == "senha"): ?>
    
    <div class="alert alert-danger">
        A senha deve ter no mínimo 8 caracteres, incluindo letra, número e caractere especial.
    </div>
    
<?php endif; ?>

<form method="POST" action="../controllers/AuthController.php?action=cadastro">

<div class="mb-3">
    <label class="form-label">Nome</label>
    <input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Senha</label>
    <input type="password" name="senha" class="form-control" required>
</div>


<button type="submit" class="btn btn-success w-100">Cadastrar</button>

</form>
</div>
</div>