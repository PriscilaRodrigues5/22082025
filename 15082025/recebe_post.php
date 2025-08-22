<?php

echo $_POST['nome'];
echo "<br>";
echo $_POST['e-mail'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Priscila❤️</title>
</head>
<body>
    <from actio = 'receber_post.php' method = 'post'>
      Nome: <input type = 'text' name = ' nome' >  
      E-mail: <input type = 'text' name = 'email' >
      <input type = 'submit' value = 'Cadatrar'>

    </from>

</body>
</html>