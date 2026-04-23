<!DOCTYPE html>
<html lang="en">
<head>
     
     <meta name="description" content="Insert description here">
     <link rel="stylesheet" type="text/css" href="style.css">
     <title>HFC tuition Calculator</title>
</head>

<body>

    <h1>Tuition Calculator</h1>
    
    <form action="tuition2.php" method="post">

    <p>Residency <br>
    <select name="Residency" >
        <option value="1"> In District Student
        <option value="2"> Out-of-District Student
        <option value="3"> Out of state / international student
    </select>
    </p>

    <p>Level 100 & 200 credit Hours <br>
    <input type="number" name = "lower" min = "0" max= "25" ></p>

    <p>Level 300 & 400 credit Hours <br>
    <input type="number" name = "upper" min = "0" max= "25" ></p>

    <p>Would you like information on financial aid?
    <select name="faid" >

    <option value="1">No
    <option value="2">Yes

    </select>

    </p>

    <p><input type="submit" value = "calculate"></p>


    </form>
    

</body>
</html>