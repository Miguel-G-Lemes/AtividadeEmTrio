<?php
$funcao_usuario = "Header";
$classe_css = "header";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['user'];
    $senha = $_POST['pass'];

    if ($usuario == "Davi" && $senha == "1234") {
        $funcao_usuario = "ADM";
        $classe_css = "adm";
    } elseif ($usuario == "Rubia" && $senha == "321") {
        $funcao_usuario = "MOD";
        $classe_css = "mod";
    } elseif ($usuario == "Miguel" && $senha == "2233") {
        $funcao_usuario = "Usuario";
        $classe_css = "usuario";
    } else {
        echo "<p>Usuário e/ou senha incorretos!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Credenciais</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    min-height:100vh;
}

/* Cores */
.header{ background:#dcdcdc; }
.adm{ background:#ffb3b3; }
.mod{ background:#b3ffb3; }
.usuario{ background:#b3d9ff; }

/* Título */
.titulo{
    text-align:center;
    margin:20px 0;
}

/* Login */
nav{
    position:absolute;
    top:15px;
    right:15px;
}

nav form{
    display:flex;
    gap:8px;
    align-items:center;
}

input, button{
    padding:5px;
}

/* Layout */
.container{
    display:flex;
    margin-top:30px;
    height:80vh;
}

.sidebar{
    width:25%;
    padding:20px;
    border-right:1px solid #000;
}

.content{
    width:50%;
    padding:12px;
    text-align:center;
}
</style>

</head>

<body class="<?php echo $classe_css; ?>">

<h1 class="titulo"><?php echo $funcao_usuario; ?></h1>

<nav>
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="user" required>

        <label>Senha:</label>
        <input type="password" name="pass" required>

        <button type="submit">Entrar</button>
    </form>
</nav>

<div class="container">
    <div class="sidebar">
        <h3>Menu</h3>
        <p>Opção 1</p>
        <p>Opção 2</p>
        <p>Opção 3</p>
    </div>

    <div class="content">
        <h2>Conteúdo Principal</h2>
        <p>Área central do sistema.</p>
    </div>
</div>

</body>
</html>
