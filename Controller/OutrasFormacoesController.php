<?php
require_once '../Model/OutrasFormacoes.php';

class OutrasFormacoesController {

    public function inserir($idusuario, $inicio, $fim, $descricao) {
        $of = new OutrasFormacoes();
        $of->setIdUsuario($idusuario);
        $of->setInicio($inicio);
        $of->setFim($fim);
        $of->setDescricao($descricao);
        return $of->inserirBD();
    }

    // Novo método para excluir
    public function excluir($idoutrasformacoes) {
        $of = new OutrasFormacoes();
        return $of->excluir($idoutrasformacoes);
    }
}
?>
