<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title> Add a person </title>
</head>
<body>
    <!-- form -->
    <form action="addPerson.php" method="POST">
        <!-- information to insert  -->
        <p>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" >
        </p>
        <p>
            <label for="form_prenom">Prenom:</label>
            <input type="text" name="valPrenom" id="form_prenom" >
        </p>
        <p>
            <label for="form_points">Points:</label>
            <input type="number"  name="valPoints" id="form_points" >
        </p>
        <button type="submit">Inserer</button>
    </form>
</body>
</html>
