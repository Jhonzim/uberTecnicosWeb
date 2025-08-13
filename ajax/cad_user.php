<?php
        include("../mysql_conection.php");
        if(isset($_POST['cad_nome'])){
            $senha = password_hash($_POST['cad_senha'], PASSWORD_DEFAULT);
            $nome = $_POST['cad_nome'];
            $email = $_POST['cad_email'] ?? '';
            $endereco = $_POST['cad_endereco'] ?? '';
            $cpf = $_POST['cad_cpf'] ?? '';
            $telefone = $_POST['cad_telefone'] ?? '';

            $e = verificaEmail($con, $email, "Usuario");
            if($e){
                if(strlen($_POST["cad_senha"]) < 8){
                    echo json_encode("senha_error");
                    die();
                }
                $stmt = $con->prepare("INSERT INTO Usuario (Senha, Nome, Email, CPF, Endereco, Telefone) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $senha, $nome, $email, $cpf, $endereco, $telefone);
                $stmt->execute();
                echo json_encode("certo");
            }
            else{
                echo json_encode("email_error");
            }
        }else{
            echo json_encode("passei aqui : ".$_POST["cad_senha"]);
        }

    ?>
