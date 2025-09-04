<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Faturamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Relatório de Faturamento</h1>

    <form method="POST">
        <label for="inicio">Data Início:</label>
        <input type="date" name="inicio" required>

        <label for="fim">Data Fim:</label>
        <input type="date" name="fim" required>

        <input type="submit" value="Gerar Relatório">
    </form>

    <?php
    include 'conexao.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $inicio = $_POST['inicio'];
        $fim = $_POST['fim'];

        $sql = "SELECT SUM(valor) AS total FROM ordens_servico WHERE status='Finalizada' AND data_entrada BETWEEN '$inicio' AND '$fim'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        echo "<h2>Total Faturado: R$ " . number_format($row['total'], 2, ',', '.') . "</h2>";
    }
    ?>
</div>
</body>
</html>