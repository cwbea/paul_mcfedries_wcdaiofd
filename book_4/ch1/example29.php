<?php
    class Invoice {
        //properties
        public $customer_id;
        public $subtotal;
        public $tax_rate;

        //this function initializes the property values
        public function __construct($Customer_id, $Subtotal, $Tax_rate) {
            $this->customer_id = $Customer_id;
            $this->subtotal = $Subtotal;
            $this->tax_rate = $Tax_rate;
        }

        //this is the method
        public function calculate_total() {
            $total = $this->subtotal * (1 + $this->tax_rate);
            return round($total, 2);
        }
    }

    //create a new instance of the class
    $inv = new Invoice('BONAP', 59.85, .07);

    echo '<br>The invoice total for ' . $inv->customer_id . ' is
     $' .$inv->calculate_total();
?>