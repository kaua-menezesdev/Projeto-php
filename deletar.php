<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $tarefas = file("tarefas.txt");

    if (isset($tarefas[$id])) {
        unset($tarefas[$id]);
        file_put_contents("tarefas.txt", implode("", $tarefas));
    }
}
header("Location: index.php");
exit;