<?php
// index.php — Avaliação Diagnóstica (Desenvolvimento Web II)


declare(strict_types=1);
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Avaliação Diagnóstica — Desenvolvimento Web II</title>
  <style>
    :root { font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', monospace; }
    body { margin: 24px; line-height: 1.4; }
    h1 { margin: 0 0 16px; }
    section { border: 1px solid #ddd; padding: 16px; border-radius: 12px; margin: 20px 0; }
    h2 { margin: 0 0 12px; font-size: 1.1rem; }
    code, .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
    .ok { color: #0b7285; }
    .warn { color: #a61e4d; }
    .info { color: #495057; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #e9ecef; padding: 6px 8px; text-align: left; }
    .totais { font-weight: 600; }
  </style>
</head>
<body>
  <h1>Avaliação Diagnóstica — Desenvolvimento Web II</h1>

  <?php
  // =============================
  // QUESTÃO 01 
  // Sistema de Climatização
  // =============================
  ?>
  <section id="q1">
    <h2>QUESTÃO 01 — Monitoramento de Temperaturas</h2>
    <?php
      $t1 = 18.5;
      $t2 = 31.0;
      $t3 = 27.3;
      $t4 = 14.2;
      $t5 = 33.8;

      $temperaturas = [$t1, $t2, $t3, $t4, $t5];
      $soma = 0.0;

      echo "<ul>";
      foreach ($temperaturas as $idx => $temp) {
        $hora = $idx + 1;
        $soma += $temp;

        if ($temp > 30) {
          $status = '<span class="warn">Alerta: temperatura alta!</span>';
        } elseif ($temp < 15) {
          $status = '<span class="warn">Alerta: temperatura baixa!</span>';
        } else {
          $status = '<span class="ok">Temperatura normal.</span>';
        }

        // Corrigido: concatenação com °C fora do nome da variável
        echo "<li>Hora {$hora}: " . number_format($temp, 1, ',', '.') . " °C — {$status}</li>";
      }
      echo "</ul>";

      $media = $soma / count($temperaturas);
      echo "<p><strong>Média das temperaturas:</strong> " . number_format($media, 2, ',', '.') . " °C</p>";
    ?>
  </section>

  <?php
  // =============================
  // QUESTÃO 02 — Tabuada
  // =============================
  ?>
  <section id="q2">
    <h2>QUESTÃO 02 — Tabuada com Par/Ímpar</h2>
    <?php
      $n = 7;
      echo "<p>Tabuada do número <strong>{$n}</strong>:</p>";
      echo "<table>";
      echo "<tr><th>Cálculo</th><th>Resultado</th><th>Par/Ímpar</th></tr>";
      for ($i = 1; $i <= 10; $i++) {
        $resultado = $n * $i;
        $paridade = ($resultado % 2 === 0) ? 'Par' : 'Ímpar';
        echo "<tr><td>{$n} x {$i}</td><td>{$resultado}</td><td>{$paridade}</td></tr>";
      }
      echo "</table>";
    ?>
  </section>

  <?php
  // =============================
  // QUESTÃO 03 — Compras
  // =============================
  ?>
  <section id="q3">
    <h2>QUESTÃO 03 — Total de Compra com Desconto</h2>
    <?php
      $p1 = 45.90;
      $p2 = 89.99;
      $p3 = 32.50;
      $p4 = 120.00;
      $p5 = 25.75;

      $total = $p1 + $p2 + $p3 + $p4 + $p5;

      echo "<p>Produtos da compra:</p>";
      echo "<ul>";
      echo "<li>Produto 1: R$ " . number_format($p1, 2, ',', '.') . "</li>";
      echo "<li>Produto 2: R$ " . number_format($p2, 2, ',', '.') . "</li>";
      echo "<li>Produto 3: R$ " . number_format($p3, 2, ',', '.') . "</li>";
      echo "<li>Produto 4: R$ " . number_format($p4, 2, ',', '.') . "</li>";
      echo "<li>Produto 5: R$ " . number_format($p5, 2, ',', '.') . "</li>";
      echo "</ul>";

      echo "<p class=\"totais\">Total da compra: R$ " . number_format($total, 2, ',', '.') . "</p>";

      if ($total > 200) {
        $desconto = $total * 0.10;
        $final = $total - $desconto;
        echo "<p>Desconto de 10% aplicado: R$ " . number_format($desconto, 2, ',', '.') . "</p>";
        echo "<p class=\"totais\">Valor final com desconto: R$ " . number_format($final, 2, ',', '.') . "</p>";
      } else {
        echo "<p class=\"info\">Nenhum desconto aplicado.</p>";
      }
    ?>
  </section>

  <?php
  // =============================
  // QUESTÃO 04 — Idades
  // =============================
  ?>
  <section id="q4">
    <h2>QUESTÃO 04 — Classificação por Faixa Etária</h2>
    <?php
      $i1 = 8;
      $i2 = 15;
      $i3 = 35;
      $i4 = 67;
      $i5 = 12;

      $idades = [$i1, $i2, $i3, $i4, $i5];

      $contC = 0; $contA = 0; $contD = 0; $contI = 0;

      echo "<ul>";
      foreach ($idades as $idx => $idade) {
        $pessoa = $idx + 1;
        if ($idade < 13) { $classe = 'Criança'; $contC++; }
        elseif ($idade <= 19) { $classe = 'Adolescente'; $contA++; }
        elseif ($idade <= 59) { $classe = 'Adulto'; $contD++; }
        else { $classe = 'Idoso'; $contI++; }
        echo "<li>Pessoa {$pessoa} — Idade: {$idade} anos → <strong>{$classe}</strong></li>";
      }
      echo "</ul>";

      echo "<p class=\"totais\">Resumo por categoria:</p>";
      echo "<ul>";
      echo "<li>Crianças: {$contC} pessoa(s)</li>";
      echo "<li>Adolescentes: {$contA} pessoa(s)</li>";
      echo "<li>Adultos: {$contD} pessoa(s)</li>";
      echo "<li>Idosos: {$contI} pessoa(s)</li>";
      echo "</ul>";
    ?>
  </section>

  <hr />
  <p class="info">© <?php echo date('Y'); ?> — by sergiosatdeveloper.</p>
</body>
</html>
