<?php

$path = "data/users.csv";
$handle = fopen($path, "r");


$rows = [];
while(($row = fgetcsv(stream: $handle, escape: "\\")) !== false){
    $rows[] = $row;
}
fclose($handle);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>csv</title>
</head>
<body>
    <table>
    <?php
        $i = 0;

        while($i < count($rows)){
            echo "<tr>";

            foreach($rows[$i] as $cell){
                echo "<td>";
                echo htmlspecialchars($cell);
                echo "</td>";
            }

            echo "</tr>";
            $i++;
        }
    ?>
    </table>
</body>
</html>