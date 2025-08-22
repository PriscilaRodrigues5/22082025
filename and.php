<?php
    $idade = 20;
    $temCarteira = true;

    if ($idade >= 18 && $temCarteira){
        echo "Pode ddirigir.";
    }else{ 
        echo "Não pode dirigir.";
    }
    
    $i = 0;
    for($i = 1; $i <= 3; $i++){
        $n = $i + 1;
        echo "Fruta $n: $frutas[$i]<br>";
}

?>
