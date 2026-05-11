<?php
include_once './Tstutents.php';
$error = "";
if(!empty($_POST['conn'])) {
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    if(Tstutents::checkuser($login, $pass) > 0) {
        header("Location: save.php");
        exit();
    } else {
        $error = "Login ou password incorrect !!!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TDM-Classroom - Login</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css" />
    <link rel="stylesheet" href="./css/styles.css" />
    <script src="./js/jquery-3.3.1.slim.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container sticky-top">
        <nav class="navbar navbar-dark navbar-expand-sm bg-dark pl-5">
            <a class="navbar-brand" href="index.php" style="font-family:Georgia">TDM-Classroom <span style="color:orange">.</span></a>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ml-5">
                    <li class="nav-item active"><a class="nav-link" href="index.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="save.php">Nouveau</a></li>
                    <li class="nav-item"><a class="nav-link" href="search.php">Rechercher</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <section class="container mt-5">
        <div class="jumbotron text-white" style="background-image: url('./images/school.jpg'); background-size: cover; height: 300px;">
            <h1 class="display-4">Bienvenue à TDM-Classroom</h1>
        </div>
    </section>

    <div class="container">
        <section class="bg-dark p-4 text-white mx-auto w-50">
            <h2>Authentification</h2>
            <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form action="index.php" method="POST">
                <div class="form-group">
                    <label>Login:</label>
                    <input name="login" type="text" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input name="pass" type="password" class="form-control" >
                </div>
                <input type="submit" name="conn" class="btn btn-outline-light" value="Connexion"/>
            </form>
        </section>
    </div>

    <footer class="text-center mt-5 p-3 bg-dark text-white">
        <p>Copyright © 2026 Tous droits reservés.</p>
    </footer>
</body>
</html>