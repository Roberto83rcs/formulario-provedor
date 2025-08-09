<?php
include "conexao.php";

$sql = "SELECT * FROM clientes";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Clientes Cadastrados</h1>
    <table border="1" cellpadding="5">
        <tr>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['nome'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['telefone'] ?></td>
            <td>
                <a href="editar_cliente.php?id=<?= $row['id'] ?>">Editar</a> |
                <a href="excluir_cliente.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <a href="index.html">Voltar ao cadastro</a>
</body>

</html>