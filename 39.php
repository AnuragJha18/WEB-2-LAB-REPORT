<?php
class AccessDemo {
    public $publicProp = "Public Value";
    protected $protectedProp = "Protected Value";
    private $privateProp = "Private Value";

    public function showAll() {
        echo $this->publicProp . ", " . $this->protectedProp . ", " . $this->privateProp;
    }
}

$obj = new AccessDemo();
echo $obj->publicProp . "<br>";
$obj->showAll();
?>
