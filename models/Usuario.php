<?php
class Usuario {

    public static function create($pdo, $nome, $email, $senha){
        $stmt = $pdo->prepare("INSERT INTO usuario (nome,email,senha) VALUES (?,?,?)");
        return $stmt->execute([$nome,$email,password_hash($senha,PASSWORD_DEFAULT)]);
    }

    public static function buscarPorEmail($pdo, $email){
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email=?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
}