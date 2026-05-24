<?php
$age = 18;

if ($age >= 18) {
    echo "You are eligible to vote.";
} elseif ($age >= 16) {
    echo "You can drive but not vote yet.";
} else {
    echo "You are too young to vote or drive.";
}
?>