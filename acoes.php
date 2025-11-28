<?php
session_start();
require 'conexao.php';

// FUNÇÃO DE CRIAR
if (isset($_POST['criar_conta'])) {
    $descricao = mysqli_real_escape_string($conexao, trim($_POST['descricao']));
    $valor = mysqli_real_escape_string($conexao, trim($_POST['valor']));
    $tipo = mysqli_real_escape_string($conexao, trim($_POST['tipo']));
    $data_transacao = mysqli_real_escape_string($conexao, trim($_POST['data_transacao']));
    $status = mysqli_real_escape_string($conexao, trim($_POST['status']));
    
    $sql = "INSERT INTO tabela (descricao, valor, tipo, data_transacao, status) VALUES ('$descricao', '$valor', '$tipo', '$data_transacao', '$status' )";

    mysqli_query($conexao, $sql);

    if (mysqli_affected_rows($conexao) > 0) {
        $_SESSION['message'] = 'Conta adicionada com sucesso';
        header('Location: index.php');
        exit;
    } else{
        $_SESSION['message'] = 'Conta não criada';
        header('Location: index.php');
        exit;
    }
}

// FUNÇÃO DE EDIT
if (isset($_POST['editar_conta'])) {
    $conta_id = mysqli_real_escape_string($conexao, $_POST['conta_id']);
    $descricao = mysqli_real_escape_string($conexao, trim($_POST['descricao']));
    $valor = mysqli_real_escape_string($conexao, trim($_POST['valor']));
    $tipo = mysqli_real_escape_string($conexao, trim($_POST['tipo']));
    $data_transacao = mysqli_real_escape_string($conexao, trim($_POST['data_transacao']));
    $status = mysqli_real_escape_string($conexao, trim($_POST['status']));
    
    $sql = "UPDATE tabela SET 
            descricao = '$descricao', 
            valor = '$valor', 
            tipo = '$tipo', 
            data_transacao = '$data_transacao', 
            status = '$status' 
            WHERE id = '$conta_id'";

    if(mysqli_query($conexao, $sql)) {
        $_SESSION['message'] = '✅ Conta atualizada com sucesso!';
    } else {
        $_SESSION['message'] = '❌ Erro ao atualizar conta: ' . mysqli_error($conexao);
    }
    
    header('Location: index.php');
    exit;
}


// FUNÇÃO DE DELETE
if (isset($_POST['delete_conta'])) {
    $conta_id = mysqli_real_escape_string($conexao, $_POST['conta_id']);
    
    // 1. Excluir a conta
    $sql_delete = "DELETE FROM tabela WHERE id = '$conta_id'";
    
    if(mysqli_query($conexao, $sql_delete)) {
        // 2. Reorganizar os IDs
        $sql_reorganize = "SET @count = 0;
                          UPDATE tabela SET id = @count:= @count + 1;
                          ALTER TABLE tabela AUTO_INCREMENT = 1;";
        
        // Executar cada query separadamente
        mysqli_query($conexao, "SET @count = 0");
        mysqli_query($conexao, "UPDATE tabela SET id = @count:= @count + 1");
        mysqli_query($conexao, "ALTER TABLE tabela AUTO_INCREMENT = 1");
        
        $_SESSION['message'] = '✅ Conta excluída e IDs reorganizados com sucesso!';
    } else {
        $_SESSION['message'] = '❌ Erro ao excluir conta: ' . mysqli_error($conexao);
    }
    
    header('Location: index.php');
    exit;
}
?>