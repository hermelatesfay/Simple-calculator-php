<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">

        <h1>PHP CALCULATOR</h1>
        <form action="" method="POST">
            <br>
            <label for="value" class="value">Value:</label>
            <input type="number" name="num1" class="input"><br><br><br>


            <label for="" class="sign">Sign</label>
            <input type="radio" name="operator" value="+" class="operator">+
            <input type="radio" name="operator" value="-" class="operator">-
            <input type="radio" name="operator" value="*" class="operator">*
            <input type="radio" name="operator" value="/" class="operator">/<br><br><br>

            <label for="value" class="value">Value:</label>
            <input type="number" name="num2" class="input"><br><br><br>

            <input type="submit" name="calculate" value="calculate" class="calc"><br><br>

            <h3>Answer:</h3>
            <div class="answer">
                <?php
    
                    if(isset($_POST['calculate'])){
                    $firstnumber = $_POST['num1'];
                    $secondnumber = $_POST['num2'];
                    $sign = $_POST['operator'];

                    if($sign=="+"){
                    $total = $firstnumber + $secondnumber;                          
                    }else if($sign=="-"){
                    $total = $firstnumber - $secondnumber; 
                    }else if($sign=="*"){
                    $total = $firstnumber * $secondnumber; 
                    }else if($sign=="/"){
                    $total = $firstnumber / $secondnumber;                  
                    }
    
                    echo $total;  return;


                    }

                ?>
            </div>



        </form>
    </div>
</body>
</html>


