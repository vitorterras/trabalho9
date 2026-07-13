<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 2 - Listagem de Usuários</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    body {
      background-color: #0f172a;
      color: #f8fafc;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      padding: 2rem 1rem;
    }
    .card-list {
      background-color: #1e293b;
      border: 1px solid #334155;
      border-radius: 12px;
      padding: 2rem;
      max-width: 1200px;
      margin: 0 auto;
      overflow-x: auto;
    }
    .table {
      color: #f8fafc;
      border-color: #334155;
    }
    .table-striped tbody tr:nth-of-type(odd) {
      background-color: rgba(255, 255, 255, 0.03);
      color: #f8fafc;
    }
    .table-striped tbody tr:nth-of-type(even) {
      background-color: transparent;
      color: #f8fafc;
    }
    .table th {
      border-bottom: 2px solid #6366f1;
      color: #c7d2fe;
    }
    .table td {
      border-color: #334155;
    }
    header {
      text-align: center;
      margin-bottom: 2rem;
    }
    header h1 {
      font-size: 2.25rem;
      background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.5rem;
    }
    header nav a {
      color: #6366f1;
      text-decoration: none;
      font-weight: 500;
    }
    header nav a:hover {
      color: #4f46e5;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <header>
    <h1>Usuários Cadastrados</h1>
    <nav>
      <a href="index.html">Voltar ao Painel do Exercício 2</a>
    </nav>
  </header>

  <main>
    <div class="card-list">
      <h3 class="mb-4">Lista de Registros (Lidos do Arquivo <i>cadastros.txt</i>)</h3>
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Nome</th>
            <th>CPF</th>
            <th>E-mail</th>
            <th>Senha</th>
            <th>CEP</th>
            <th>Endereço</th>
            <th>Bairro</th>
            <th>Cidade</th>
            <th>UF</th>
          </tr>
        </thead>
        <tbody>
          <?php
          require "cadastros.php";
          $arrayCadastros = carregaCadastros();
          if (count($arrayCadastros) === 0) {
            echo "<tr><td colspan='9' class='text-center text-muted py-4'>Nenhum usuário cadastrado até o momento.</td></tr>";
          } else {
            foreach ($arrayCadastros as $cadastro) {
              $nome = htmlspecialchars($cadastro->nome);
              $cpf = htmlspecialchars($cadastro->cpf);
              $email = htmlspecialchars($cadastro->email);
              $senha = htmlspecialchars($cadastro->senha);
              $cep = htmlspecialchars($cadastro->cep);
              $endereco = htmlspecialchars($cadastro->endereco);
              $bairro = htmlspecialchars($cadastro->bairro);
              $cidade = htmlspecialchars($cadastro->cidade);
              $estado = htmlspecialchars($cadastro->estado);
              echo <<<HTML
                <tr>
                  <td>$nome</td>
                  <td>$cpf</td>
                  <td>$email</td>
                  <td><code>$senha</code></td>
                  <td>$cep</td>
                  <td>$endereco</td>
                  <td>$bairro</td>
                  <td>$cidade</td>
                  <td>$estado</td>
                </tr>
              HTML;
            }
          }
          ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
