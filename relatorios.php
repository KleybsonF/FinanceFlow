<?php 
session_start();
require 'conexao.php';

// Definir datas padrão (mês atual)
$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-01');
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-t');

// Validar datas
if (!empty($_GET['data_inicio']) && !empty($_GET['data_fim'])) {
    $data_inicio = $_GET['data_inicio'];
    $data_fim = $_GET['data_fim'];
}
?>
<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Relatórios - Sistema Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .stat-card {
            border-radius: 10px;
            border: none;
            transition: transform 0.2s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 10px 0;
        }
        
        .stat-icon {
            font-size: 2rem;
            opacity: 0.8;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 6px;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.1);
        }
        
        .table th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: var(--primary);
        }
        
        .period-badge {
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
  </head>
  <body>
    <?php include('navbar.php'); ?>
    <?php include('mensagem.php'); ?>
    
    <div class="container-fluid py-4">
        <div class="container">
            <!-- Cabeçalho -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 mb-1 fw-bold text-dark">Relatórios Financeiros</h2>
                    <p class="text-muted mb-0">Análise detalhada do seu fluxo de caixa</p>
                </div>
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Voltar
                </a>
            </div>

            <!-- Filtros -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-filter me-2"></i>Filtrar por Período
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">Data Início</label>
                            <input type="date" name="data_inicio" class="form-control" value="<?= $data_inicio ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Data Fim</label>
                            <input type="date" name="data_fim" class="form-control" value="<?= $data_fim ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Períodos Rápidos</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setPeriodo('hoje')">
                                    Hoje
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setPeriodo('mes_atual')">
                                    Mês Atual
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="setPeriodo('mes_anterior')">
                                    Mês Anterior
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i>Aplicar
                            </button>
                        </div>
                    </form>
                    <div class="mt-3">
                        <span class="period-badge">
                            <i class="fas fa-calendar me-1"></i>
                            <?= date('d/m/Y', strtotime($data_inicio)) ?> a <?= date('d/m/Y', strtotime($data_fim)) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Cards Principais -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-2">Saldo Atual</h6>
                                    <h2 class="stat-value">
                                        <?php
                                        $sql_saldo = "SELECT 
                                            SUM(CASE WHEN tipo = 'Receita' AND status = 'Pago' THEN valor ELSE 0 END) -
                                            SUM(CASE WHEN tipo = 'Despesa' AND status = 'Pago' THEN valor ELSE 0 END) as saldo
                                            FROM tabela 
                                            WHERE data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                        $result_saldo = mysqli_query($conexao, $sql_saldo);
                                        $saldo = mysqli_fetch_assoc($result_saldo);
                                        echo 'R$ ' . number_format($saldo['saldo'] ?? 0, 2, ',', '.');
                                        ?>
                                    </h2>
                                    <p class="mb-0 opacity-75">Receitas - Despesas (Pagas)</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-2">Valores a Receber</h6>
                                    <h2 class="stat-value">
                                        <?php
                                        $sql_receber = "SELECT SUM(valor) as total FROM tabela 
                                                      WHERE tipo = 'Receita' AND status = 'Pendente'
                                                      AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                        $result_receber = mysqli_query($conexao, $sql_receber);
                                        $receber = mysqli_fetch_assoc($result_receber);
                                        echo 'R$ ' . number_format($receber['total'] ?? 0, 2, ',', '.');
                                        ?>
                                    </h2>
                                    <p class="mb-0 opacity-75">Receitas Pendentes</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-arrow-down"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="card-title mb-2">Contas a Pagar</h6>
                                    <h2 class="stat-value">
                                        <?php
                                        $sql_pagar = "SELECT SUM(valor) as total FROM tabela 
                                                     WHERE tipo = 'Despesa' AND status = 'Pendente'
                                                     AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                        $result_pagar = mysqli_query($conexao, $sql_pagar);
                                        $pagar = mysqli_fetch_assoc($result_pagar);
                                        echo 'R$ ' . number_format($pagar['total'] ?? 0, 2, ',', '.');
                                        ?>
                                    </h2>
                                    <p class="mb-0 opacity-75">Despesas Pendentes</p>
                                </div>
                                <div class="stat-icon">
                                    <i class="fas fa-arrow-up"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards Secundários -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-0 bg-light">
                        <div class="card-body text-center">
                            <div class="stat-icon text-success mb-2">
                                <i class="fas fa-download"></i>
                            </div>
                            <h4 class="text-success fw-bold">
                                <?php
                                $sql_total_receitas = "SELECT SUM(valor) as total FROM tabela 
                                                    WHERE tipo = 'Receita'
                                                    AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                $result_total_receitas = mysqli_query($conexao, $sql_total_receitas);
                                $total_receitas = mysqli_fetch_assoc($result_total_receitas);
                                echo 'R$ ' . number_format($total_receitas['total'] ?? 0, 2, ',', '.');
                                ?>
                            </h4>
                            <p class="text-muted mb-0">Total Receitas</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-0 bg-light">
                        <div class="card-body text-center">
                            <div class="stat-icon text-danger mb-2">
                                <i class="fas fa-upload"></i>
                            </div>
                            <h4 class="text-danger fw-bold">
                                <?php
                                $sql_total_despesas = "SELECT SUM(valor) as total FROM tabela 
                                                    WHERE tipo = 'Despesa'
                                                    AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                $result_total_despesas = mysqli_query($conexao, $sql_total_despesas);
                                $total_despesas = mysqli_fetch_assoc($result_total_despesas);
                                echo 'R$ ' . number_format($total_despesas['total'] ?? 0, 2, ',', '.');
                                ?>
                            </h4>
                            <p class="text-muted mb-0">Total Despesas</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-0 bg-light">
                        <div class="card-body text-center">
                            <div class="stat-icon text-primary mb-2">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4 class="text-primary fw-bold">
                                <?php
                                $sql_pagas = "SELECT SUM(valor) as total FROM tabela 
                                            WHERE status = 'Pago'
                                            AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                $result_pagas = mysqli_query($conexao, $sql_pagas);
                                $pagas = mysqli_fetch_assoc($result_pagas);
                                echo 'R$ ' . number_format($pagas['total'] ?? 0, 2, ',', '.');
                                ?>
                            </h4>
                            <p class="text-muted mb-0">Transações Pagas</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="card stat-card border-0 bg-light">
                        <div class="card-body text-center">
                            <div class="stat-icon text-warning mb-2">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4 class="text-warning fw-bold">
                                <?php
                                $sql_pendentes = "SELECT SUM(valor) as total FROM tabela 
                                                WHERE status = 'Pendente'
                                                AND data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                $result_pendentes = mysqli_query($conexao, $sql_pendentes);
                                $pendentes = mysqli_fetch_assoc($result_pendentes);
                                echo 'R$ ' . number_format($pendentes['total'] ?? 0, 2, ',', '.');
                                ?>
                            </h4>
                            <p class="text-muted mb-0">Transações Pendentes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-chart-pie me-2"></i>Distribuição por Tipo
                        </div>
                        <div class="card-body">
                            <canvas id="graficoPizza" height="250"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-chart-bar me-2"></i>Resumo por Status
                        </div>
                        <div class="card-body">
                            <canvas id="graficoBarras" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabela Detalhada -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-2"></i>Detalhamento Financeiro
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Categoria</th>
                                    <th class="text-end">Receitas (Pagas)</th>
                                    <th class="text-end">Receitas (Pendentes)</th>
                                    <th class="text-end">Despesas (Pagas)</th>
                                    <th class="text-end">Despesas (Pendentes)</th>
                                    <th class="text-end">Saldo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_detalhes = "SELECT 
                                    SUM(CASE WHEN tipo = 'Receita' AND status = 'Pago' THEN valor ELSE 0 END) as receitas_pagas,
                                    SUM(CASE WHEN tipo = 'Receita' AND status = 'Pendente' THEN valor ELSE 0 END) as receitas_pendentes,
                                    SUM(CASE WHEN tipo = 'Despesa' AND status = 'Pago' THEN valor ELSE 0 END) as despesas_pagas,
                                    SUM(CASE WHEN tipo = 'Despesa' AND status = 'Pendente' THEN valor ELSE 0 END) as despesas_pendentes
                                    FROM tabela 
                                    WHERE data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                                $result_detalhes = mysqli_query($conexao, $sql_detalhes);
                                $detalhes = mysqli_fetch_assoc($result_detalhes);
                                
                                $saldo_total = ($detalhes['receitas_pagas'] + $detalhes['receitas_pendentes']) - 
                                              ($detalhes['despesas_pagas'] + $detalhes['despesas_pendentes']);
                                ?>
                                <tr>
                                    <td><strong>Total Geral</strong></td>
                                    <td class="text-end text-success fw-bold">R$ <?= number_format($detalhes['receitas_pagas'] ?? 0, 2, ',', '.') ?></td>
                                    <td class="text-end text-info fw-bold">R$ <?= number_format($detalhes['receitas_pendentes'] ?? 0, 2, ',', '.') ?></td>
                                    <td class="text-end text-danger fw-bold">R$ <?= number_format($detalhes['despesas_pagas'] ?? 0, 2, ',', '.') ?></td>
                                    <td class="text-end text-warning fw-bold">R$ <?= number_format($detalhes['despesas_pendentes'] ?? 0, 2, ',', '.') ?></td>
                                    <td class="text-end fw-bold <?= $saldo_total >= 0 ? 'text-success' : 'text-danger' ?>">
                                        R$ <?= number_format($saldo_total, 2, ',', '.') ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Funções para períodos rápidos
        function setPeriodo(tipo) {
            const hoje = new Date();
            let dataInicio, dataFim;

            switch(tipo) {
                case 'hoje':
                    dataInicio = dataFim = hoje.toISOString().split('T')[0];
                    break;
                case 'mes_atual':
                    dataInicio = new Date(hoje.getFullYear(), hoje.getMonth(), 1).toISOString().split('T')[0];
                    dataFim = new Date(hoje.getFullYear(), hoje.getMonth() + 1, 0).toISOString().split('T')[0];
                    break;
                case 'mes_anterior':
                    dataInicio = new Date(hoje.getFullYear(), hoje.getMonth() - 1, 1).toISOString().split('T')[0];
                    dataFim = new Date(hoje.getFullYear(), hoje.getMonth(), 0).toISOString().split('T')[0];
                    break;
            }

            document.querySelector('input[name="data_inicio"]').value = dataInicio;
            document.querySelector('input[name="data_fim"]').value = dataFim;
        }

        // Gráficos
        const ctxPizza = document.getElementById('graficoPizza').getContext('2d');
        const ctxBarras = document.getElementById('graficoBarras').getContext('2d');

        new Chart(ctxPizza, {
            type: 'pie',
            data: {
                labels: ['Receitas', 'Despesas'],
                datasets: [{
                    data: [
                        <?php
                        $sql_tipo = "SELECT 
                            SUM(CASE WHEN tipo = 'Receita' THEN valor ELSE 0 END) as receitas,
                            SUM(CASE WHEN tipo = 'Despesa' THEN valor ELSE 0 END) as despesas
                            FROM tabela 
                            WHERE data_transacao BETWEEN '$data_inicio' AND '$data_fim'";
                        $result_tipo = mysqli_query($conexao, $sql_tipo);
                        $tipo = mysqli_fetch_assoc($result_tipo);
                        echo ($tipo['receitas'] ?? 0) . ', ' . ($tipo['despesas'] ?? 0);
                        ?>
                    ],
                    backgroundColor: ['#28a745', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        new Chart(ctxBarras, {
            type: 'bar',
            data: {
                labels: ['Receitas Pagas', 'Receitas Pendentes', 'Despesas Pagas', 'Despesas Pendentes'],
                datasets: [{
                    label: 'Valores (R$)',
                    data: [
                        <?= $detalhes['receitas_pagas'] ?? 0 ?>,
                        <?= $detalhes['receitas_pendentes'] ?? 0 ?>,
                        <?= $detalhes['despesas_pagas'] ?? 0 ?>,
                        <?= $detalhes['despesas_pendentes'] ?? 0 ?>
                    ],
                    backgroundColor: ['#28a745', '#17a2b8', '#dc3545', '#ffc107'],
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString('pt-BR');
                            }
                        }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>