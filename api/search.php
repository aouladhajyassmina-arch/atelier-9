<?php include_once './Tstutents.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recherche</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css" />
</head>
<body>
    <div class="container mt-3">
        <a href="search.php?action3=list" class="btn btn-info">Afficher Tous</a>
        <hr>
        
        <?php
        if(!empty($_GET['action4'])) {
            Tstutents::DeleteStudent($_GET['action4']);
            header("Location: search.php?action3=list");
        }

        if(!empty($_GET['action3'])) {
            $cur = Tstutents::GetAllStudents();
            echo "<table class='table table-bordered'><thead><tr><th>Nom</th><th>Ville</th><th>Photo</th><th>Actions</th></tr></thead><tbody>";
            while($row = $cur->fetch()) {
                echo "<tr>
                    <td>{$row['nom']} {$row['prenom']}</td>
                    <td>{$row['ville']}</td>
                    <td><img src='{$row['photo']}' width='50'></td>
                    <td>
                        <a href='search.php?action4={$row['id']}' onclick='return confirm(\"Supprimer?\")'>Supprimer</a> |
                        <a href='update.php?cid={$row['id']}&cnom={$row['nom']}&cprenom={$row['prenom']}&cville={$row['ville']}&cphoto={$row['photo']}&actiontest=ok'>Modifier</a>
                    </td>
                </tr>";
            }
            echo "</tbody></table>";
        }
        ?>
        <a href="index.php" class="btn btn-secondary">Retour</a>
    </div>
</body>
</html>