<?php

class Cadastro
{
  public $nome;
  public $cpf;
  public $email;
  public $senha;
  public $cep;
  public $endereco;
  public $bairro;
  public $cidade;
  public $estado;

  function __construct($nome, $cpf, $email, $senha, $cep, $endereco, $bairro, $cidade, $estado)
  {
    $this->nome = $nome;
    $this->cpf = $cpf;
    $this->email = $email;
    $this->senha = $senha;
    $this->cep = $cep;
    $this->endereco = $endereco;
    $this->bairro = $bairro;
    $this->cidade = $cidade;
    $this->estado = $estado;
  }
}

function adicionaCadastro($nome, $cpf, $email, $senha, $cep, $endereco, $bairro, $cidade, $estado)
{
  // Replace semicolons to prevent delimiter issues
  $nome = str_replace(';', ' ', $nome);
  $cpf = str_replace(';', ' ', $cpf);
  $email = str_replace(';', ' ', $email);
  $senha = str_replace(';', ' ', $senha);
  $cep = str_replace(';', ' ', $cep);
  $endereco = str_replace(';', ' ', $endereco);
  $bairro = str_replace(';', ' ', $bairro);
  $cidade = str_replace(';', ' ', $cidade);
  $estado = str_replace(';', ' ', $estado);

  $arq = fopen("cadastros.txt", "a");
  if ($arq) {
    fwrite($arq, "{$nome};{$cpf};{$email};{$senha};{$cep};{$endereco};{$bairro};{$cidade};{$estado}\n");
    fclose($arq);
  }
}

function carregaCadastros()
{
  $arrayCadastros = [];

  if (!file_exists("cadastros.txt")) {
    return $arrayCadastros;
  }

  $arq = fopen("cadastros.txt", "r");
  if (!$arq)
    return $arrayCadastros;

  while (!feof($arq)) {
    $linha = trim(fgets($arq));
    if ($linha != "") {
      list($nome, $cpf, $email, $senha, $cep, $endereco, $bairro, $cidade, $estado) = array_pad(explode(';', $linha), 9, '');
      $novoCadastro = new Cadastro($nome, $cpf, $email, $senha, $cep, $endereco, $bairro, $cidade, $estado);
      $arrayCadastros[] = $novoCadastro;
    }
  }

  fclose($arq);
  return $arrayCadastros;
}
?>
