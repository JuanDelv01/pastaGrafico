<?php
require_once 'conn.php';
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'insert') {
    $ano = intval($_POST['ano']);
    $transporte = floatval($_POST['transporte_urbano']);
    $cesta = floatval($_POST['cesta_basica']);
    $dolar = floatval($_POST['dolar']);
    if ($ano > 0) {
        $stmt = $pdo->prepare("INSERT INTO indicadores (ano, transporte_urbano, cesta_basica, dolar) VALUES (?,?,?,?)");
        try {
            $stmt->execute([$ano, $transporte, $cesta, $dolar]);
            $notice = 'Registro adicionado com sucesso!';
        } catch (PDOException $e) {
            $notice = 'Erro ao adicionar: ' . $e->getMessage();
        }
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    $id = intval($_POST['id']);
    $ano = intval($_POST['ano']);
    $transporte = floatval($_POST['transporte_urbano']);
    $cesta = floatval($_POST['cesta_basica']);
    $dolar = floatval($_POST['dolar']);
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE indicadores SET ano=?, transporte_urbano=?, cesta_basica=?, dolar=? WHERE id=?");
        $stmt->execute([$ano, $transporte, $cesta, $dolar, $id]);
        header("Location: index.php?updated=1");
        exit;
    }
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM indicadores WHERE id=?")->execute([$id]);
    header("Location: index.php?deleted=1");
    exit;
}
$rows = $pdo->query("SELECT * FROM indicadores ORDER BY ano ASC")->fetchAll(PDO::FETCH_ASSOC);
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM indicadores WHERE id=?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Juan e Ignes arrasam.com.br</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
  <h1><i class="ri-bar-chart-2-line"></i> Indicadores Econômicos</h1>
  <nav>
    <a href="index.php"><i class="ri-home-4-line"></i> Início</a>
    <a href="grafico.php"><i class="ri-line-chart-line"></i> Gráfico</a>
  </nav>
</header>

<main class="grid">
  <section class="card form-card">
    <h2><i class="ri-add-box-line"></i> <?php echo $edit ? 'Editar Registro' : 'Adicionar Registro'; ?></h2>
    <?php if(isset($_GET['deleted'])): ?><div class="notice">Registro excluído!</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="notice">Registro atualizado!</div><?php endif; ?>
    <?php if($notice): ?><div class="notice"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="action" value="<?= $edit ? 'update' : 'insert' ?>">
      <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

      <label for="ano">Ano</label>
      <input id="ano" name="ano" type="number" min="1900" max="2100" required value="<?= $edit['ano'] ?? '' ?>">

      <label for="transporte_urbano">Transporte Urbano (R$)</label>
      <input id="transporte_urbano" name="transporte_urbano" type="number" step="0.01" required value="<?= $edit['transporte_urbano'] ?? '' ?>">

      <label for="cesta_basica">Cesta Básica (R$)</label>
      <input id="cesta_basica" name="cesta_basica" type="number" step="0.01" required value="<?= $edit['cesta_basica'] ?? '' ?>">

      <label for="dolar">Dólar (US$)</label>
      <input id="dolar" name="dolar" type="number" step="0.01" required value="<?= $edit['dolar'] ?? '' ?>">

      <button type="submit" class="btn-save">
        <i class="ri-save-3-line"></i> <?= $edit ? 'Salvar' : 'Adicionar' ?>
      </button>
      <?php if($edit): ?>
        <a href="index.php" class="btn-cancel"><i class="ri-close-line"></i> Cancelar</a>
      <?php endif; ?>
    </form>
  </section>

  <section class="card table-card">
    <h2><i class="ri-database-2-line"></i> Dados Cadastrados</h2>
    <table>
      <thead>
        <tr><th>Ano</th><th>Transporte</th><th>Cesta</th><th>Dólar</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['ano']) ?></td>
          <td>R$ <?= number_format($r['transporte_urbano'],2,',','.') ?></td>
          <td>R$ <?= number_format($r['cesta_basica'],2,',','.') ?></td>
          <td>US$ <?= number_format($r['dolar'],2,',','.') ?></td>
          <td>
            <a href="?edit=<?= $r['id'] ?>" class="btn-edit"><i class="ri-edit-line"></i></a>
            <a href="?delete=<?= $r['id'] ?>" onclick="return confirm('Excluir registro?')" class="btn-del"><i class="ri-delete-bin-line"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
</main>

</body>
</html>
