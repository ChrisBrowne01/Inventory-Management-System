<?php
/**
 * Project name: PHP Loops - Inventory Management System
 * Description: This mini-project demonstrates various aspects of PHP loops, including while, 
 * do-while, for, and foreach loops, as well as break and continue statements. 
 */

# --- 1. Set Up Sample Data ---
// Create an associative array to store inventory data (item name, quantity, price).
$inventory = [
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
 * @param array $inventory The inventory array.
 * @param bool $discountAllowed The check for discount
 */
// function to display the current inventory.
function displayInventory($inventory, $dicountAllowed = false): void {
  echo "------------------------------------------------------\n";
  echo "Item         Quantity        Price        Total Value\n";
  echo "------------------------------------------------------\n";
  
  $discountRate = 0.10;
  
  // Use a foreach loop to iterate through the inventory items.
  foreach ($inventory as $item) {
    // $quantity = $item['quantity'];
    // $price = $item['price'];
    
    // Boolean check for discount
    if ($dicountAllowed === true) {
      $price = $item['price'] - $discountRate;
    }
    // Calculate and display the total value of each item
    $itemTotalValue = $item['quantity'] * $item['price'];
    
    printf(
      "%-12s %-12d %-12s %-12s\n",
      $item['item_name'],
      $item['quantity'],
      "$" . number_format($item['price'], 2),
      "$" . number_format($itemTotalValue, 2)
    );
    // echo $item['item_name'] . "\t\t" . $item['quantity'] . "\t     $" . number_format($item['price'], 2) . "\t  $" . number_format($itemTotalValue, 2) . "\n";    
  }

  echo "------------------------------------------------------\n";

}
/**
 * Calculate and display the total value of the entire inventory.
 * @param array $inventory The inventory array.
 * @param bool $discountAllowed The check for discount
 */
function calculateInventoryTotal($inventory, $dicountAllowed = false) {
  $inventoryTotal = 0;
  $discountRate = 0.10;
  foreach ($inventory as $details) {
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
 * @param array &$inventory The inventory array (passed by reference).
 * @param string $itemName The name of the item to update.
 * @param int $newQuantity The new quantity for the item.
*/
function updateQuantity(&$inventory, $itemName, $newQuantity) {
  $itemFound = false; 
  $i  = 0;
  while ($i < count($inventory)) {
    if ($inventory[$i]['item_name'] === $itemName) {
      $inventory[$i]['quantity'] = $newQuantity;
      echo "Updated {$itemName} quantity. New quantity: {$newQuantity}\n";
      $itemFound = true;
      break;
    }
    $i++;
  }
  if (!$itemFound) {
    echo "Item not found: {$itemName}.\n";
  }
}

# --- 4. Implement Low Stock Alert ---
/**
 * Checks for and displays items with stock below a specified threshold.
 * @param array $inventory The inventory array.
 * @param int $threshold The stock threshold.
*/
function checkLowStock($inventory, $threshold) {
  echo "\nChecking low stock items...\n";
  echo "Items with stock below $threshold:\n";
  foreach($inventory as $item) {
    if ($item['quantity'] < $threshold) {
      echo $item['item_name'] . ": " . $item['quantity'] . "\n";
    }
  }
}

# --- 5. Add Discount Feature ---
/**
 * Applies a percentage discount to all items.
 * @param array &$inventory The inventory array (passed by reference).
 * @param float $discountRate The discount rate (e.g., 0.10 for 10%).
*/
function applyDiscount(&$inventory, $discountRate) {
  foreach ($inventory as $item) {
    $discountRate = 0.10;
    $discountedItem = $item['price'] - $discountRate;
    echo $item['item_name'] . ":\t$" . number_format($item['price'], 2) . " -> $" . number_format($discountedItem, 2) . "\n";
  }
}

echo "Welcome to the Inventory Management System\n\n";

echo "Current Inventory:\n";
displayInventory($inventory);
echo "------------------------------------------------------\n";
$total = calculateInventoryTotal($inventory);
echo "Total Inventory Value: $" . number_format($total, 2);

echo "\n\nUpdating inventory...\n";
updateQuantity($inventory, "Apple", 200);
updateQuantity($inventory, "Banana", 170);
updateQuantity($inventory, "Pie", 200);

checkLowStock($inventory, 100);

echo "\nApplying 10% discount to all items:\n";
applyDiscount($inventory, 0.10);

echo "\nFinal Inventory:\n";
displayInventory($inventory, true);
echo "------------------------------------------------------\n";
$total = calculateInventoryTotal($inventory, true);
echo "Total Inventory Value: $" . number_format($total, 2);
?>