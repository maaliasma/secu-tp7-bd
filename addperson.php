<?php
// Demand of informations
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // resive the informations
    $nom = $_POST['valNom'] ?? '';
    $prenom = $_POST['valPrenom'] ?? '';
    $points = $_POST['valPoints'] ?? 0;

    // Sitting of the data base 
    $host = "localhost";
    $dbname = "db_persons";
    $username = "root";
    $password = "";

    try {
        // conect with data base 
        $pdo = new PDO("mysql:host=$host;port=3306;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        //insert the information according to the order of thi id 
         $nextIdStmt = $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM person");
        $nextId = (int)$nextIdStmt->fetch(PDO::FETCH_ASSOC)['next_id'];


        $sql = "INSERT INTO person (id , nom, prenom, points) VALUES (:id ,:nom, :prenom, :points)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id' => $nextId,
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':points' => $points
        ]);
        
        // send the information to person.php 
        header("Location: person.php");
        exit();
    } catch (PDOException $e) {
        // in case of error conection print a message 
        die("Erreur lors de l'insertion : " . $e->getMessage());
    }
}
