<?php

require "cadastros.php";

// coleta os dados do formulário
$nome = $_POST["nome"] ?? "";
$cpf = $_POST["cpf"] ?? "";
$email = $_POST["email"] ?? "";
$senha = $_POST["senha"] ?? "";
$cep = $_POST["cep"] ?? "";
$endereco = $_POST["endereco"] ?? "";
$bairro = $_POST["bairro"] ?? "";
$cidade = $_POST["cidade"] ?? "";
$estado = $_POST["estado"] ?? "";

// cria um novo cadastro e acrescenta no arquivo de texto
adicionaCadastro($nome, $cpf, $email, $senha, $cep, $endereco, $bairro, $cidade, $estado);

// redireciona o navegador para a página de opções
header("location: index.html");
exit();

?>
