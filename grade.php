<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="Insert description here">
     <link rel="stylesheet" type="text/css" href="style.css">
     <title>Insert Title here</title>
</head>

<body>

     <h1>Grade calculater</h1>
    
    <form action="grade2.php" method = "post" >


    <table>

        <tr>
            <td>Homework #1</td>
            <td><input type="number" name="hw1" min = "0" max = "77" ></td>
        </tr>

        <tr>
            <td>Homework #2</td>
            <td><input type="number" name="hw2" min = "0" max = "77" ></td>
        </tr>


        <tr>
            <td>Homework #3</td>
            <td><input type="number" name="hw3" min = "0" max = "77" ></td>
        </tr>

        <tr>
            <td>Course and Syllabus Quiz</td>
            <td><input type="number" name="q1" min = "0" max = "77" ></td>
        </tr>

        <tr>
            <td>Client/server Quiz</td>
            <td><input type="number" name="q2" min = "0" max = "77" ></td>
        </tr>

        <tr>
            <td>HTML Quiz</td>
            <td><input type="number" name="q3" min = "0" max = "77" ></td>
        </tr>


        <tr>
            <td>CSS Quiz</td>
            <td><input type="number" name="q4" min = "0" max = "" ></td>
        </tr>

        <tr>
            <td>Internite/Web Quiz</td>
            <td><input type="number" name="q5" min = "0" max = "77" ></td>
        </tr>

        <tr>
            <td>Exam #1</td>
            <td><input type="number" name="exam1" min = "0" max = "115" ></td>
        </tr>

        <tr>
            <td><colspan = "2"><input type="submit" value = "submit" class = "centercell"></td>
        </tr>
    </table>


    </form>

</body>
</html>


