<?php
//Responsável pelo cadastro e login
session_start();

require_once "../config/database.php";
require_once "../models/Usuario.php";

$action = $_GET['action'];

if ($action == "cadastro") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // verifica se todos os campos foram preenchidos
    if (empty($nome) || empty($email) || empty($senha)) {
        header("Location: ../views/cadastro.php?erro=campos");
        exit;
    }

    // validação de senha forte
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/', $senha)) {
        header("Location: ../views/cadastro.php?erro=senha");
        exit;
    }

    // verifica se o email já existe
    $usuarioExistente = Usuario::buscarPorEmail($pdo, $email);

    if ($usuarioExistente) {
        header("Location: ../views/cadastro.php?erro=email");
        exit;
    }

    Usuario::create($pdo, $nome, $email, $senha);

    header("Location: ../views/login.php?sucesso=cadastro");
    exit;
}

if ($action == "login") {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        header("Location: ../views/login.php?erro=campos");
        exit;
    }

    $usuario = Usuario::buscarPorEmail($pdo, $email);

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        $_SESSION['user_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];

        header("Location: ../views/dashboard_tarefas.php");

    } else {

        header("Location: ../views/login.php?erro=login");
        exit;

    }
}