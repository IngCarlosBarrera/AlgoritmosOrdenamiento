<?php require __DIR__.'/includes/header.php'; ?>

<a href="index.php">Ir al menu principal</a>
<hr>

<?php

//declaramos un array con valores desordenados
$arr=["agua", "fuego", "tierra", "aire", "metal", "madera", "luz", "oscuridad", "energia", "plasma", "hielo", "rayo", "viento", "nieve", "lluvia"];

function insertionSort(array $arr): array {
    $n = count($arr);
    for ($i=1; $i < $n; $i++){
        $key = $arr[$i];
        $j = $i -1;

        //usamos variable key para ir comparando con los elementos anteriores
        //y asi ir insertando en la posicion correcta
        while ($j >= 0 && $arr[$j] > $key){
            $arr[$j+1] = $arr[$j];
            $j--;
        }
        $arr[$j+1] = $key;
    }
    return $arr;
}


//imprimimos resultado

echo "<h2>InsertionSort trabajando:</h2>";
echo "<p>Array Original:<br> ".json_encode($arr)."<br><br></p>";
echo "<p>Array Ordenado:<br> ".json_encode(insertionSort($arr))."<br><br></p>";

?>





<?php require __DIR__.'/includes/footer.php'; ?>
