<?php
if (!file_exists("tarefas.txt")) {
    file_put_contents("tarefas.txt", "");
}
$tarefas = file("tarefas.txt", FILE_IGNORE_NEW_LINES);
?>
<div class="container">
<h2>Lista de Tarefas</h2>

<form method="POST" action="salvar.php">
    <input type="text" name="tarefa" required>
    <button>Adicionar</button>
</form>

<ul>
<?php foreach($tarefas as $i => $t): ?> 
  <li>
    <?php echo htmlspecialchars($t); ?>
    <a href="deletar.php?id=<?php echo $i; ?>">❌</a>
  </li>
<?php endforeach; ?>
</ul>
<head>
  