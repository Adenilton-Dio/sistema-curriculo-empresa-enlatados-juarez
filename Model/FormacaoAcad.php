<?php
require_once 'ConexaoBD.php';

class FormacaoAcad {
    private $id;
    private $idusuario;
    private $inicio;
    private $fim;
    private $descricao;

    public function setIdUsuario($idusuario) { $this->idusuario = $idusuario; }
    public function setInicio($inicio) { $this->inicio = $inicio; }
    public function setFim($fim) { $this->fim = $fim; }
    public function setDescricao($descricao) { $this->descricao = $descricao; }

    public function inserirBD() {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "INSERT INTO formacaoAcademica (idusuario, inicio, fim, descricao) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $this->idusuario, $this->inicio, $this->fim, $this->descricao);
        $res = $stmt->execute();
        $conn->close();
        return $res;
    }

    public function listaFormacoes($idusuario) {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "SELECT * FROM formacaoAcademica WHERE idusuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idusuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $conn->close();
        return $result;
    }

    public function excluir($idformacao) {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "DELETE FROM formacaoAcademica WHERE idformacaoAcademica = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idformacao);
        $res = $stmt->execute();
        $conn->close();
        return $res;
    }
}
?>
