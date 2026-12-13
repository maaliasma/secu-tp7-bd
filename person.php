<?php
// Sitting of the data base 
$host = "localhost";
$dbname = "db_persons";
$username = "root";
$password = "";

try {
    // creat a pdo conection 
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "SELECT id, nom, prenom, points FROM person ORDER BY id ASC ";
    $stmt = $pdo->query($sql);
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
     // in case of error conection print a message 
    die("Error of conection  : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Students information </title>
</head>
<body>
    <h2>Students Information </h2>
    <!-- creat table person -->
    <table border="1">
         <tr>
                <th>id</th>
                <th>nom</th>
                <th>prenom</th>
                <th>points</th>
         </tr>
            <?php foreach ($persons as $person): ?>
                <tr>
                    <!-- display the information    -->
                  <td><?= htmlspecialchars($person['id']) ?></td>
                  <td><?= htmlspecialchars($person['nom']) ?></td>
                  <td><?= htmlspecialchars($person['prenom']) ?></td>
                  <td><?= htmlspecialchars($person['points']) ?></td>
                
                </tr>
            <?php endforeach; ?>
    </table>
</body>
</html>

