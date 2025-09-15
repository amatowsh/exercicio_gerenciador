<?php
require_once 'classes/Conexao.php';
require_once 'classes/Funcionario.php';

$id = $_GET['id']; // ID do funcionário a ser deletado
$func = Funcionario::buscarPorId($id);

if ($func) {
    if ($func->deletar()) {
        echo "Funcionário deletado!";
    } else {
        echo "Erro ao deletar funcionário.";
    }
} else {
    echo "Funcionário não encontrado.";
}
?>
