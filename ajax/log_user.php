<?php
         if (!isset($_SESSION)) {
            session_start();
        }
        include("../mysql_conection.php");
        if(isset($_POST['login_usersenha'])){
            $email = $_POST['login_useremail'] ?? '';
            $senha = $_POST['login_usersenha'] ?? '';

            $stmt = $con->prepare("SELECT ID, Nome, Email, Senha, Foto_pessoal FROM Usuario WHERE Email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $retorno = $stmt->get_result();
            $rows = $retorno->num_rows;
            if($rows == 1){
                $al = $retorno->fetch_assoc();
                $senhaBd = $al["Senha"];
                if(password_verify($senha, $senhaBd)){
                    
                    if (!isset($_SESSION)) {
                        session_start();
                    }
                    $_SESSION["user_id"] = $al["ID"];
                    $_SESSION["user_nome"] = $al["Nome"];
                    $_SESSION["user_email"] = $al["Email"];
                    $_SESSION["img_perfil"] = $al["Foto_pessoal"];
                    
                    echo json_encode("certo");
                }else{
                    echo json_encode("error");
                }

            }else{
                echo json_encode("error");
            }
        }else{
            echo json_encode("error");
        } 
        
    ?>
