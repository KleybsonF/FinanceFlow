<?php 
session_start();
require 'conexao.php';

// BUSCAR DADOS DA CONTA
if (isset($_GET['id'])) {
    $conta_id = mysqli_real_escape_string($conexao, $_GET['id']);
    $sql = "SELECT * FROM tabela WHERE id='$conta_id'";
    $query = mysqli_query($conexao, $sql);

    if (mysqli_num_rows($query) > 0) {
        $conta = mysqli_fetch_assoc($query);
        
        // Formatar data para o input
        $data_formatada = date('Y-m-d', strtotime($conta['data_transacao']));
    } else {
        $_SESSION['message'] = "❌ Conta não encontrada!";
        header("Location: index.php");
        exit;
    }
} else {
    $_SESSION['message'] = "❌ ID não especificado!";
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Conta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include('navbar.php'); ?>
    <?php include('mensagem.php'); ?>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Editar conta: <?= $conta['descricao'] ?>
                            <a href="index.php" class="btn btn-danger float-end">Voltar</a>
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="acoes.php" method="POST">
                            <input type="hidden" name="conta_id" value="<?= $conta['id'] ?>">
                            
                            <div class="mb-3">
                                <label>Descrição</label>
                                <input type="text" name="descricao" class="form-control" 
                                       value="<?= htmlspecialchars($conta['descricao']) ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Valor</label>
                                <input type="number" step="0.01" name="valor" class="form-control" 
                                       value="<?= $conta['valor'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Tipo</label>
                                <select name="tipo" class="form-control" required>
                                    <option value="Receita" <?= ($conta['tipo'] == 'Receita') ? 'selected' : '' ?>>Receita</option>
                                    <option value="Despesa" <?= ($conta['tipo'] == 'Despesa') ? 'selected' : '' ?>>Despesa</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label>Data</label>
                                <input type="date" name="data_transacao" class="form-control" 
                                       value="<?= $data_formatada ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Pago" <?= ($conta['status'] == 'Pago') ? 'selected' : '' ?>>Pago</option>
                                    <option value="Pendente" <?= ($conta['status'] == 'Pendente') ? 'selected' : '' ?>>Pendente</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <button type="submit" name="editar_conta" class="btn btn-primary">Atualizar conta</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>