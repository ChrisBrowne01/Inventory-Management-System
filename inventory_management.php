<?php
/**
 * Project name: PHP Loops - Inventory Management System
 * Description: This mini-project demonstrates various aspects of PHP loops, including while, 
 * do-while, for, and foreach loops, as well as break and continue statements. 
 */

# --- 1. Set Up Sample Data ---
// Create an associative array to store inventory data (item name, quantity, price).
// Include at least 5 different items in your initial inventory.
$products = [
  [
    "item_name" => "Apple",
    "quantity" => 150,
    "price" => 0.50
  ],
  [
    "item_name" => "Banana",
    "quantity" => 200,
    "price" => 0.30
  ],
  [
    "item_name" => "Orange",
    "quantity" => 100,
    "price" => 0.60
  ],
  [
    "item_name" => "Mango",
    "quantity" => 75,
    "price" => 1.20
  ],
  [
    "item_name" => "Grape",
    "quantity" => 80,
    "price" => 2.00
  ]
];

# --- 2. Implement Display Function ---
/**
 * Displays the current inventory in a formatted table.
 * @param array $items The inventory array.
 */

// Create a function to display the current inventory.
function displayCurrentInventory($products, $dicountAllowed = false): void {
  $discountRate = 0.10;
  // Use a foreach loop to iterate through the inventory items.
  foreach ($products as $product) {
    $name = $product['item_name'];
    $quantity = $product['quantity'];
    $price = $product['price'];
    
    // Boolean check for discount
    if ($dicountAllowed === true) {
      $price = $product['price'] - $discountRate;
    }
    // Calculate and display the total value of each item
    $productTotal = $quantity * $price;
    

    echo "$name\t\t$quantity\t     $" . number_format($price, 2) . "\t  $" . number_format($productTotal, 2) . "\n";
    
  }
}

// Calculate and display the total value of the entire inventory.
function calculateInventoryTotal($products, $dicountAllowed = false) {
  $inventoryTotal = 0;
  $discountRate = 0.10;
  foreach ($products as $details) {
    // Handle invalid quantities to ensure they are not negative
    $quantity = max(0, $details['quantity']);
    $inventoryTotal += $details['price'] * $quantity;
  }
  if ($dicountAllowed === true) {
    return $inventoryTotal -= $inventoryTotal * $discountRate;
  }
  return $inventoryTotal;
}

# --- 3. Implement Update Function ---
/**
 * Updates the quantity of an item in the inventory.
 * @param array &$items The inventory array (passed by reference).
 * @param string $itemName The name of the item to update.
 * @param int $newQuantity The new quantity for the item.
*/
function updateQuantity(&$products, $name, $newQuantity) {
  $itemFound = false; 
  $i  = 0;
  while ($i < count($products)) {
    if ($products[$i]['item_name'] === $name) {
      $products[$i]['quantity'] = $newQuantity;
      echo "Updated {$name} quantity. New quantity: {$newQuantity}\n";
      $itemFound = true;
      break;
    }
    $i++;
  }
  if (!$itemFound) {
    echo "Item not found: {$name}.\n";
  }
}

# --- 4. Implement Low Stock Alert ---
/**
 * Checks for and displays items with stock below a specified threshold.
 * @param array $items The inventory array.
 * @param int $threshold The stock threshold.
*/
function checkLowStock($products) {
  foreach($products as $product) {
    if ($product['quantity'] < 100) {
      echo $product['item_name'] . ": " . $product['quantity'] . "\n";
    }
  }
}

# --- 5. Add Discount Feature ---
/**
 * Applies a percentage discount to all items.
 * @param array &$items The inventory array (passed by reference).
 * @param float $discountRate The discount rate (e.g., 0.10 for 10%).
*/
function applyDiscount(&$products, $discountRate) {
  foreach ($products as $product) {
    $discountRate = 0.10;
    $discountedItem = $product['price'] - $discountRate;
    echo $product['item_name'] . ":\t$" . number_format($product['price'], 2) . " -> $" . number_format($discountedItem, 2) . "\n";
  }
}

echo "Welcome to the Inventory Management System\n\n";

echo "Current Inventory:\n";
echo "------------------------------------------------------\n";
echo "Item         Quantity        Price        Total Value\n";
echo "------------------------------------------------------\n";
displayCurrentInventory($products);
echo "------------------------------------------------------\n";
$total = calculateInventoryTotal($products);
echo "Total Inventory Value: $" . number_format($total, 2);

echo "\n\nUpdating inventory...\n";
updateQuantity($products, "Apple", 200);
updateQuantity($products, "Banana", 170);
updateQuantity($products, "Pie", 200);

echo "Checking low stock items...\n";
echo "Items with stock below 100:\n";
checkLowStock($products);

echo "\n\nApplying 10% discount to all items:\n";
applyDiscount($products, 0.10);

echo "\nFinal Inventory:\n";
echo "------------------------------------------------------\n";
echo "Item         Quantity        Price        Total Value\n";
echo "------------------------------------------------------\n";
displayCurrentInventory($products, true);
echo "------------------------------------------------------\n";
$total = calculateInventoryTotal($products, true);
echo "Total Inventory Value: $" . number_format($total, 2);
?>