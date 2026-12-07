<?php
class Utility {
    public static $collegeName = "NCC / Tribhuvan University";

    public static function greet($name) {
        return "Welcome, $name to " . self::$collegeName;
    }
}

echo Utility::$collegeName . "<br>";
echo Utility::greet("BIM Students");
?>
