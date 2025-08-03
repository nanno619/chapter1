<?php
// Blueprint
class Product
{
    // Create properties
    // Visibilty keywords:public,protected,private
    public $name = 'soap';
    public $price = 100;

    // Create method
    // Pass arguments in priceAsCurrency($currencySymbol)
    public function priceAsCurrency($currencySymbol = 'RM')
    {
        // $this = special variable called a pseudo-variable
        // The name is important... it must be spell the same
        $priceAsCurrency = $this->price / 100;

        return $currencySymbol . $priceAsCurrency;
    }
}

$product = new Product();
print $product->priceAsCurrency('$') . PHP_EOL; // It will overide the default $currencySymbol value

// When we don't pass the arguments (currencySymbol)
// print $product->priceAsCurrency() . PHP_EOL; 
// We get argument count error because we do not pass any arguments. We can set the default $currencySymbol value in the priceAsCurrency()

// We have set default argument value
print $product->priceAsCurrency() . PHP_EOL;