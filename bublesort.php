<?php require __DIR__.'/includes/header.php'; ?>

<a href="index.php">Ir al menu principal</a>
<hr>




<?php


//array a ordenar que contiene numeros positivos, negativos y duplicados
$arr=[10,9,8,-12,6,5,-35,3,2,1,0,-10,-30,21,-21,0,5,-15,31];

$negativos=[];
$positivos=[];
$n = count($arr);




            
            //creamos dos arrays, uno de positivos y uno de negativos
            for ($i=0; $i < $n-1; $i++)
                {
               
                    if($arr[$i] < 0)
                        $negativos[]=$arr[$i];
                    else
                        $positivos[]=$arr[$i];
                }


           

        //Definiendo funcion bubleSort
        function bubbleSort(array $arr): array 
        {
            $n = count($arr);
            for ($i=0; $i < $n-1; $i++)
                {
                for ($j=0; $j < $n-$i-1; $j++)
                    {

                    //cambiamos la condicion para ordenar en orden descendente
                    if ($arr[$j] < $arr[$j+1])
                    {
                    // intercambio de valores con ayuda de variable temporal 
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j+1];
                    $arr[$j+1] = $temp;
                    }
                    
                    }    
        
               }
            
            //return $arr;
            
            return $arr;}

         

        //Ordenando array de negativos en orden descendente
        bubbleSort($negativos);

        //Ordenando array de positivos en orden ascendente
        bubbleSort($positivos);
                        
//juntar ambos arrays en la forma de [array de negativos ordenados, array de positivos ordenados]
$arrSorted = array_merge(bubbleSort($negativos), bubbleSort($positivos));

//imprimimos resultados
echo "<h2>BubleSort trabajando:</h2>";
echo "<p>Array original: <br> ".json_encode($arr)."<br><br></p>";
echo "<p>Array ordenado: <br>".json_encode($arrSorted)."<br><br></p>";

        
?>

<?php require __DIR__.'/includes/footer.php'; ?>