<?php include_once './Tstutents.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter Etudiant</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css" />
    <script src="./js/jquery-3.3.1.slim.min.js"></script>
    <script src="./js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container sticky-top">
        <nav class="navbar navbar-dark bg-dark navbar-expand-sm">
            <a class="navbar-brand ml-3" href="index.php">TDM-Classroom</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
                <li class="nav-item active"><a class="nav-link" href="save.php">Nouveau</a></li>
                <li class="nav-item"><a class="nav-link" href="search.php">Rechercher</a></li>
            </ul>
        </nav>
    </div>

    <div class="container mt-5">
        <section class="bg-dark p-4 text-white w-50 mx-auto">
            <h2>Nouveau Etudiant</h2>
            <form action="save.php" method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Nom:</label><input name="nom" class="form-control" required></div>
                <div class="form-group"><label>Prénom:</label><input name="prenom" class="form-control" required></div>
                <div class="form-group"><label>Ville:</label><input name="ville" class="form-control" required></div>
                <div class="form-group"><label>Photo:</label><input name="photo" type="file" class="form-control" required></div>
                <input type="submit" name="Enregistrer" class="btn btn-primary" value="Ajouter">
            </form>

            <?php 
            if(!empty($_POST['Enregistrer'])) {
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $ville = $_POST['ville'];
                
                // معالجة الصورة
                $photo_name = $_FILES['photo']['name'];
                $photo_temp = $_FILES['photo']['tmp_name'];
                $dest = "pics/" . basename($photo_name);

                // استدعاء الدالة مرة واحدة فقط
                if(Tstutents::AddStudent($nom, $prenom, $ville, $photo_temp, $dest)) {
                    echo "<div class='alert alert-success mt-2'>Inscription réussie !</div>";
                } else {
                    echo "<div class='alert alert-danger mt-2'>Erreur : Impossible d'ajouter l'étudiant.</div>";
                }
            }
            ?>
        </section>
    </div>
</body>
</html>