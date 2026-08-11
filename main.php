exercicio 01
<?php
$linguagem = ["PHP", "Python", "java", "JavaScript", "C++"];
echo"primeira linguagem:" . $linguagem[0]. "<br>";
echo"ultima linguagem:" .$linguagem[4]. "<br>";
$linguagem[] = "c#";
echo "quantidade de linguaguem: " . count($linguagem);
------------------------------------------------------------------------------------------------------------------------------------
exercicio 2
<?php
$frutas = ["maça","kaki", "laranja","morango", "uva", "mamão"];
foreach ($frutas as $indice => $frutas) {
    echo "fruta [$indice]: $frutas<br>";
}
?>
--------------------------------------------------------------------------------------------------------------------------------
exercico 3
<?php
$numeros = [10, 20, 30, 40, 50];
$soma = 0;
foreach ($numeros as $numero) {
    $soma = $soma + $numero;
}
$media = $soma / count($numeros);
echo "$soma: $soma<br>";
echo "$media: $media";
?>
--------------------------------------------------------------------------------------------------------------------------------
exercico 4
<?php
$compras = ["arroz", "feijao", "batata", "ovos"];
$compras[2] = "leite integral";
array_pop($compras);
print_r($compras);
?>
