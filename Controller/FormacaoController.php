<?php
require_once '../Model/FormacaoAcad.php';

class FormacaoController {

    // Inserir nova formação acadêmica
    public function inserir($idusuario, $inicio, $fim, $descricao) {
        $form = new FormacaoAcad();
        $form->setIdUsuario($idusuario);
        $form->setInicio($inicio);
        $form->setFim($fim);
        $form->setDescricao($descricao);
        return $form->inserirBD();
    }

    // Excluir formação acadêmica pelo ID
    public function excluir($idformacao) {
        $form = new FormacaoAcad();
        return $form->excluir($idformacao);
    }
}
?>
