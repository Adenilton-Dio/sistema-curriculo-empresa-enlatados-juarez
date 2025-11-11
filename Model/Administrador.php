<?php
/*
-------------------------------------------------------
 ARQUIVO: Administrador.php
 DESCRIÇÃO: Classe responsável pelo gerenciamento dos dados do administrador
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

require_once 'ConexaoBD.php';

class Administrador {
    private $id;
    private $nome;
    private $login;
    private $senha;

    // Construtor
    public function __construct($id = 0, $nome = "", $login = "", $senha = "") {
        $this->id = $id;
        $this->nome = $nome;
        $this->login = $login;
        $this->senha = $senha;
    }

    // Getters e Setters
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getLogin() { return $this->login; }
    public function getSenha() { return $this->senha; }

    public function setId($id) { $this->id = $id; }
    public function setNome($nome) { $this->nome = $nome; }
    public function setLogin($login) { $this->login = $login; }
    public function setSenha($senha) { $this->senha = $senha; }

    // -------------------------------------------------------
    // MÉTODOS DE BANCO DE DADOS
    // -------------------------------------------------------

    // Autenticar administrador
    public function autenticar($login, $senha) {
        $conn = ConexaoBD::getConexao();
        $sql = "SELECT * FROM administrador WHERE login = ? AND senha = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $login, $senha);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $dados = $result->fetch_assoc();
            $this->id = $dados['idadministrador'];
            $this->nome = $dados['nome'];
            $this->login = $dados['login'];
            $this->senha = $dados['senha'];
            return true;
        }
        return false;
    }

    // Inserir administrador (usado apenas uma vez para cadastrar o admin inicial)
    public function inserirBD() {
        $conn = ConexaoBD::getConexao();
        $sql = "INSERT INTO administrador (nome, login, senha) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $this->nome, $this->login, $this->senha);
        return $stmt->execute();
    }

    // Listar administradores (opcional)
    public static function listarTodos() {
        $conn = ConexaoBD::getConexao();
        $sql = "SELECT * FROM administrador";
        $result = $conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
