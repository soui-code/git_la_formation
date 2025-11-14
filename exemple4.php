<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <font size="2" face="Arial">Le texte en HTML</font>
    <?php
       $heure = date("H\hi");
       print("<font size=\"2\"face=\"Arial\">et celui en PHP</font>");
    ?>
    <br>
    <font size="2" face="Arial">Il est
    <?php
      echo $heure;
    ?> 
</body>
</html>