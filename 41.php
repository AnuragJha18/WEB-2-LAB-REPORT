<?php
interface Payable {
    public function pay();
}

abstract class Item {
    abstract public function price();
}

class BookItem extends Item implements Payable {
    public function price() { return 500; }
    public function pay() { echo "Paid NPR " . $this->price() . " for Book."; }
}

$book = new BookItem();
$book->pay();
?>
