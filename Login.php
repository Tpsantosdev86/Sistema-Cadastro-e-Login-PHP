<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, rgb(20, 147, 220), rgb(17, 54, 71));
            
        }
        div {
            background-color: rgba(52, 50, 57, 0.7);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 80px;
            border-radius: 15px;
            box-shadow: 10px 10px 10px rgba(11, 11, 11, 0.5);
            color: white;
        }
        input {
            padding: 12px;
            margin: 5px 0;
            border: none;
            outline: none;
            border-radius: 3px;
            font-size: 15px;
        }
        .inputSubmit {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 10px;
        }
        .inputSubmit:hover {
            background-color: #218838;
            cursor: pointer;
        }   


    </style>
</head>
<body>
    <a href="home.php" >Voltar</a>
    <div>
        <h1>Login</h1>
        <form action="testLogin.php" method="POST">     
    <input type= "text" name="email" placeholder="email">
    <br><br>
    <input type= "password" name="senha" placeholder="Senha">
    <br><br>
    <input class="inputSubmit" type="submit" name="submit" value="Enviar">
    </form>
    </div>
</body>
</html>