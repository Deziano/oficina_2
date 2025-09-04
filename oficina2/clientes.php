<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cadastro de Clientes</h1>

    <form method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required>

        <label for="telefone">Telefone:</label>
        <input type="text" name="telefone" required>

        <label for="email">E-mail:</label>
        <input type="email" name="email" required>

        <input type="submit" value="Cadastrar">
    </form>

    <?php
    include 'conexao.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nome = $_POST['nome'];
        $telefone = $_POST['telefone'];
        $email = $_POST['email'];

        $sql = "INSERT INTO clientes (nome, telefone, email) VALUES ('$nome', '$telefone', '$email')";
        $conn->query($sql);
    }

    $result = $conn->query("SELECT * FROM clientes");
    if ($result->num_rows > 0) {
        echo "<h2>Lista de Clientes</h2>";
        echo "<table><tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Email</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["nome"]."</td><td>".$row["telefone"]."</td><td>".$row["email"]."</td></tr>";
        }
        echo "</table>";
    }
    ?>
</div>
</body>
</html>