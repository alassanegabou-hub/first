
 <?php
if (isset($_POST['nom'])) {
    $nom = $_POST['nom'];
    echo "Bonjour, $nom !";
} else {
    echo "Aucun nom reçu.";
}
?>
 
