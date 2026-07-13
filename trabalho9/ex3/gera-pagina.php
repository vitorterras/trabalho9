<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exercício 3 - Página Dinâmica</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <header>
    <h1>Exercício 3</h1>
    <p>Geração de conteúdo dinâmico via parâmetros de URL (GET)</p>
    <nav>
      <a href="../">Voltar ao Painel do Trabalho 9</a>
    </nav>
  </header>

  <main>
    <section class="card">
      <h2>Página HTML dinâmica</h2>
      <p>Quantidade solicitada (n): <strong><?php echo intval($_GET['n'] ?? 0); ?></strong></p>
      
      <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
        <?php
        $n = intval($_GET['n'] ?? 0);
        // Safety cap to prevent browser freeze on extremely large numbers
        $n = min(max($n, 0), 500); 
        for ($i = 0; $i < $n; $i++) {
          echo "<p>Programação para Internet</p>\n";
        }
        if ($n <= 0) {
          echo "<p style='color: var(--danger);'>Nenhum parágrafo foi gerado. Por favor, informe um número positivo na URL, por exemplo: <strong>?n=5</strong></p>";
        }
        ?>
      </div>
    </section>
  </main>
</body>
</html>
