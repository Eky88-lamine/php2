<?php
require_once __DIR__ . '/funcoes.php';
exigirAdmin();
require_once __DIR__ . '/conexao.php';

$pratos = $pdo->query('SELECT * FROM pratos ORDER BY id DESC')->fetchAll();
$mensagens = ['adicionado'=>'Prato adicionado com sucesso.', 'editado'=>'Prato atualizado com sucesso.', 'eliminado'=>'Prato eliminado com sucesso.'];
cabecalho('Administração');
?>
<main class="admin-wrap">
  <h1>Gestão de pratos</h1>
  <p>Bem-vindo, <?= h($_SESSION['admin_nome']) ?>. Existem <?= count($pratos) ?> pratos.</p>
  <?php if (isset($mensagens[$_GET['estado'] ?? ''])): ?><p class="notice"><?= h($mensagens[$_GET['estado']]) ?></p><?php endif; ?>
  <p style="margin:20px 0"><a class="receita-btn" href="prato.php" style="text-decoration:none">+ Adicionar prato</a></p>
  <div class="admin-table">
  <table>
    <thead><tr><th>Imagem</th><th>Nome</th><th>País</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach ($pratos as $p): ?>
      <tr>
        <td><img src="<?= h(imagem($p['imagem'])) ?>" alt="" onerror="this.onerror=null;this.src='sem-imagem.svg'"></td>
        <td><?= h($p['nome']) ?></td>
        <td><?= h($p['pais']) ?></td>
        <td><div class="actions">
          <a class="receita-btn" href="prato.php?id=<?= (int)$p['id'] ?>">Editar</a>
          <form method="post" action="eliminar_prato.php" onsubmit="return confirm('Eliminar este prato?')">
            <input type="hidden" name="csrf" value="<?= h(csrf()) ?>">
            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
            <button class="receita-btn">Eliminar</button>
          </form>
        </div></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$pratos): ?><tr><td colspan="4">Ainda não existem pratos.</td></tr><?php endif; ?>
    </tbody>
  </table>
  </div>
</main>
<?php rodape(); ?>
