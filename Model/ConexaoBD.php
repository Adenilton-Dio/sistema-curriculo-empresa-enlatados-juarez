<?php
class ConexaoBD {
    private static $host = "localhost";
    private static $usuario = "root";
    private static $senha = "";
    private static $banco = "projeto_final";
    private static $conexao = null;

    // MÉTODO ESTÁTICO — usado em Usuario::buscarPorCPFESenha()
    public static function getConexao() {
        if (self::$conexao == null) {
            self::$conexao = new mysqli(self::$host, self::$usuario, self::$senha, self::$banco);
            if (self::$conexao->connect_error) {
                die("Erro de conexão com o banco: " . self::$conexao->connect_error);
            }
        }
        return self::$conexao;
    }

    // MÉTODO DE INSTÂNCIA — usado em Usuario::loginBD() e atualizarBD()
    public function conectar() {
        $conn = new mysqli(self::$host, self::$usuario, self::$senha, self::$banco);
        if ($conn->connect_error) {
            die("Erro de conexão com o banco: " . $conn->connect_error);
        }
        return $conn;
    }
}
?>
