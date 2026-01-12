<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    echo "<h1> hello world !</h1>";
    echo '<h1> hello world ! </h1>';
    $a = 10;
    $b = 20;
    echo "a = $a et b = $b <br>" ;
    echo 'a = $a et b = $b <br>';
    echo 'a =' . $a . ' b =' . $b . '<br>';
     
      
     if($a > $b){
        echo "a est superieur a b";
     }else if ($a < $b){
        echo " a est inferieur a b ";
     }else {
        echo " a est agal a b" ;
     }

     echo "<br>";
     for ($i = 1 ;$i<=10; $i++){
        echo "$a  x $i = " . $a * $i.'<br>';

     }
    

    function tabledeMultiplication ($n){
        if (!is_int($n) || $n < 0){
            echo (" Le parametre doit etre un entier posiif <br>");
            return;
    
        } 
        echo ("La table de multiplication de $n est : <br>");
        for ($i = 1 ; $i<=10 ; $i++){
            echo "$n x $i = " . $n * $i.'<br>';
        }

        
    }

    tabledeMultiplication(6);
    tabledeMultiplication(-9);
    tabledeMultiplication(3.2);



    <form action="" method="post">
       <div>
       <label for="">Entrez le nombre</label>
       <input type="text" name="nb">
       <button type="submit" name"">Afficher table</button>
       
       </div>
    
    </form>


    
    
    ?>

</body>
</html>