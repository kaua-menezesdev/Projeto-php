<?php
if (isset($_POST["tarefa"])) {
    $t = trim($_POST["tarefa"]);
    if ($t !== "") {
        file_put_contents("tarefas.txt", $t . PHP_EOL, FILE_APPEND);
    }
}
header("Location: index.php");
exit;