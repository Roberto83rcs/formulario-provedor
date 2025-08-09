<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "conexao.php";

    $nome     = $_POST['nome'];
    $cpf      = $_POST['cpf'];
    $email    = $_POST['email'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];
    $numero   = $_POST['numero'];
    $bairro   = $_POST['bairro'];
    $cidade   = $_POST['cidade'];
    $estado   = $_POST['estado'];
    $plano    = $_POST['plano'];

    $sql = "INSERT INTO clientes 
    (nome, cpf, email, telefone, endereco, numero, bairro, cidade, estado, plano) 
    VALUES 
    ('$nome', '$cpf', '$email', '$telefone', '$endereco', '$numero', '$bairro', '$cidade', '$estado', '$plano')";

    if ($conn->query($sql) === TRUE) {
        header("Location: listar_clientes.php");
        exit;
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Acesso inválido!";
}
?>