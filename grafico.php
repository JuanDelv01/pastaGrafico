<?php
require_once 'conn.php';
$rows = $pdo->query("SELECT * FROM indicadores ORDER BY ano ASC")->fetchAll(PDO::FETCH_ASSOC);
$anos = array_column($rows, 'ano');
$transporte = array_column($rows, 'transporte_urbano');
$cesta = array_column($rows, 'cesta_basica');
$dolar = array_column($rows, 'dolar');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gráfico de Indicadores de Juan e ignes</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<header class="topbar">
  <h1><i class="ri-line-chart-line"></i> Gráfico de Indicadores</h1>
  <nav>
    <a href="index.php"><i class="ri-home-4-line"></i> Início</a>
    <a href="grafico.php"><i class="ri-line-chart-line"></i> Gráfico</a>
    <a href="tabela.php"><i class="ri-table-2-line"></i> Tabela</a>
  </nav>
</header>
<main class="grid">
  <section class="card" style="grid-column: 1 / span 2; text-align:center;">
    <h2><i class="ri-bar-chart-2-line"></i> Evolução dos Indicadores Econômicos (2000–2025)</h2>
    <canvas id="grafico"></canvas>
  </section>
</main>
<script>
const ctx = document.getElementById('grafico');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($anos) ?>,
    datasets: [
      {
        label: 'Transporte Urbano (R$)',
        data: <?= json_encode($transporte) ?>,
        borderColor: '#86c79a',
        backgroundColor: 'rgba(134, 199, 154, 0.2)',
        tension: 0.4,
        borderWidth: 2
      },
      {
        label: 'Cesta Básica (R$)',
        data: <?= json_encode($cesta) ?>,
        borderColor: '#f7d56b',
        backgroundColor: 'rgba(247, 213, 107, 0.2)',
        tension: 0.4,
        borderWidth: 2
      },
      {
        label: 'Dólar (US$)',
        data: <?= json_encode($dolar) ?>,
        borderColor: '#e97d7d',
        backgroundColor: 'rgba(233, 125, 125, 0.2)',
        tension: 0.4,
        borderWidth: 2
      }
    ]
  },
  options: {
    responsive: true,
    scales: {
      x: {
        grid: { color: 'rgba(0,0,0,0.05)' }
      },
      y: {
        grid: { color: 'rgba(0,0,0,0.05)' },
        beginAtZero: false
      }
    },
    plugins: {
      legend: {
        position: 'top',
        labels: { color: '#333', font: { size: 13 } }
      },
      title: {
        display: false
      }
    }
  }
});
</script>
</body>
</html>
