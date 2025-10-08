<?php
// create function with an exception
function checkNum($number) {
    if ($number > 1) {
        throw new Exception("Value must be 1 or below");
    }
    return true;
}

// trigger exception
try {
    checkNum(2);
    echo "Number is valid.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
