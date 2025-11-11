<?php
require_once 'ConexaoBD.php';

class OutrasFormacoes {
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
        $sql = "INSERT INTO outrasFormacoes (idusuario, inicio, fim, descricao) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isss", $this->idusuario, $this->inicio, $this->fim, $this->descricao);
        $res = $stmt->execute();
        $conn->close();
        return $res;
    }

    public function listaOutras($idusuario) {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "SELECT * FROM outrasFormacoes WHERE idusuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idusuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $conn->close();
        return $result;
    }
    public function excluir($idoutrasformacoes) {
    $con = new ConexaoBD();
    $conn = $con->conectar();
    $sql = "DELETE FROM outrasFormacoes WHERE idoutrasformacoes = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idoutrasformacoes);
    $res = $stmt->execute();
    $conn->close();
    return $res;
}

}
?>
