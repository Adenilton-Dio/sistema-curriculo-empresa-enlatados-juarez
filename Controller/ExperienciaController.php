<?php
require_once '../Model/ExperienciaProfissional.php';

class ExperienciaController {
    public function inserir($idusuario, $inicio, $fim, $empresa, $descricao) {
        $exp = new ExperienciaProfissional();
        $exp->setIdUsuario($idusuario);
        $exp->setInicio($inicio);
        $exp->setFim($fim);
        $exp->setEmpresa($empresa);
        $exp->setDescricao($descricao);
        return $exp->inserirBD();
    }

    // NOVO MÉTODO PARA EXCLUIR
    public function excluir($idexperiencia) {
        $exp = new ExperienciaProfissional();
        return $exp->excluir($idexperiencia);
    }
}
?>
