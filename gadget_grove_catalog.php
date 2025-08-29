<?php
// gadget_grove_catalog.php
// Activity 1: GadgetGrove Catalog with Arrays

echo "=== GadgetGrove Catalog ===\n\n";

/* ---------------------------
   Task 1: Basic Product List
---------------------------- */
// Indexed Arrays
$productNames = ["Wireless Mouse", "Mechanical Keyboard", "USB-C Hub", "Portable Speaker"];
$productPrices = [25.99, 79.99, 34.50, 49.99];

// Display product names
echo "Product Names: " . implode(", ", $productNames) . "\n";

// Access first and last product price
echo "First product price: ₱" . $productPrices[0] . "\n";
echo "Last product price: ₱" . $productPrices[count($productPrices)-1] . "\n\n";

/* -------------------------------
   Task 2: Detailed Product View
-------------------------------- */
// Associative Array for one product
$productDetail = [
    "name" => "Mechanical Keyboard",
    "price" => 79.99,
    "brand" => "KeyTech",
    "inStock" => true,
    "description" => "RGB backlit mechanical keyboard with blue switches."
];

// Add new key: warranty
$productDetail["warranty"] = "2 years";

// Display details
echo "Product: " . $productDetail["name"] . "\n";
echo "Brand: " . $productDetail["brand"] . "\n";
echo "Price: ₱" . $productDetail["price"] . "\n";
echo "In Stock: " . ($productDetail["inStock"] ? "Yes" : "No") . "\n";
echo "Warranty: " . $productDetail["warranty"] . "\n\n";

/* -------------------------------
   Task 3: Full Catalog
-------------------------------- */
// Multidimensional Array
$catalog = [
    [
        "id" => 1,
        "name" => "Wireless Mouse",
        "price" => 25.99,
        "inStock" => true
    ],
    [
        "id" => 2,
        "name" => "Mechanical Keyboard",
        "price" => 79.99,
        "inStock" => true
    ],
    [
        "id" => 3,
        "name" => "USB-C Hub",
        "price" => 34.50,
        "inStock" => false
    ],
    [
        "id" => 4,
        "name" => "Portable Speaker",
        "price" => 49.99,
        "inStock" => true
    ]
];

// Display catalog
echo "--- Full Catalog ---\n";
foreach ($catalog as $product) {
    echo "Product: {$product['name']} - Price: ₱" . number_format($product['price'], 2) . "\n";
}
?>
