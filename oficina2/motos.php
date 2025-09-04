<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Motos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Cadastro de Motos</h1>

    <form method="POST">
        <label for="cliente_id">Cliente:</label>
        <select name="cliente_id" required>
            <option value="">Selecione um cliente</option>
            <?php
            include 'conexao.php';
            $clientes = $conn->query("SELECT id, nome FROM clientes ORDER BY nome");
            while ($c = $clientes->fetch_assoc()) {
                echo "<option value='".$c['id']."'>".$c['nome']."</option>";
            }
            ?>
        </select>

        <label for="marca">Marca:</label>
        <input type="text" name="marca" required>

        <label for="modelo">Modelo:</label>
        <input type="text" name="modelo" required>

        <label for="ano">Ano:</label>
        <input type="number" name="ano" required>

        <label for="placa">Placa:</label>
        <input type="text" name="placa" required>

        <label for="chassi">Chassi:</label>
        <input type="text" name="chassi" required>

        <input type="submit" value="Cadastrar">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $cliente_id = $_POST['cliente_id'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $ano = $_POST['ano'];
        $placa = $_POST['placa'];
        $chassi = $_POST['chassi'];

        $sql = "INSERT INTO motos (cliente_id, marca, modelo, ano, placa, chassi) 
                VALUES ('$cliente_id', '$marca', '$modelo', '$ano', '$placa', '$chassi')";
        if ($conn->query($sql)) {
            echo "<p>Moto cadastrada com sucesso!</p>";
        } else {
            echo "<p>Erro: " . $conn->error . "</p>";
        }
    }

    $result = $conn->query("SELECT m.id, c.nome AS cliente, m.marca, m.modelo, m.ano, m.placa, m.chassi 
                            FROM motos m 
                            JOIN clientes c ON m.cliente_id = c.id");
    if ($result->num_rows > 0) {
        echo "<h2>Lista de Motos</h2>";
        echo "<table><tr><th>ID</th><th>Cliente</th><th>Marca</th><th>Modelo</th><th>Ano</th><th>Placa</th><th>Chassi</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row["id"]."</td>
                    <td>".$row["cliente"]."</td>
                    <td>".$row["marca"]."</td>
                    <td>".$row["modelo"]."</td>
                    <td>".$row["ano"]."</td>
                    <td>".$row["placa"]."</td>
                    <td>".$row["chassi"]."</td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>
</div>
</body>
</html>