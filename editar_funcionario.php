<?php
require_once 'classes/Conexao.php';
require_once 'classes/Funcionario.php';

$id = $_GET['id']; // ID do funcionário a ser editado
$func = Funcionario::buscarPorId($id);

if ($func) {
    $func->setNome("Novo Nome");
    $func->setCargo("Novo Cargo");
    $func->setSalario(3500);

    if ($func->atualizar()) {
        echo "Funcionário atualizado!";
    } else {
        echo "Erro ao atualizar funcionário.";
    }
} else {
    echo "Funcionário não encontrado.";
}
?>
