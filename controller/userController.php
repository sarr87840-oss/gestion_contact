<?php

    if(isset($_POST['btnlogin']))
    {
    
        $email = $_POST['email'];
        $password = $_POST['password'];
    

        // Validation du mot de passe
        if(!(filter_var($email, FILTER_VALIDATE_EMAIL)) || strlen($password) <8)
        {
            $error = "Email ou mot de passe incorrecte.";
            header("location:login?error=$error");

        }
        else
        {
            //TODO : Authentifier user dans la BD 
            header("Location:listeContact");     
        }
    }
?>