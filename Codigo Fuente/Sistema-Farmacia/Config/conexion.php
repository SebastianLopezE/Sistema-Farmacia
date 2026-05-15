<?php
$database="farmacia";
$user='root';
$password='';


try {
$cnx=new PDO('mysql:host=localhost;dbname='.$database,$user,$password);
} catch (PDOException $e) {
echo "Error".$e->getMessage();
}
?>