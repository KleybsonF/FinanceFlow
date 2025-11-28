<?php 
session_start();
require 'conexao.php';

// Filtros
$busca = isset($_GET['busca']) ? $_GET['busca'] : '';
$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : '';
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : '';
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$status_filtro = isset($_GET['status']) ? $_GET['status'] : '';

// Construir query com filtros
$sql = "SELECT * FROM tabela WHERE 1=1";
$params = [];

if (!empty($busca)) {
    $sql .= " AND (descricao LIKE ?)";
    $params[] = "%$busca%";
}

if (!empty($data_inicio)) {
    $sql .= " AND data_transacao >= ?";
    $params[] = $data_inicio;
}

if (!empty($data_fim)) {
    $sql .= " AND data_transacao <= ?";
    $params[] = $data_fim;
}

if (!empty($tipo_filtro)) {
    $sql .= " AND tipo = ?";
    $params[] = $tipo_filtro;
}

if (!empty($status_filtro)) {
    $sql .= " AND status = ?";
    $params[] = $status_filtro;
}

$sql .= " ORDER BY id DESC";

// Preparar e executar query
if (!empty($params)) {
    $stmt = mysqli_prepare($conexao, $sql);
    $types = str_repeat('s', count($params));
    mysqli_stmt_bind_param($stmt, $types, ...$params);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conexao, $sql);
}
?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestão Financeira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #34495e;
            --success: #27ae60;
            --danger: #e74c3c;
            --warning: #f39c12;
            --info: #3498db;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .navbar-custom {
            background: var(--primary) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .card-header {
            background: var(--primary);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .table th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: var(--primary);
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-1px);
        }
        
        .btn-sm {
            border-radius: 5px;
        }
        
        .filter-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.1);
        }
        
        .badge {
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 6px;
        }
        
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
    </style>
  </head>
  <body>
    <?php include('navbar.php'); ?>
    
    <div class="container-fluid py-4">
        <div class="container">
            <?php include ('mensagem.php'); ?>
            
            <!-- Cabeçalho e Botão -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-1 fw-bold text-dark">Transações Financeiras</h2>
                    <p class="text-muted mb-0">Gerencie seu fluxo de caixa</p>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card">
                <div class="card-header bg-light text-dark">
                    <i class="fas fa-filter me-2"></i>Filtros
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Buscar</label>
                            <input type="text" name="busca" class="form-control" placeholder="Descrição..." value="<?= htmlspecialchars($busca) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Data Início</label>
                            <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Data Fim</label>
                            <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Tipo</label>
                            <select name="tipo" class="form-select">
                                <option value="">Todos</option>
                                <option value="Receita" <?= $tipo_filtro == 'Receita' ? 'selected' : '' ?>>Receita</option>
                                <option value="Despesa" <?= $tipo_filtro == 'Despesa' ? 'selected' : '' ?>>Despesa</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">Todos</option>
                                <option value="Pago" <?= $status_filtro == 'Pago' ? 'selected' : '' ?>>Pago</option>
                                <option value="Pendente" <?= $status_filtro == 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabela -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-list me-2"></i>Histórico de Transações</span>
                    <span class="badge bg-secondary">
                        <?= mysqli_num_rows($result) ?> registro(s)
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="80">ID</th>
                                    <th>Descrição</th>
                                    <th width="120">Valor</th>
                                    <th width="100">Tipo</th>
                                    <th width="110">Data</th>
                                    <th width="100">Status</th>
                                    <th width="120" class="text-center">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php foreach($result as $conta): 
                                        $data_formatada = date('d/m/Y', strtotime($conta['data_transacao']));
                                        $valor_formatado = number_format($conta['valor'], 2, ',', '.');
                                        $cor_tipo = ($conta['tipo'] == 'Receita') ? 'text-success' : 'text-danger';
                                        $badge_status = ($conta['status'] == 'Pago') ? 'bg-success' : 'bg-warning';
                                    ?>
                                    <tr>
                                        <td class="fw-bold text-muted">#<?= $conta['id'] ?></td>
                                        <td><?= htmlspecialchars($conta['descricao']) ?></td>
                                        <td class="fw-bold <?= $cor_tipo ?>">
                                            R$ <?= $valor_formatado ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $conta['tipo'] == 'Receita' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= $conta['tipo'] ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= $data_formatada ?></td>
                                        <td>
                                            <span class="badge <?= $badge_status ?>">
                                                <?= $conta['status'] ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="conta-edit.php?id=<?= $conta['id'] ?>" class="btn btn-outline-warning btn-sm" title="Editar">
                                                    <i class="fas fa-edit me-1"></i>
                                                </a>
                                                <form action="acoes.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="conta_id" value="<?= $conta['id'] ?>">
                                                    <button type="submit" name="delete_conta" class="btn btn-outline-danger btn-sm" 
                                                            onclick="return confirm('Excluir esta transação?')" title="Excluir">
                                                        <i class="fas fa-trash me-1"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                                            Nenhuma transação encontrada
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>