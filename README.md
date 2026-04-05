Aplicação simples para gerenciamento de usuários e tarefas, desenvolvida como desafio técnico para o processo seletivo de estágio na Gerência de Desenvolvimento de Sistemas da Unimontes.

Funcionalidades: 

- Cadastro e login de usuários 

- Criação de tarefas vinculadas ao usuário logado 

- Listagem das tarefas do usuário 

- Marcar tarefas como concluídas

Tecnologias Utilizadas:
- PHP
- MySQL
- Bootstrap

Criação do banco de dados:
CREATE DATABASE gestao_tarefas;

Criaçao das tabelas do banco de dados:

CREATE TABLE USUARIO (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(255),
email VARCHAR(255) UNIQUE,
senha VARCHAR(255));

CREATE TABLE TAREFAS (
id INT AUTO_INCREMENT PRIMARY KEY,
id_usuario INT,
titulo VARCHAR(255),
descricao TEXT,
status ENUM('pendente','concluida') DEFAULT 'pendente',
FOREIGN KEY (id_usuario) REFERENCES usuario(id));

