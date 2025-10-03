<?php require __DIR__.'/includes/header.php'; ?>

<a href="index.php">Ir al menu principal</a>
<hr>

<?php

//array a ordenar
$arr=["carlos", "ana", "maria", "juan", "zulema", "pedro", "alberto", "beatriz", "luis", "sofia", "andres", "laura", "javier", "camila", "diego", "valeria"];

function mergeSort($arr)
{
    if(count($arr)<=1){
        return $arr;
    }
//calculamos la mitad aprox del arreglo y a partir de ahi creamos dos mitades 
    $mid = floor(count($arr)/2);
    $left = array_slice($arr, 0, $mid); //mitad de izquierda hasta el valor de mid
    $right = array_slice($arr, $mid); //mitad desde mid hasta el final

  

//ordenamos ambas mitades recursivamente usando la funcion mergeSort

   $left = mergeSort($left);    //ordena mitad izquierda en orden ascendente
   $right = mergeSort($right);  //ordena mitad derecha en orden ascendente



//retornamos un arreglo resultado de unir ambas mitades que han sido divididas y previamente ordenadas
//en orden ascendente por la funcion mergeSort
    return merge($left,$right);
}

//Creamos la funcion Merge

function merge($left, $right)
{

//establecemos indicies para recorrer ambos arreglos, algo necesario para ir comparando valores de array izquierdo
//y derecho, siempre ira ganando el valor que tenga menor valor y se ira colocando a la izquierda del array resultado
    $i=$j=0;

//debemos crear un array auxiliar para ir guardando los valores ordenados 

    $result=[];


//ESTA ES LA PARTE ITERATIVA QUE PERMITE ORDENAR CADA UNA DE LAS MITADES

    while($i<count($left) && $j<count($right))
    {
    //comparamos ambos lados, siempre gana el menor y se aumenta en 1 el indice del lado que gano
    if(($left[$i] < $right[$j]))
        {
        $result[]=$left[$i];
        $i++;
        }
    else{
        $result[]=$right[$j];
        $j++;
        }

   
    }   

     //retornamos un array que consta de 3 subarrays, el array $result que contiene los valors ordenados hasta el momento
    //y los valores restantes de ambos lados que aun no han sido comparados
    return array_merge($result, array_slice($left, $i), array_slice($right, $j));
}


echo "<h2>MergeSort trabajando</h2>";
echo "<p>Array original: <br> ".json_encode($arr)."<br><br></p>";
echo "<p>Array ordenado: <br>".json_encode(mergeSort($arr))."<br><br></p>";
?>


<?php require __DIR__.'/includes/footer.php'?>