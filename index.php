<?php

//---DEBUG : AFFICHER TOUTE LES ERREURS
error_reporting(E_ALL);
ini_set('display_errors', 1);

    $servername = 'localhost';
    $username = 'root' ;
    $password = '' ;

    //la je peux etablir la connexion
    try {
            $connexion = new PDO ("mysql:host=localhost;dbname=etudiant_wommate;charset=utf8", $username, $password);
            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO ::ERRMODE_EXCEPTION);
            // echo 'Connexion reussie' ;
    
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                // echo "<pre>DEBUG POST : " ;
                // print_r($_POST);
                // echo "<pre>";
                if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email']) && !empty($_POST['nce']) && !empty($_POST['telephone']) && !empty($_POST['adresse'])) {                        
                        
                    $sql = "INSERT INTO 
                                etudiant (nom,prenom,email,nce,telephone,adresse)
                            VALUES(:nom	, :prenom, :email, :nce, :telephone, :adresse)"; 
                    
                    $stmt = $connexion->prepare($sql);
                    if ($stmt->execute([
                        ':nom'       => $_POST['nom'],
                        ':prenom'    => $_POST['prenom'],
                        ':email'     => $_POST['email'],
                        ':nce'       => $_POST['nce'],
                        ':telephone' => $_POST['telephone'],
                        ':adresse'   => $_POST['adresse'] 
                        ])) {
                        echo "<p style='color:green'>✅ Donnée insérée avec succès !</p>";
                    } else {
                        $errorInfo = $stmt->errorInfo();
                        echo "<p style='color:red'>❌ Erreur SQL : " . $errorInfo[2] . "</p>";
                    }
                }
            }        
        
        

        } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();


    }    
    


    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulaire</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="index.php" method="POST">
    
        <label for="" class="text-centre">Veuillez entrer vos informations :</label>
           
            <label for="prenom"><i class="fa-solid fa-user"></i> Nom :</label>
            <input type="text" id="nom" name="nom" required>
            <label for="name"><i class="fa-solid fa-user"></i> Prenom :</label>
            <input type="text" id="prenom" name="prenom" required>
            <label for="email"><i class="fa-solid fa-envelope"></i> Email :</label>
            <input type="email" id="email" name="email" required>
            <label for="numero"><i class="fa-solid fa-phone"></i> Numéro Carte edudiant :</label>
            <input type="number" id="nce" name="nce" required>
            <label for="telephone"><i class="fa-solid fa-map-marker-alt"></i> Telephone :</label>
            <input type="text" id="telephone" name="telephone" required>
            <label for="adresse"><i class="fa-solid fa-clipboard"></i>Adresse :</label>
            <input type="text" id="adresse" name="adresse" required>
            
            <input type="submit" value = "envoyer" class="btn">
    
    </form>
  
</body>
</html>