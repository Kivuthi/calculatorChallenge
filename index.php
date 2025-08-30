<?php
function calculator($a, $b, $operator) {
   switch ($operator) {
    case "+":
        return $a + $b;
        break;
    case "-":
        return $a - $b;
        break;
    case "*":
        return $a * $b;
        break;
    case "/":
        return $a / $b;
        break;
    default:
        $result = "unkown operator";
   } 
   return $result;
}
echo "<p> Addition: " . calculator(10, 5, "+") . "</p>";

// using if...elseif
function calculator2($a, $b, $operator) {
    if ($operator == "+") {
        return $a + $b;
    } elseif ($operator == "-") {
        return $a - $b;
    } elseif ($operator == "*") {
        return $a * $b;
    } elseif ($operator == "/") {
        return $a / $b;
    } else {
        $result2 = "Unknown operator";
    }
    return $result2;
}
echo "<p> Addition: " . calculator2(10,5, "/") . "</p>";
?>