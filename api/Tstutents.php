<?php
include_once './Dataaccess.php';

class Tstutents {
    static function checkuser($login, $pass) {
        $req = "SELECT * FROM utilisateur WHERE login='$login' AND pass='$pass'";
        $cur = Dataaccess::selection($req);
        return $cur->rowCount();
    }

    static function AddStudent($nom, $prenom, $ville, $phototem, $photodes) {
        $req = "INSERT INTO student(nom, prenom, ville, photo) VALUES('$nom', '$prenom', '$ville', '$photodes')";
        $r = Dataaccess::majour($req);
        move_uploaded_file($phototem, $photodes);
        return $r;
    }

    static function GetAllStudents() {
        return Dataaccess::selection("SELECT * FROM student");
    }

    static function DeleteStudent($id) {
        // حذف الملف الفيزيائي أولاً
        $oldPic = self::GetPicById($id);
        if (file_exists($oldPic)) { unlink($oldPic); }
        
        $req = "DELETE FROM student WHERE id='$id'";
        return Dataaccess::majour($req);
    }

    static function GetPicById($id) {
        $req = "SELECT photo FROM student WHERE id='$id'";
        $cur = Dataaccess::selection($req);
        $row = $cur->fetch();
        return $row ? $row[0] : '';
    }

    static function UpdateStudent($id, $nom, $prenom, $ville, $phototmp, $photodes) {
        $oldpic = self::GetPicById($id);
        if (!empty($phototmp)) {
            if (file_exists($oldpic)) { unlink($oldpic); }
            move_uploaded_file($phototmp, $photodes);
            $imgPart = ", photo='$photodes'";
        } else {
            $imgPart = "";
        }
        $req = "UPDATE student SET nom='$nom', prenom='$prenom', ville='$ville' $imgPart WHERE id='$id'";
        return Dataaccess::majour($req);
    }
}
?>