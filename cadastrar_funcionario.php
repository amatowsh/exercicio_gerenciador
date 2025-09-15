<?php
require_once __DIR__ . '/classes/Conexao.php';
require_once __DIR__ . '/classes/Funcionario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cargo = $_POST['cargo'];
    $salario = $_POST['salario'];

    $salario = str_replace('.', '', $salario);
    $salario = str_replace(',', '.', $salario);
    $salario = floatval($salario);

    $func = new Funcionario($nome, $cargo, $salario);

    if ($func->salvar()) {
        echo "Funcionário cadastrado com sucesso!<br>";
    } else {
        echo "Erro ao cadastrar funcionário!<br>";
    }

    echo '<a href="formulario.html">Voltar</a>';
}
?>
