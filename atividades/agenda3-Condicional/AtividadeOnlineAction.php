
<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <title>GET e POST</title>

</head>

<body>

<div class="w3-container w3-teal">
 <h1> 
 
    <?php 
     echo"PROMOÇÃO DE MÊS DE ANIVERSÁRIO! <br>";
     echo"".$_POST['txtNome']." ! <br>";
 ?>


<?php
 $valorcompra = $_POST['txtValorCompra'];
 echo "Valor da Compra Sem Desconto: R$ ".$valorcompra."<br>";
 $pagamento = $_POST['cmbPag'];
 echo "Forma de Pagamento escolhida: ".$pagamento."<br>";

if ($pagamento == "deposito")
 {
echo "Desconto de 10% <br>";
$desconto = $valorcompra*0.1;
echo "Você economizou: R$".$desconto." <br>";
echo "Valor a pagar: R$".($valorcompra-$desconto)." <br>";
 }
else if($pagamento == "boleto") {
    echo "Desconto de 8% <br>";
    $desconto = $valorcompra*0.08;
    echo "Você economizou: R$ ".$desconto."<br>";
    
    echo "Valor a pagar: R$".($valorcompra-$desconto)." <br>";
 }
 else{
    echo "Sem Desconto <br>";
    echo "Valor a pagar: R$".$valorcompra." <br>";

 }
 ?> 
 </h1>
</div>




</body>

</html>
