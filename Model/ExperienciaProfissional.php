<?php
require_once 'ConexaoBD.php';

class ExperienciaProfissional {
    private $id;
    private $idusuario;
    private $inicio;
    private $fim;
    private $empresa;
    private $descricao;

    public function setIdUsuario($idusuario) { $this->idusuario = $idusuario; }
    public function setInicio($inicio) { $this->inicio = $inicio; }
    public function setFim($fim) { $this->fim = $fim; }
    public function setEmpresa($empresa) { $this->empresa = $empresa; }
    public function setDescricao($descricao) { $this->descricao = $descricao; }

    public function inserirBD() {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "INSERT INTO experienciaProfissional (idusuario, inicio, fim, empresa, descricao) VALUES (?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $this->idusuario, $this->inicio, $this->fim, $this->empresa, $this->descricao);
        $res = $stmt->execute();
        $conn->close();
        return $res;
    }

    public function listaExperiencia($idusuario) {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "SELECT * FROM experienciaProfissional WHERE idusuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idusuario);
        $stmt->execute();
        $result = $stmt->get_result();
        $conn->close();
        return $result;
    }

    // NOVO MÉTODO PARA EXCLUIR
    public function excluir($idexperiencia) {
        $con = new ConexaoBD();
        $conn = $con->conectar();
        $sql = "DELETE FROM experienciaProfissional WHERE idexperienciaprofissional=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idexperiencia);
        $res = $stmt->execute();
        $conn->close();
        return $res;
    }
}
?>
