<?php
class Conexao {
    // Configurações do banco de dados
    private const HOST = "localhost";
    private const DBNAME = "empresa_tech";
    private const USER = "root";
    private const PASS = "fatec";

    // Método para retornar a conexão PDO
    public static function getConexao() {
        try {
            $conexao = new PDO(
                "mysql:host=" . self::HOST . ";dbname=" . self::DBNAME . ";charset=utf8", self::USER, self::PASS
            );

            // Configuração de PDO para lançar exceções em caso de erro
            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conexao;

        } catch (PDOException $e) {
            die("Erro na conexão com o banco de dados: " . $e->getMessage());
        }
    }
}
