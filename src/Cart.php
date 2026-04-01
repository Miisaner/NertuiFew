<?php
declare(strict_types=1);

namespace App;
class Card
{
    private array $products = [];

    public function addProduct(string $name,float $price): void
    {
        if (array_key_exists($name, $this->products)) {
            $this->products[$name]['quantity']++;
        } else {
            $this->products[$name] = [
                'name'  => $name,
                'price'  => $price,
                'quantity'  => 1,
            ];
        }
    }
    public function removeProduct(string $name): void
    {
        if (array_key_exists($name, $this->products)) {
            unset($this->products[$name]);
        }
    }
    public function applyDiscount(float $percent): void
    {
        foreach ($this->products as $name => $product) {
            $this->products[$name]['price'] =
                $product['price'] * (1 - $percent / 100);
        }
    }
    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->products as $product) {
            $total += $product['price'] * $product['quantity'];
        }
        return round($total,2);
    }
}

$card = new Card();
$card->addProduct("Яблоко", 50.0);
$card->addProduct("Хлеб",30.0);
$card->addProduct("Яблоко", 50.0);
$card->applyDiscount(10);
echo "Итого: " . $card->getTotal() . "руб.\n";
$card->removeProduct("Хлеб");
echo "После удаления хлеба: " . $card->getTotal(). "руб.\n";