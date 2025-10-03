<!DOCTYPE html>
<html>
<head>
    <title>Chess Board</title>
</head>
<body>
    <h2>Chess by GeeksforGeeks</h2>
    <table width="400px" border="1px" cellspacing="0px">
        <?php
        for($col = 0; $col < 8; $col++) {
            echo "<tr>";
            $value = $col;
            for($row = 0; $row < 8; $row++) {
                if($value % 2 == 0) {
                    echo "<td height='40px' width='40px' bgcolor='black'></td>";
                } else {
                    echo "<td height='40px' width='40px' bgcolor='white'></td>";
                }
                $value++;
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>