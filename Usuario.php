<?php
require_once "Conexao.php";

class Usuario {
    private $id;
    private $email;
    private $senha;

    public function __construct(string $email, string $senha, int $id = null) {
        $this->id = $id;
        $this->email = $email;
        $this->senha = $senha;
    }

    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function getSenha() { return $this->senha; }

    public function setEmail($email) { $this->email = $email; }
    public function setSenha($senha) { $this->senha = $senha; }

    // CRUD 

    public function salvar(): bool {
        try {
            $con = Conexao::getConexao();
            $sql = "INSERT INTO usuarios (email, senha) VALUES (:email, :senha)";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":email", $this->email);
            $senhaHash = password_hash($this->senha, PASSWORD_DEFAULT);
            $stmt->bindParam(":senha", $senhaHash);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function atualizar(): bool {
        if (!$this->id) return false;
        try {
            $con = Conexao::getConexao();
            $sql = "UPDATE usuarios SET email = :email, senha = :senha WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":email", $this->email);
            $senhaHash = password_hash($this->senha, PASSWORD_DEFAULT);
            $stmt->bindParam(":senha", $senhaHash);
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
            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $this->id);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function buscarTodos(): array {
        $usuarios = [];
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM usuarios";
            $stmt = $con->query($sql);
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $usuarios[] = new Usuario($row["email"], $row["senha"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return $usuarios;
    }

    public static function buscarPorId(int $id): ?Usuario {
        try {
            $con = Conexao::getConexao();
            $sql = "SELECT * FROM usuarios WHERE id = :id";
            $stmt = $con->prepare($sql);
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                return new Usuario($row["email"], $row["senha"], $row["id"]);
            }
        } catch (PDOException $e) {}
        return null;
    }
}
