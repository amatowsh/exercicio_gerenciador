<?php
require_once "Conexao.php";

class Projeto {
    private $id;
    private $nome_projeto;
    private $descricao;
    private $status_projeto;

    public function __construct(string $nome_projeto, string $descricao, string $status_projeto, int $id = null) {
        $this->id = $id;
        $this->nome_projeto = $nome_projeto;
        $this->descricao = $descricao;
        $this->status_projeto = $status_projeto;
    }

    public function getId() { return $this->id; }
    public function getNomeProjeto() { return $this->nome_projeto; }
    public function getDescricao() { return $this->descricao; }
    public function getStatusProjeto() { return $this->status_projeto; }

    public function setNomeProjeto($nome) { $this->nome_projeto = $nome; }
    public function setDescricao($desc) { $this->descricao = $desc; }
    public function setStatusProjeto($status) { $this->status_projeto = $status; }

    // CRUD -----------------------------

    public function salvar(): bool {
        try {
            $con = Conexao::getConexao();
            $sql = "INSERT INTO projetos (nome_projeto, descricao, status_projeto) VALUES (:nome, :descricao, :status)";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":nome", $this->nome_projeto);
            $stmt->bindParam(":descricao", $this->descricao);
            $stmt->bindParam(":status", $this->status_projeto);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function atualizar(): bool {
        if (!$this->id) return false;
        try {
            $con = Conexao::getConexao();
            $sql = "UPDATE projetos SET nome_projeto = :nome, descricao = :descricao, status_projeto = :status WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":nome", $this->nome_projeto);
            $stmt->bindParam(":descricao", $this->descricao);
            $stmt->bindParam(":status", $this->status_projeto);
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
            $sql = "DELETE FROM projetos WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function buscarTodos(): array {
        $projetos = [];
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM projetos";
            $stmt = $con->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $projetos[] = new Projeto($row["nome_projeto"], $row["descricao"], $row["status_projeto"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return $projetos;
    }

    public static function buscarPorId(int $id): ?Projeto {
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM projetos WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Projeto($row["nome_projeto"], $row["descricao"], $row["status_projeto"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return null;
    }
}
