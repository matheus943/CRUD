<?php
session_start();
require 'conexao.php';

// Criar Usuario
if (isset($_POST['create_usuario'])){
    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = trim($_POST['data_nascimento']);
    
    // Tratando a data para evitar o erro de string vazia
    $data_nascimento_db = !empty($data_nascimento) ? "'$data_nascimento'" : "NULL";
    
    $senha = isset($_POST['senha']) ? password_hash(trim($_POST['senha']), PASSWORD_DEFAULT) : '';

    // Note que tiramos as aspas de '$data_nascimento' pois a variável já pode ser NULL
    $sql = "INSERT INTO usuarios (nome, email, data_nascimento, senha) 
            VALUES ('$nome', '$email', $data_nascimento_db, '$senha')";

    try {
        mysqli_query($conexao, $sql);

        if(mysqli_affected_rows($conexao) > 0) {
            $_SESSION['mensagem'] = 'Usuário criado com sucesso.';
        } else {
            $_SESSION['mensagem'] = 'Usuário não cadastrado.';
        }
    } catch (mysqli_sql_exception $e) {
        // Se der erro no banco (como o da data), ele cai aqui
        $_SESSION['mensagem'] = 'Erro ao cadastrar: Verifique se os dados estão corretos.';
    }

    header('Location: index.php');
    exit;
}

// Atualizar Usuario
if (isset($_POST['update_usuario'])) {
    $usuario_id = mysqli_real_escape_string($conexao, trim($_POST['usuario_id']));

    $nome = mysqli_real_escape_string($conexao, trim($_POST['nome']));
    $email = mysqli_real_escape_string($conexao, trim($_POST['email']));
    $data_nascimento = trim($_POST['data_nascimento']);
    $senha = mysqli_real_escape_string($conexao, trim($_POST['senha']));
    
    $sql = "UPDATE usuarios SET nome = '$nome', email = '$email', data_nascimento = '$data_nascimento'";

    if(!empty($senha)) {
        $sql .= ", senha ='" . password_hash($senha, PASSWORD_DEFAULT) . "'";
    }

    $sql .= " WHERE id = '$usuario_id'";

    mysqli_query($conexao, $sql);

    if(mysqli_affected_rows($conexao) > 0) {
        $_SESSION['mensagem'] = 'Usuário atualizado com sucesso';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['mensagem'] = 'Usuário não foi atualizado';
        header('Location: index.php');
        exit;
    }
}


// Excluir Usuario
if (isset($_POST['delete_usuario'])) {
    $usuario_id = mysqli_real_escape_string($conexao, trim($_POST['delete_usuario']));

    $sql = "DELETE FROM usuarios WHERE id='$usuario_id'";
    mysqli_query($conexao, $sql);

    if(mysqli_affected_rows($conexao) > 0) {
        $_SESSION['mensagem'] = 'Usuário foi excluido com sucesso';
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['mensagem'] = 'Usuário não foi excluido';
        header('Location: index.php');
        exit;
    }

    exit;
}


?>