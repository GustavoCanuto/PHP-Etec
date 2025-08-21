
<!DOCTYPE html>
<html lang="pt-br">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
 <title>Arrays</title>
</head>
<body>
<?php

$notas = array(
    array("nome"=> "Aline","nota1"=> "10","nota2"=> "9.5" ),
    array("nome"=> "Alfredo","nota1"=> "8" ,"nota2"=> "5"),
    array("nome"=> "Carla","nota1"=> "5" ,"nota2"=> "6.5"),
    array("nome"=> "César","nota1"=> "9","nota2"=> "9" ),
    array("nome"=> "Daniel","nota1"=> "10" ,"nota2"=> "7"),
    array("nome"=> "Esnar","nota1"=> "8" ,"nota2"=> "6"),
    array("nome"=> "Henzo","nota1"=> "6","nota2"=> "8" ),
    array("nome"=> "Pablo","nota1"=> "7","nota2"=> "5" ),
    array("nome"=> "Wallace","nota1"=> "8" ,"nota2"=> "7"),
    array("nome"=> "Zulmira","nota1"=> "10","nota2"=> "6" ),
    );

echo '<table class="w3-table-all w3-hoverable w3-text-black">';
echo '<caption class="w3-teal "> <h2> 8° ANO A </h2> </caption>';
 echo '<tr class="w3-teal ">';
 echo '<th class="w3-center"> Nome</th>';
 echo '<th class="w3-center"> Primeiro Semestre</th>';
 echo '<th class="w3-center"> Segundo Semestre</th>';
 echo '</tr>';

 foreach($notas as $item)
 {
 echo '<tr>';
 echo '<td class="w3-center">'.$item['nome'].'</td>';

 echo '<td class="w3-center">'.$item['nota1'].'</td>';

echo '<td class="w3-center">'.$item['nota2'].'</td>';

 echo '</tr>';

 

 }
 echo '</table>';
 ?>
</body>
</html>
  