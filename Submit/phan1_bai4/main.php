<?php
echo "<table border='1' cellpadding='10' cellspacing='0'style='background-color: yellow;'>";
for ($row = 1; $row <= 7; $row++){
    echo "<tr>";
    for ($col = 1; $col <= 7; $col++) {
        echo "<td>" . $row * $col . "</td>";
    }
}
echo "</table>"
?>