<?php
require_once 'ConexaoBD.php';

class Usuario {
    private $id;
    private $nome;
    private $cpf;
    private $email;
    private $senha;
    private $dataNascimento;

    // ===== GETTERS =====
    public function getID() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getCPF() { return $this->cpf; }
    public function getEmail() { return $this->email; }
    public function getDataNascimento() { return $this->dataNascimento; }

    // ===== LOGIN =====
    public function loginBD($cpf, $senha) {
        $conn = ConexaoBD::getConexao();
        $sql = "SELECT * FROM usuario WHERE cpf = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($senha, $row['senha'])) {
                $this->id = $row['idusuario'];
                $this->nome = $row['nome'];
                $this->cpf = $row['cpf'];
                $this->email = $row['email'];
                $this->dataNascimento = $row['dataNascimento'];
                // NÃO fecha a conexão aqui
                return $this;
            }
        }

        return false;
    }

    // ===== INSERIR NOVO USUÁRIO (Primeiro Acesso) =====
    public function inserir($nome, $cpf, $email, $senha, $dataNascimento) {
        $conn = ConexaoBD::getConexao();

        // Criptografa a senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Verifica se CPF ou email já existe
        $sqlCheck = "SELECT idusuario FROM usuario WHERE cpf=? OR email=?";
        $stmt = $conn->prepare($sqlCheck);
        $stmt->bind_param("ss", $cpf, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            return false; // usuário já existe
        }

        // Insere no banco
        $sql = "INSERT INTO usuario (nome, cpf, email, senha, dataNascimento, data_cadastro) 
                VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nome, $cpf, $email, $senhaHash, $dataNascimento);

        return $stmt->execute();
    }

    // ===== ATUALIZAR DADOS =====
    public function atualizar($id, $nome, $cpf, $email, $dataNascimento) {
        $conn = ConexaoBD::getConexao();
        $sql = "UPDATE usuario SET nome=?, cpf=?, email=?, dataNascimento=? WHERE idusuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nome, $cpf, $email, $dataNascimento, $id);
        return $stmt->execute();
    }

    // ===== BUSCAR POR ID =====
    public function buscarPorID($id) {
        $conn = ConexaoBD::getConexao();
        $sql = "SELECT * FROM usuario WHERE idusuario=? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $this->id = $row['idusuario'];
            $this->nome = $row['nome'];
            $this->cpf = $row['cpf'];
            $this->email = $row['email'];
            $this->dataNascimento = $row['dataNascimento'];
            return $this;
        }

        return false;
    }

    // ===== BUSCAR POR CPF E SENHA =====
    public function buscarPorCPFESenha($cpf, $senha) {
        $conn = ConexaoBD::getConexao();
        $sql = "SELECT * FROM usuario WHERE cpf=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $dados = $result->fetch_assoc();
            if (password_verify($senha, $dados['senha'])) {
                $usuario = new Usuario();
                $usuario->id = $dados['idusuario'];
                $usuario->nome = $dados['nome'];
                $usuario->cpf = $dados['cpf'];
                $usuario->email = $dados['email'];
                $usuario->senha = $dados['senha'];
                $usuario->dataNascimento = $dados['dataNascimento'];
                return $usuario;
            }
        }

        return null;
    }
}
?>
