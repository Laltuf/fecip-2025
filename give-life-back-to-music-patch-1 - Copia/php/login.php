<?php
<?php
// Dados de conexão
$host = 'localhost';
$db   = 'NOME_DO_SEU_BANCO';
$user = 'SEU_USUARIO';
$pass = 'SUA_SENHA';
$port = '5432';

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Recebe dados do formulário
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Consulta o usuário
    $stmt = $pdo->prepare("SELECT * FROM cadastros WHERE email = :email AND senha = :senha");
    $stmt->execute(['email' => $email, 'senha' => $senha]);
    $user = $stmt->fetch();

    if ($user) {
        echo "Login realizado com sucesso!";
        // Redirecione ou inicie sessão aqui
    } else {
        echo "E-mail ou senha incorretos.";
    }
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>