<?php
class BankAccount {
    public $holder;

    public function __construct($holder) {
        $this->holder = $holder;
        echo "Account opened for $this->holder.<br>";
    }

    public function __destruct() {
        echo "Account session closed for $this->holder.";
    }
}

$acc = new BankAccount("Sita");
?>
