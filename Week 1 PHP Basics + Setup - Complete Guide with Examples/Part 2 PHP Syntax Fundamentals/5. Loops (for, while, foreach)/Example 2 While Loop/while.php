<?php
// Roll dice until you get a 6
$rolls = 0;
$result = 0;

while ($result != 6) {
    $result = rand(1, 6);  // Random number between 1-6
    $rolls++;
    echo "Roll $rolls: $result<br>";
}
echo "It took $rolls rolls to get a 6!";
?>