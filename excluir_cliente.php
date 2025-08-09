<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM clientes WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: listar_clientes.php");
        exit;
    } else {
        echo "Erro ao excluir cliente.";
    }
}
?>