<!DOCTYPE html>
<html lang="en">
<head>
     
     <meta name="description" content="Insert description here">
     <link rel="stylesheet" type="text/css" href="style.css">
     <title>Tuition calulater</title>
</head>

<body>
    <h1>Tuition calulater</h1>

    <?php

    $Residency = mb_substr($_POST['Residency'],0,1);
    $lower = mb_substr($_POST['lower'],0,2);
    $upper = mb_substr($_POST['upper'],0,2);
    $faid = mb_substr($_POST['faid'],0,1);


    

    if ($lower == "")
        $lower = 0;
    
    if ($upper == "")
        $upper = 0;

    if ($lower == 0 and $upper == 0)
        exit("Invalid input. You must enter at least 1 credit hour. <a
    href=\"javascript:history.go(-1)\">Go back</a>");


    if ($Residency == 1)
    {
        $Residency = "in-district";
        $tuition = ($lower * 108) + ($upper * 200) + (($lower + $upper) * 24) + 50 + 60;
    }

     if ($Residency == 2)
    {
        $Residency = "Out-of-District Student";
        $tuition = ($lower * 188) + ($upper * 265) + (($lower + $upper) * 24) + 50 + 60;
    }

     if ($Residency == 3)
    {
        $Residency = "Out of state / international student";
        $tuition = ($lower * 273) + ($upper * 350) + (($lower + $upper) * 24) + 50 + 60;
    }
    

    echo "<p>Total $Residency tuition cost for $lower 100–200 credit hours
    and $upper 300–400 credit hours is $" . number_format($tuition,2) . "</p>";



    if ($faid == 2)
    echo '<a href="https://www.hfcc.edu/tuition-and-payment">Tuition Information</a> <br>'.
        '<a href="https://www.hfcc.edu/financial-aid">financial aid</a><br>'.
        '<a href="https://www.hfcc.edu/payment">payment steps</a>';

    

    



    ?>


    
      

</body>
</html>












