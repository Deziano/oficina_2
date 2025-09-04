<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ordens de Serviço</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Ordens de Serviço</h1>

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

        <label for="moto_id">Moto:</label>
        <select name="moto_id" required>
            <option value="">Selecione uma moto</option>
            <?php
            $motos = $conn->query("SELECT m.id, c.nome, m.marca, m.modelo, m.placa 
                                   FROM motos m 
                                   JOIN clientes c ON m.cliente_id = c.id
                                   ORDER BY c.nome");
            while ($m = $motos->fetch_assoc()) {
                echo "<option value='".$m['id']."'>".$m['nome']." - ".$m['marca']." ".$m['modelo']." (".$m['placa'].")</option>";
            }
            ?>
        </select>

        <label for="data_entrada">Data de Entrada:</label>
        <input type="date" name="data_entrada" required>

        <label for="problema">Problema:</label>
        <textarea name="problema" required></textarea>

        <label for="valor">Valor:</label>
        <input type="number" step="0.01" name="valor" required>

        <input type="submit" value="Cadastrar OS">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $cliente_id = $_POST['cliente_id'];
        $moto_id = $_POST['moto_id'];
        $data_entrada = $_POST['data_entrada'];
        $problema = $_POST['problema'];
        $valor = $_POST['valor'];

        $sql = "INSERT INTO ordens_servico (cliente_id, moto_id, data_entrada, problema, status, valor) 
                VALUES ('$cliente_id', '$moto_id', '$data_entrada', '$problema', 'Aberta', '$valor')";
        if ($conn->query($sql)) {
            echo "<p>Ordem de serviço cadastrada com sucesso!</p>";
        } else {
            echo "<p>Erro: " . $conn->error . "</p>";
        }
    }

    $result = $conn->query("SELECT os.id, c.nome AS cliente, m.marca, m.modelo, os.data_entrada, os.problema, os.status, os.valor 
                            FROM ordens_servico os
                            JOIN clientes c ON os.cliente_id = c.id
                            JOIN motos m ON os.moto_id = m.id");
    if ($result->num_rows > 0) {
        echo "<h2>Lista de Ordens de Serviço</h2>";
        echo "<table><tr><th>ID</th><th>Cliente</th><th>Moto</th><th>Data Entrada</th><th>Problema</th><th>Status</th><th>Valor</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row["id"]."</td>
                    <td>".$row["cliente"]."</td>
                    <td>".$row["marca"]." ".$row["modelo"]."</td>
                    <td>".$row["data_entrada"]."</td>
                    <td>".$row["problema"]."</td>
                    <td>".$row["status"]."</td>
                    <td>R$ ".$row["valor"]."</td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>
</div>
</body>
</html>