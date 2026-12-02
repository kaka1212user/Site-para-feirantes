<?php
class ConexaoSql {
    protected $conexao;

    public function __construct() {
        $host = "localhost";
        $usuario = "root";
        $senha = "";
        $banco = "feira";

        $this->conexao = new mysqli($host, $usuario, $senha, $banco);

        if ($this->conexao->connect_error) {
            die("Erro de conexão: " . $this->conexao->connect_error);
        }
    }

    public function getConexao() {
        return $this->conexao;
    }
}
?>
