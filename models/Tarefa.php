<?php
class Tarefa {

public static function create($pdo,$id_usuario,$titulo,$descricao){
$stmt = $pdo->prepare("INSERT INTO tarefas (id_usuario,titulo,descricao) VALUES (?,?,?)");
return $stmt->execute([$id_usuario,$titulo,$descricao]);
}

public static function listarPorUsuario($pdo,$id_usuario){
$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id_usuario=?");
$stmt->execute([$id_usuario]);
return $stmt->fetchAll();
}

public static function concluir($pdo,$id){
$stmt = $pdo->prepare("UPDATE tarefas SET status='concluida' WHERE id=?");
return $stmt->execute([$id]);
}
}