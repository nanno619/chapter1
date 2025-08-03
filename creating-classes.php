<?php
// Blueprint
class Product
{
    // Create properties
    // Visibilty keywords:public,protected,private
    public $name = 'soap';
    public $price; # cents

    // Create method
    public function priceAsCurrency()
    {
        // $this = special variable called a pseudo-variable
        // The name is important... it must be spell the same
        $priceAsCurrency = $this->price / 100;

        return $priceAsCurrency;
    }
}

$soapObject1 = new Product();
$soapObject1->price = 550;

$soapObject2 = new Product();
$soapObject2->price = 650;

// When $soapObject1 called priceAsCurrency(), $this refer to $soapObject1 because that is the actual instance
// When $soapObject2 called priceAsCurrency(), $this refer to $soapObject2 because that is the actual instance
$priceAsCurrency = $soapObject2->priceAsCurrency(); // Call the method
var_dump($priceAsCurrency) . PHP_EOL; // PHP_EOL is equal to \n




#######################################################################
// Create an instance of Product class. We have created an object.
// $product = new Product();
// $anotherProduct = new Product();
// var_dump($product);
// var_dump($anotherProduct);

// $soapObject = new Product();
// Access the name
// print $soapObject->name . "\n"; // -> = object operator
// Change the `name`
// $soapObject->name = 'toothpaste';
// Access the name
// print $soapObject->name . "\n";
// print "\n";

# Challenge
# 1. Create a price property and give it a default integer value
# 2. Access the price on a product and print it
// $product = new Product();
// print $product->price . "\n";
# 3. Change the price
// $product->price = 25;
# 4. Access the (new) price on a product object and print it
// print $product->price . "\n";