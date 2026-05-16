1. VARIABLES Y OPERACIONES BÁSICAS
<?php
/*
1. Calcular el perímetro de un rectángulo    
Fórmula: P = 2 * (base + altura)
*/
// Variables
$base = 50;
$altura = 20;
// Operación
$perimetro = 2 * ($base + $altura);
// Resultado
echo "El perímetro es: " . $perimetro;
?>
---
/*
   2.Calcular el promedio de 4 números
*/
<?php
// Variables
$n1 = 11;
$n2 = 68;
$n3 = 24;
$n4 = 54;

$promedio = ($n1 + $n2 + $n3 + $n4) / 4;

echo "El promedio es: " . $promedio;
?>
---
<?php
/*
    3.Convertir kilómetros a metros
*/

// Variable
$kilometros = 5;

$metros = $kilometros * 1000;

echo "La conversión es: " . $metros . " metros";
?>
---
<?php
/*
   4. Calcular el IVA de un producto
    IVA en Colombia: 19%
*/
// Precio del producto
$precio = 100000;
$iva = $precio * 0.19;
$total = $precio + $iva;

echo "IVA: " . $iva . "<br>";
echo "Total: " . $total;
?>
---
<?php
/*
    5.Elevar un número a la cuarta potencia
*/

// Número base
$numero = 2;
$resultado = $numero ** 4;
echo "Resultado: " . $resultado;
?>
---
2. CONDICIONALES (if, else, elseif)
<?php
/*
    6.Verificar si un número es múltiplo de 2
*/
// Variable
$numero = 8;

if($numero % 2 == 0){
    echo "Es múltiplo de 2";
}else{
    echo "No es múltiplo de 2";
}
?>
---
<?php
/*
   7. Determinar si un número es mayor a 100
*/

// Variable
$numero = 120;

if($numero > 100){
    echo "El número es mayor a 100";
}else{
    echo "El número no es mayor a 100";
}
?>
---
<?php
/*
   8. Validar si una persona puede votar
*/
// Edad de la persona
$edad = 20;

if($edad >= 18){
    echo "Puede votar";
}else{
    echo "No puede votar";
}
?>
---
<?php
/*
   9. Comparar tres números y mostrar el menor
*/

// Variables
$a = 8;
$b = 3;
$c = 5;

if($a < $b && $a < $c){
    echo "El menor es: " . $a;
}elseif($b < $a && $b < $c){
    echo "El menor es: " . $b;
}else{
    echo "El menor es: " . $c;
}
?>
---
<?php
/*
    10.Verificar si un número es divisible entre 4
*/

// Variable
$numero = 16;

if($numero % 4 == 0){
    echo "Es divisible entre 4";
}else{
    echo "No es divisible entre 4";
}
?>
---
4. BUCLES FOR
<?php
/*
   16.  Mostrar números del 5 al 50 de 5 en 5
*/

// Bucle FOR
for($i = 5; $i <= 50; $i += 5){
    echo $i . "<br>";
}
?>

<?php
/*
    17. Generar tabla de multiplicar del 5
*/

// Bucle FOR

for($i = 1; $i <= 10; $i++){

    /*
        $i = 1       -> La variable inicia en 1
        $i <= 10     -> El ciclo se repite hasta llegar a 10
        $i++         -> Aumenta 1 en cada vuelta
    */

    // Multiplica 5 por el valor actual de $i
    echo "5 x " . $i . " = " . (5 * $i) . "<br>";
}

?>
---
<?php
/*
    18.Sumar los números pares del 1 al 50
*/

// Variable acumuladora
// Aquí se guardará la suma total
$suma = 0;

/*
    $i = 1      -> El ciclo inicia en 1
    $i <= 50    -> Se repite hasta el número 50
    $i++        -> Aumenta 1 en cada vuelta
*/

for($i = 1; $i <= 50; $i++){

    /*
        $i % 2 == 0

        %  -> Obtiene el residuo de la división
        Si el residuo es 0, el número es par
    */

    if($i % 2 == 0){

        /*
            += significa:
            sumar y guardar el resultado

            Ejemplo:
            $suma += $i
            es igual a:
            $suma = $suma + $i
        */

        $suma += $i;
    }
}

// Muestra la suma total de los números pares
echo "La suma es: " . $suma;

?>
---
<?php

/*
    19.Mostrar los cuadrados de los números del 1 al 10
*/

/*
    $i = 1      -> El ciclo inicia en 1
    $i <= 10    -> Se repite hasta el número 10
    $i++        -> Aumenta 1 en cada vuelta
*/

for($i = 1; $i <= 10; $i++){

    /*
        ($i * $i)

        Multiplica el número por sí mismo
        para obtener su cuadrado.

        Ejemplo:
        3 * 3 = 9
    */

    // Muestra el número y su cuadrado
    echo $i . " al cuadrado es " . ($i * $i) . "<br>";
}
?>
---
<?php
/*
    20.Contar cuántos números son múltiplos de 3 entre 1 y 100
*/

// Variable contador
// Guarda la cantidad de múltiplos encontrados
$contador = 0;

/*
    $i = 1      -> El ciclo inicia en 1
    $i <= 100   -> Se repite hasta el número 100
    $i++        -> Aumenta 1 en cada vuelta
*/

for($i = 1; $i <= 100; $i++){

    /*
        $i % 3 == 0

        %  -> Obtiene el residuo de la división

        Si el residuo es 0,
        significa que el número es múltiplo de 3.
    */

    if($i % 3 == 0){

        /*
            ++ significa sumar 1

            $contador++
            es igual a:
            $contador = $contador + 1
        */

        $contador++;
    }
}

// Muestra la cantidad total de múltiplos de 3
echo "Cantidad de múltiplos de 3: " . $contador;

?>
---

5. BUCLES WHILE
<?php
/*
    21.Mostrar números del 10 al 1
*/

// Variable inicial
// El contador inicia en 10
$i = 10;

/*
    $i >= 1

    El ciclo se repetirá mientras
    $i sea mayor o igual a 1.
*/

while($i >= 1){

    // Muestra el valor actual de $i
    echo $i . "<br>";

    /*
        -- significa restar 1

        $i--
        es igual a:
        $i = $i - 1
    */

    $i--;
}

?>
---
<?php
/*
    22.Sumar números hasta llegar a 50
*/

// Variable acumuladora
// Guarda la suma total
$suma = 0;

// Variable inicial
// El contador inicia en 1
$i = 1;

/*
    $suma < 50

    El ciclo se repetirá mientras
    la suma sea menor que 50.
*/

while($suma < 50){

    /*
        += significa:
        sumar y guardar el resultado

        $suma += $i
        es igual a:
        $suma = $suma + $i
    */

    $suma += $i;

    /*
        ++ significa sumar 1

        $i++
        es igual a:
        $i = $i + 1
    */

    $i++;
}

// Muestra la suma final obtenida
echo "La suma final es: " . $suma;

?>
---
<?php
/*
    23.Pedir números hasta ingresar uno negativo
*/

// Número inicial
// La variable inicia en 5
$numero = 5;

/*
    $numero >= 0

    El ciclo se repetirá mientras
    el número sea mayor o igual a 0.
*/

while($numero >= 0){

    // Muestra el número actual
    echo "Número ingresado: " . $numero . "<br>";

    /*
        -- significa restar 1

        $numero--
        es igual a:
        $numero = $numero - 1
    */

    $numero--;
}

// Mensaje cuando termina el ciclo
echo "Se ingresó un número negativo";
?>
---
<?php
/*
    24.Contar números ingresados por el usuario
*/

// Variable contador
// Guarda la cantidad de números contados
$contador = 0;

// Variable inicial
// El contador de números inicia en 1
$numero = 1;

/*
    $numero <= 5

    El ciclo se repetirá mientras
    $numero sea menor o igual a 5.
*/

while($numero <= 5){

    /*
        ++ significa sumar 1

        $contador++
        es igual a:
        $contador = $contador + 1
    */

    $contador++;

    /*
        Aumenta el valor de $numero
        en cada vuelta del ciclo
    */

    $numero++;
}

// Muestra la cantidad total contada
echo "Cantidad de números ingresados: " . $contador;

?>
---
<?php
/*
 25.Mostrar números múltiplos de 4 hasta 100
*/

// Variable inicial
// El contador inicia en 4
$i = 4;

/*
    $i <= 100

    El ciclo se repetirá mientras
    $i sea menor o igual a 100.
*/

while($i <= 100){

    // Muestra el valor actual de $i
    echo $i . "<br>";

    /*
        += 4 significa:
        sumar 4 y guardar el resultado

        $i += 4
        es igual a:
        $i = $i + 4

        Esto permite avanzar
        de 4 en 4.
    */

    $i += 4;
}
?>
