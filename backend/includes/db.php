<?php
// mysqli method

$db_servername= "localhost";
$db_username = "root";
$db_password = "";
$db_name = "dmdb";
?>

<!-- PDO method -->
<?php

// connection create and check
// try {
//   $conn = new PDO("mysql:host=$db_servername;dbname=$db_name", $db_username, $db_password);
//   // set the PDO error mode to exception
//   $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//   echo "Connected successfully";
// } catch(PDOException $e) {
//   echo "Connection failed: " . $e->getMessage();
// }
// ?>


<?php
$servername = "localhost";
$username   = "root";
$dbname     ="anser_vdp";
$password   = "";
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn = $pdo;

    echo "Connected successfully";
} catch (PDOException $e2) {
    echo "Connection failed: " . $e2->getMessage();
}
