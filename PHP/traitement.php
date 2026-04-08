


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat du traitement</title>
</head>
<body>
    <h2>Liste des livres enregistrés</h2>



    <?php 
    include 'config.php';



        


    if (isset($_POST["ajouter"])){


        $titre = $_POST["title"];
        $auteur = $_POST["auteur"];
        $date = $_POST["date"];




        $sql = $table -> prepare("INSERT INTO bibliotheque(titre,auteur,annee_publication) VALUES (?,?,?)");
        $sql->bind_param("sss",$titre,$auteur,$date);


        $result = $sql->execute();



        if ($result == TRUE) {
            echo "ajoue reussi";
            

        }else{
            echo "ajoue pas reussi";
        }



    }

    $sql = "SELECT * FROM `bibliotheque`";
    $result = $table -> query($sql);
    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {

            echo "Titre : " . htmlspecialchars($row['titre']). " | Auteur : " . htmlspecialchars($row['auteur']) . " | année de publication : " . htmlspecialchars($row['annee_publication']) . "<br>";

        }

    }else{
        echo "aucun livre trouvé.";
    }



    ?>

<a href="../HTML/index.html">Retour au formulaire</a>
</body>
</html>