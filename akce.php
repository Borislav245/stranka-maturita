<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $jmeno = $_POST["jmeno"];
    $email = $_POST["email"];
    $nazevhry = $_POST["nazev_hry"];
    $hodnoceni = $_POST["hodnoceni"];
    $recenze = $_POST["text_recenze"];

    $stmt = $conn->prepare("INSERT INTO test_tabulka (jmeno, email, nazev_hry, hodnoceni, text_recenze) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssis", $jmeno, $email, $nazevhry, $hodnoceni, $recenze);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    
    } else {
        echo "Chyba: " . $stmt->error;
    }

    $stmt->close();
    $conn->close(); 
}
?>