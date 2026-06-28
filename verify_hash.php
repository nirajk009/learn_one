<?php
$hash = '$2y$12$slFu0EUM/6N6zSOZvEcUz.MpIzTgakn/ClIxGuPqMHTML5JLr6.k.';
$password = '12345678';

if (password_verify($password, $hash)) {
    echo "MATCH: '$password' produces this hash.\n";
} else {
    echo "NO MATCH: '$password' does NOT match this hash.\n";
}

// Also show what hash 12345678 would produce with the same salt
echo "\nHash details:\n";
echo "Algorithm: bcrypt (\$2y\$)\n";
echo "Cost factor: 12\n";
