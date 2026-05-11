<?php
class Dataaccess {
 public static function connextion()
{
    try {
       $bdd = new PDO('mysql:host=localhost;dbname=tptdmc;charset=utf8', 'root', 'AYA2007');;
       $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $bdd;
    } catch (Exception $e) {
  
        die('Erreur : ' . $e->getMessage());
    }
}

    public static function majour($req) {
        try {
            $bdd = self::connextion();
            $maj = $bdd->exec($req);
            return $maj;
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }

    public static function selection($req) {
        try {
            $bdd = self::connextion();
            return $bdd->query($req);
        } catch (Exception $e) {
            die('Erreur : ' . $e->getMessage());
        }
    }
}
?>