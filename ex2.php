<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <title>PHP and JAVASCRIPT example #2: variables, Bulit in function, and Math </title>
</head>

<body>

    <?php

        $num1 = rand(1,12);
        $num2 = rand(1,12);
        $total = $num1 * $num2;
        echo "<p>Random times table example: $num1 * $num2= ______</p>";

    ?>
    
    <script>

        function showvalue () {
            const phpvalue = "<?php echo 'Answer =' . $total; ?>";
            document.getElementById('output').innerText = phpvalue;


        }

    </script>

    <div
        id = "output" style="margin-top: 20px; font-weight: bold;">
    </div>


    <button onclick="showvalue ()">Show Answer</button>

    <button onclick="location.reload ();">Try another problem</button>

</body>
</html>