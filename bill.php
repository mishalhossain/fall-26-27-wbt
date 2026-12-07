<?php
// ===== Task 1: customer details in variables =====
$customer = "Mishal Hossain";
$phone = "01311223344";
$table = 7;

// ===== Task 2: five food items in an associative array (item name => price) =====
$items = [
    "Chicken Biryani" => 150,
    "Khichuri"        => 90,
    "Singara"         => 10,
    "Cold Coffee"     => 60,
    "Tea"             => 15
];

// ===== Task 4: total(array $items): float =====
function total(array $items): float {
    $sum = 0;
    foreach ($items as $price) {
        $sum += $price;
    }
    return $sum;
}

// ===== Task 5: discount rate with if / elseif / else =====
function discountRate(float $total): float {
    if ($total >= 500) {
        $rate = 0.10;
    } elseif ($total >= 300) {
        $rate = 0.05;
    } else {
        $rate = 0;
    }
    return $rate;
}

// ===== Extra: the order as a class =====
class Order {
    private string $customer;
    private array $items;

    public function __construct(string $customer, array $items) {
        $this->customer = $customer;
        $this->items = $items;
    }

    public function getCustomer(): string {
        return $this->customer;
    }

    public function getTotal(): float {
        return total($this->items);
    }
}

// ===== Bill calculation =====
$totalBill = total($items);
$discount = $totalBill * discountRate($totalBill);
$amountToPay = $totalBill - $discount;

// ===== Task 3: display customer details and food items =====
echo "<h1>$customer ($phone), Table $table</h1>";

echo "<table border='1'>";
echo "<tr><th>Item</th><th>Price (Tk)</th></tr>";

foreach ($items as $name => $price) {
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$price</td>";
    echo "</tr>";
}

echo "</table>";

// ===== Display total bill, discount and amount to pay =====
echo "<p>Total Bill: $totalBill Tk</p>";
echo "<p>Discount: $discount Tk</p>";
echo "<p>Amount to Pay: $amountToPay Tk</p>";

// ===== Create an object of Order class =====
$order = new Order($customer, $items);

echo "<p>" . $order->getCustomer() .
     "'s total bill (from the class): " .
     $order->getTotal() . " Tk</p>";

?>