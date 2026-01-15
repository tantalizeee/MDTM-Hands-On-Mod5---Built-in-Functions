<!-- Escaño, Gabriel Z. -->
<!-- WD - 201 -->

<?php
//initializationism
$casestring = "HOLY ANGEL UNIVERSITY";
$namestring = "Gabogsh Escantets";
$replacestring = " Welcome to Holy Angel University ";

//case functionjs
$lowercase = strtolower($casestring);
$uppercase = strtoupper($casestring);
$capitalize = ucwords(strtolower($casestring));

//count fucntions
$charcount = strlen($namestring);
$wordcount = str_word_count($namestring);

//remove and replace
$ltrimmed = ltrim($replacestring);
$rtrimmed = rtrim($replacestring);
$trimmed = trim($replacestring);

$strreplace = str_replace("University", "College", $replacestring);
$strireplace = str_ireplace("holy", "Sacred", $replacestring);
$strrepeat = str_repeat("HAU", 3);

//other functions:
$number = 12.567;
$roundresult = round($number, 2);
$ceilresult = ceil($number);
$floorresult = floor($number);
$powresult = pow(2, 4);
$numformat = number_format(1234567.89, 2);

$fruits = ["apple", "banana", "orange"];
$person = ["name" => "gabogsh", "age" => 19];

$arraycount = count($fruits);
$keyexists = array_key_exists("name", $person) ? "Yes" : "No";
$inarray = in_array("banana", $fruits) ? "Yes" : "No";
$implodearr = implode(",", $fruits);
?>



<!--htmling it up -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>String Functions</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ3jlwv6PbLCvpyG5_BPqTHRadeb8w18U84Rw&s");
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            background-attachment: fixed;
            background-color: rgba(0, 0, 0, 0.2);
            background-blend-mode: darken; 
            padding: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            margin-bottom: 30px;
        }

        th, td{
            border: 1px solid #cccccc;
            padding: 10px;
        }
        td{
            background: #eeeeee;
            text-align: left;
        }
        h2{
            margin-top: 40px;
            color: white;
        }
    </style>
</head>
<body>
    <h2>Case Changes</h2>
    <table>
        <tr><th>Function</th><th>Result</th></tr>
        <tr><td>Lowercase</td><td><?= $lowercase ?></td></tr>
        <tr><td>Uppercase</td><td><?= $uppercase ?></td></tr>
        <tr><td>Capitalize</td><td><?= $capitalize ?></td></tr>
    </table>
    <h2>Counting Characters and Words</h2>
    <table>
        <tr><th>Function</th><th>Result</th></tr>
        <tr><td>Number of Characters</td><td><?= $charcount ?></td></tr>
        <tr><td>Number of Words</td><td><?= $wordcount ?></td></tr>
    </table>
    <h2>Remove and Replace</h2>
    <table>
        <tr><th>Function</th><th>Result</th></tr>
        <tr><td>Remove whitespaces from left</td><td><?= $ltrimmed ?></td></tr>
        <tr><td>Remove whitespaces from right</td><td><?= $rtrimmed ?></td></tr>
        <tr><td>Remove whitespaces from left and right</td><td><?= $trimmed ?></td></tr>

        <tr><td>String replace</td><td><?= $strreplace ?></td></tr>
        <tr><td>String ireplace</td><td><?= $strireplace ?></td></tr>
        <tr><td>String repeat</td><td><?= $strrepeat ?></td></tr>
    </table>
    <h2>Other Functions</h2>
    <table>
        <tr><th>Function</th><th>Result</th></tr>
        <tr><td>round()</td><td><?= $roundresult ?></td></tr>
        <tr><td>ceil()</td><td><?= $ceilresult ?></td></tr>
        <tr><td>floor()</td><td><?= $floorresult ?></td></tr>
        <tr><td>pow()</td><td><?= $powresult ?></td></tr>

        <tr><td>number_format()</td><td><?= $numformat ?></td></tr>
        <tr><td>count()</td><td><?= $arraycount ?></td></tr>
        <tr><td>array_key_exists()</td><td><?= $keyexists ?></td></tr>
        <tr><td>in_array()</td><td><?= $inarray ?></td></tr>
        <tr><td>implode()</td><td><?= $implodearr ?></td></tr>
    </table>
</body>
</html>