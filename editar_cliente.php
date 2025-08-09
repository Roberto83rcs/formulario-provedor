<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM clientes WHERE id = $id";
    $result = $conn->query($sql);
    $cliente = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];

    $sql = "UPDATE clientes SET nome='$nome', email='$email', telefone='$telefone' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: listar_clientes.php");
        exit;
    } else {
        echo "Erro ao atualizar cliente.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
+

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Editar Cliente</h1>
    <form method="post">
        Nome: <input type="text" name="nome" value="<?= $cliente['nome'] ?>"><br>
        Email: <input type="email" name="email" value="<?= $cliente['email'] ?>"><br>
        Telefone: <input type="text" name="telefone" value="<?= $cliente['telefone'] ?>"><br><br>
        <button type="submit">Atualizar</button>
    </form>
</body>

</html>