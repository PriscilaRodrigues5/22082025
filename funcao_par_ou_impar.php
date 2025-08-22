<?php
function parOuImpar($num){
    if($num % 2 == 0){
        return "Par";
    } else {
        return "Ímpar";
    }
} 

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $n1 = $_POST['n1'];
    echo "O número $n1 é " . parOuImpar($n1);
}
?>
