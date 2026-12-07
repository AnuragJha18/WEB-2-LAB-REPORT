<?php
namespace LibraryA {
    class Book {
        public function title() { return "PHP Basics (LibraryA)"; }
    }
}

namespace LibraryB {
    class Book {
        public function title() { return "Laravel Guide (LibraryB)"; }
    }
}

namespace {
    use LibraryA\Book as BookA;
    use LibraryB\Book as BookB;

    echo (new BookA())->title() . "<br>";
    echo (new BookB())->title();
}
?>
