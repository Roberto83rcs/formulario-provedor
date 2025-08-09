<?php
include "conexao.php";

$id       = $_POST['id'];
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

$sql = "UPDATE clientes SET
    nome='$nome',
    cpf='$cpf',
    email='$email',
    telefone='$telefone',
    endereco='$endereco',
    numero='$numero',
    bairro='$bairro',
    cidade='$cidade',
    estado='$estado',
    plano='$plano'
    WHERE id=$id";

if ($conexao->query($sql) === TRUE) {
    header("Location: listar_clientes.php");
    exit();
} else {
    echo "Erro ao atualizar: " . $conexao->error;
}
?>