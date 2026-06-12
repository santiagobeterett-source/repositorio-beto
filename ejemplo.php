<?php 
//segun notas decir si aprobo, regularizo o esta promovido
//

$nota = rand(1,10);
echo "tu nota es: $nota" ;

if ($nota < 6 ) {
    echo "estas libre." ;
}
elseif ($nota >= 6 and $nota <8){
    echo "estas regular";
}
else {
    echo "Felicidades promoviste";
}
$resultado = ($nota <6) ? "estas libre $nota <br> ":
(($nota >= 6 and $nota <8) ? "estas regular $nota <br> ":"estas promovido $nota <br>" );
echo $resultado;
?>