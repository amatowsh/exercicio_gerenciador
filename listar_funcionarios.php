<?php
require_once 'classes/Conexao.php';
require_once 'classes/Funcionario.php';

$funcionarios = Funcionario::buscarTodos();

foreach ($funcionarios as $f) {
    echo "ID: " . $f->getId() . " - Nome: " . $f->getNome() . " - Cargo: " . 
    $f->getCargo() . " - Salário: " . $f->getSalario() . "<br>";
}
?>
