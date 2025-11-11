<?php
/*
-------------------------------------------------------
 ARQUIVO: UsuarioController.php
 DESCRIÇÃO: Controlador responsável pelas operações de usuário
 AUTOR: Adenilton Gomes
 DATA: 2025
-------------------------------------------------------
*/

require_once "../Model/Usuario.php";

class UsuarioController {

    // ===== LOGIN =====
    public function login($cpf, $senha) {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->buscarPorCPFESenha($cpf, $senha);
        return $usuario;
    }

    // ===== CADASTRAR =====
    public function cadastrar($nome, $cpf, $email, $senha, $dataNascimento) {
        $usuarioModel = new Usuario();
        return $usuarioModel->inserir($nome, $cpf, $email, $senha, $dataNascimento);
    }

    // ===== ATUALIZAR DADOS =====
    public function atualizar($id, $nome, $cpf, $email, $dataNascimento) {
        $usuarioModel = new Usuario();
        return $usuarioModel->atualizar($id, $nome, $cpf, $email, $dataNascimento);
    }

    // ===== BUSCAR POR ID =====
    public function buscarPorID($id) {
        $usuarioModel = new Usuario();
        return $usuarioModel->buscarPorID($id);
    }
}
?>
