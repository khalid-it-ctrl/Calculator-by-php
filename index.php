<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <div class="divv">

    <form method="post" class="for">

<label for="name"> Frist Namber</label>
<input type="text" id="name" name="nam1">
<br>
<required>
<label for="number"> Second Number</label>
<input type="number" id="number" name="nam2">
<br>
</required>
<select name="op" id="op">
    <option value="add">+</option>
    <option value="sub">-</option>
    <option value="mul">*</option>
    <option value="div">/</option>
</select>
<br>
<input type="submit" id="ss">

    </form>
   </div>

    <?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nam1 =$_POST["nam1"];
$nam2 = $_POST["nam2"];
$op = $_POST["op"];
if($op =="add"){
    $result = $nam1+$nam2;}
    elseif($op =="sub"){
    $result = $nam1-$nam2;}
    elseif($op =="mul"){
    $result = $nam1*$nam2;}
    elseif($op =="div"){
    $result = $nam1/$nam2;}





    echo "<h2>Result : $result</h2>"; 
}










    ?>
</body>
</html>