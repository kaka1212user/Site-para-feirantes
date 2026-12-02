<?php
require_once "ConexaoSql.php";

class Manipula extends ConexaoSql {

    public function __construct() {
        parent::__construct();
        $this->garantirCampoImagemProduto();
    }

    private function limpar($valor) {
        return $this->conexao->real_escape_string($valor);
    }

    private function garantirCampoImagemProduto() {
        $consulta = $this->conexao->query("SHOW COLUMNS FROM tb_produto LIKE 'imagem_produto'");

        if ($consulta && $consulta->num_rows == 0) {
            $this->conexao->query("ALTER TABLE tb_produto ADD imagem_produto varchar(255) DEFAULT NULL");
        }
    }

    public function camposPreenchidos($campos) {
        foreach ($campos as $campo) {
            if (!isset($_POST[$campo]) || empty($_POST[$campo])) {
                return false;
            }
        }
        return true;
    }

    public function peloMenosUmCampoPreenchido($campos) {
        foreach ($campos as $campo) {
            if (isset($_POST[$campo]) && !empty($_POST[$campo])) {
                return true;
            }
        }
        return false;
    }

    public function imagemFoiEnviada($nome_campo) {
        return isset($_FILES[$nome_campo]) && $_FILES[$nome_campo]['error'] == 0 && !empty($_FILES[$nome_campo]['name']);
    }

    public function salvarImagemProduto($nome_campo) {
        if (!$this->imagemFoiEnviada($nome_campo)) {
            return "";
        }

        $pasta = "img/produtos/";

        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        $nome_original = $_FILES[$nome_campo]['name'];
        $extensao = strtolower(pathinfo($nome_original, PATHINFO_EXTENSION));

        $extensoes_permitidas = array("jpg", "jpeg", "png", "gif", "webp");

        if (!in_array($extensao, $extensoes_permitidas)) {
            return "";
        }

        $novo_nome = uniqid("produto_") . "." . $extensao;
        $caminho = $pasta . $novo_nome;

        if (move_uploaded_file($_FILES[$nome_campo]['tmp_name'], $caminho)) {
            return $caminho;
        }

        return "";
    }

    public function buscarUsuarioLogin($nome_usuario, $senha_usuario) {
        $nome_usuario = $this->limpar($nome_usuario);
        $senha_usuario = $this->limpar($senha_usuario);

        $sql = "SELECT * FROM tb_usuario
                WHERE nome_usuario = '$nome_usuario'
                AND senha_usuario = '$senha_usuario'";

        return $this->conexao->query($sql);
    }

    public function cpfExiste($cpf) {
        $cpf = $this->limpar($cpf);
        $sql = "SELECT * FROM tb_usuario WHERE cpf = '$cpf'";
        return $this->conexao->query($sql);
    }

    public function cadastrarUsuario($nome_usuario, $senha_usuario, $cpf, $telefone, $area_de_producao) {
        $nome_usuario = $this->limpar($nome_usuario);
        $senha_usuario = $this->limpar($senha_usuario);
        $cpf = $this->limpar($cpf);
        $telefone = $this->limpar($telefone);
        $area_de_producao = $this->limpar($area_de_producao);

        $sql = "INSERT INTO tb_usuario
                (nome_usuario, senha_usuario, cpf, telefone, area_de_producao, tipo_usuario)
                VALUES
                ('$nome_usuario','$senha_usuario','$cpf','$telefone','$area_de_producao','feirante')";

        return $this->conexao->query($sql);
    }

    public function listarUsuarios() {
        $sql = "SELECT * FROM tb_usuario";
        return $this->conexao->query($sql);
    }

    public function buscarUsuarioPorId($id_usuario) {
        $id_usuario = $this->limpar($id_usuario);
        $sql = "SELECT * FROM tb_usuario WHERE id_usuario = '$id_usuario'";
        return $this->conexao->query($sql);
    }

    public function atualizarUsuario($id_usuario, $nome_usuario, $cpf, $telefone, $area_de_producao, $tipo_usuario) {
        $id_usuario = $this->limpar($id_usuario);
        $nome_usuario = $this->limpar($nome_usuario);
        $cpf = $this->limpar($cpf);
        $telefone = $this->limpar($telefone);
        $area_de_producao = $this->limpar($area_de_producao);
        $tipo_usuario = $this->limpar($tipo_usuario);

        $sql = "UPDATE tb_usuario SET
                nome_usuario = '$nome_usuario',
                cpf = '$cpf',
                telefone = '$telefone',
                area_de_producao = '$area_de_producao',
                tipo_usuario = '$tipo_usuario'
                WHERE id_usuario = '$id_usuario'";

        return $this->conexao->query($sql);
    }

    public function deletarProdutosDoUsuario($id_usuario) {
        $id_usuario = $this->limpar($id_usuario);
        $sql = "DELETE FROM tb_produto WHERE id_usuario = '$id_usuario'";
        return $this->conexao->query($sql);
    }

    public function deletarUsuario($id_usuario) {
        $id_usuario = $this->limpar($id_usuario);
        $sql = "DELETE FROM tb_usuario WHERE id_usuario = '$id_usuario'";
        return $this->conexao->query($sql);
    }

    public function cadastrarProduto($id_usuario, $nome_produto, $preco_produto, $quantidade_produto, $unidade_produto, $categoria_produto, $validade_produto, $local_feira, $descricao_produto, $imagem_produto) {
        $id_usuario = $this->limpar($id_usuario);
        $nome_produto = $this->limpar($nome_produto);
        $preco_produto = $this->limpar($preco_produto);
        $quantidade_produto = $this->limpar($quantidade_produto);
        $unidade_produto = $this->limpar($unidade_produto);
        $categoria_produto = $this->limpar($categoria_produto);
        $validade_produto = $this->limpar($validade_produto);
        $local_feira = $this->limpar($local_feira);
        $descricao_produto = $this->limpar($descricao_produto);
        $imagem_produto = $this->limpar($imagem_produto);

        $sql = "INSERT INTO tb_produto
                (id_usuario, nome_produto, preco_produto, quantidade_produto, unidade_produto, categoria_produto, validade_produto, local_feira, descricao_produto, imagem_produto)
                VALUES
                ('$id_usuario', '$nome_produto', '$preco_produto', '$quantidade_produto', '$unidade_produto', '$categoria_produto', '$validade_produto', '$local_feira', '$descricao_produto', '$imagem_produto')";

        return $this->conexao->query($sql);
    }

    public function listarProdutosComDono() {
        $sql = "SELECT tb_produto.*, tb_usuario.nome_usuario
                FROM tb_produto
                INNER JOIN tb_usuario
                ON tb_produto.id_usuario = tb_usuario.id_usuario";
        return $this->conexao->query($sql);
    }

    public function listarProdutosPublicos() {
        $sql = "SELECT tb_produto.*, tb_usuario.nome_usuario, tb_usuario.tipo_usuario
                FROM tb_produto
                INNER JOIN tb_usuario
                ON tb_produto.id_usuario = tb_usuario.id_usuario
                ORDER BY tb_produto.id_produto DESC";
        return $this->conexao->query($sql);
    }

    public function listarProdutosDoUsuario($id_usuario) {
        $id_usuario = $this->limpar($id_usuario);
        $sql = "SELECT * FROM tb_produto WHERE id_usuario = '$id_usuario'";
        return $this->conexao->query($sql);
    }

    public function buscarProdutoPorId($id_produto) {
        $id_produto = $this->limpar($id_produto);
        $sql = "SELECT * FROM tb_produto WHERE id_produto = '$id_produto'";
        return $this->conexao->query($sql);
    }

    public function atualizarProduto($id_produto, $nome_produto, $preco_produto, $quantidade_produto, $unidade_produto, $categoria_produto, $validade_produto, $local_feira, $descricao_produto, $imagem_produto = "", $id_usuario = null) {
        $id_produto = $this->limpar($id_produto);
        $nome_produto = $this->limpar($nome_produto);
        $preco_produto = $this->limpar($preco_produto);
        $quantidade_produto = $this->limpar($quantidade_produto);
        $unidade_produto = $this->limpar($unidade_produto);
        $categoria_produto = $this->limpar($categoria_produto);
        $validade_produto = $this->limpar($validade_produto);
        $local_feira = $this->limpar($local_feira);
        $descricao_produto = $this->limpar($descricao_produto);
        $imagem_produto = $this->limpar($imagem_produto);

        $sql = "UPDATE tb_produto SET
                nome_produto = '$nome_produto',
                preco_produto = '$preco_produto',
                quantidade_produto = '$quantidade_produto',
                unidade_produto = '$unidade_produto',
                categoria_produto = '$categoria_produto',
                validade_produto = '$validade_produto',
                local_feira = '$local_feira',
                descricao_produto = '$descricao_produto'";

        if (!empty($imagem_produto)) {
            $sql .= ", imagem_produto = '$imagem_produto'";
        }

        $sql .= " WHERE id_produto = '$id_produto'";

        if ($id_usuario !== null) {
            $id_usuario = $this->limpar($id_usuario);
            $sql .= " AND id_usuario = '$id_usuario'";
        }

        return $this->conexao->query($sql);
    }

    public function deletarProduto($id_produto) {
        $id_produto = $this->limpar($id_produto);
        $sql = "DELETE FROM tb_produto WHERE id_produto = '$id_produto'";
        return $this->conexao->query($sql);
    }

    public function erro() {
        return $this->conexao->error;
    }

    public function pesquisarProdutosAdmin($pesquisa) {
        $pesquisa = $this->limpar($pesquisa);

        $sql = "SELECT tb_produto.*, tb_usuario.nome_usuario
                FROM tb_produto
                INNER JOIN tb_usuario
                ON tb_produto.id_usuario = tb_usuario.id_usuario
                WHERE tb_produto.nome_produto LIKE '%$pesquisa%'
                OR tb_produto.categoria_produto LIKE '%$pesquisa%'
                OR tb_produto.local_feira LIKE '%$pesquisa%'
                OR tb_produto.descricao_produto LIKE '%$pesquisa%'
                OR tb_usuario.nome_usuario LIKE '%$pesquisa%'
                ORDER BY tb_produto.id_produto DESC";

        return $this->conexao->query($sql);
    }

    public function pesquisarProdutosFeirante($id_usuario, $pesquisa) {
        $id_usuario = $this->limpar($id_usuario);
        $pesquisa = $this->limpar($pesquisa);

        $sql = "SELECT * FROM tb_produto
                WHERE id_usuario = '$id_usuario'
                AND (
                    nome_produto LIKE '%$pesquisa%'
                    OR categoria_produto LIKE '%$pesquisa%'
                    OR local_feira LIKE '%$pesquisa%'
                    OR descricao_produto LIKE '%$pesquisa%'
                )
                ORDER BY id_produto DESC";

        return $this->conexao->query($sql);
    }

    public function pesquisarProdutosPublicos($pesquisa) {
        $pesquisa = $this->limpar($pesquisa);

        $sql = "SELECT tb_produto.*, tb_usuario.nome_usuario, tb_usuario.tipo_usuario
                FROM tb_produto
                INNER JOIN tb_usuario
                ON tb_produto.id_usuario = tb_usuario.id_usuario
                WHERE tb_produto.nome_produto LIKE '%$pesquisa%'
                OR tb_produto.categoria_produto LIKE '%$pesquisa%'
                OR tb_produto.local_feira LIKE '%$pesquisa%'
                OR tb_produto.descricao_produto LIKE '%$pesquisa%'
                OR tb_usuario.nome_usuario LIKE '%$pesquisa%'
                ORDER BY tb_produto.id_produto DESC";

        return $this->conexao->query($sql);
    }
}
?>