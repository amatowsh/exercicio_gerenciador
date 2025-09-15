<?php
require_once "Conexao.php";

class Funcionario {
    private $id;
    private $nome;
    private $cargo;
    private $salario;

    // Construtor
    public function __construct(string $nome, string $cargo, float $salario, int $id = null) {
        $this->id = $id;
        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;
    }

    // Getters e Setters
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getCargo() { return $this->cargo; }
    public function getSalario() { return $this->salario; }

    public function setNome($nome) { $this->nome = $nome; }
    public function setCargo($cargo) { $this->cargo = $cargo; }
    public function setSalario($salario) { $this->salario = $salario; }

    // CRUD
    public function salvar(): bool {
        try {
            $con = Conexao::getConexao();
            $sql = "INSERT INTO funcionarios (nome, cargo, salario) VALUES (:nome, :cargo, :salario)";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":cargo", $this->cargo);
            $stmt->bindParam(":salario", $this->salario);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function atualizar(): bool {
        if (!$this->id) return false;
        try {
            $con = Conexao::getConexao();
            $sql = "UPDATE funcionarios SET nome = :nome, cargo = :cargo, salario = :salario WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":nome", $this->nome);
            $stmt->bindParam(":cargo", $this->cargo);
            $stmt->bindParam(":salario", $this->salario);
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deletar(): bool {
        if (!$this->id) return false;
        try {
            $con = Conexao::getConexao();
            $sql = "DELETE FROM funcionarios WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function buscarTodos(): array {
        $funcionarios = [];
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM funcionarios";
            $stmt = $con->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $funcionarios[] = new Funcionario($row["nome"], $row["cargo"], $row["salario"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return $funcionarios;
    }

    public static function buscarPorId(int $id): ?Funcionario {
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM funcionarios WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Funcionario($row["nome"], $row["cargo"], $row["salario"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return null;
    }
}
