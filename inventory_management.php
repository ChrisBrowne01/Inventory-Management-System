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
  
  $totalInventoryValue = 0;
  $discountRate = 0.10;
  
  // Use a foreach loop to iterate through the inventory items.
  foreach ($inventory as $item) {
    
    
    // Boolean check for discount
    if ($dicountAllowed === true) {
      $price = $item['price'] - $discountRate;
    }
    // Handle invalid quantities to ensure they are not negative
    $quantity = max(0, $item['quantity']);

    // Calculate and display the total value of each item
    $itemTotalValue = $quantity * $item['price'];
    $totalInventoryValue += $itemTotalValue;

    printf(
      "%-12s %-12d %-12s %-12s\n",
      $item['item_name'],
      $item['quantity'],
      "$" . number_format($item['price'], 2),
      "$" . number_format($itemTotalValue, 2)
    );
  }

  echo "------------------------------------------------------\n";
  printf("Total Inventory Value: $%s\n", number_format($totalInventoryValue, 2));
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
  echo "Items with stock below $threshold:\n";
  foreach($inventory as $item) {
    if ($item['quantity'] < $threshold) {
      continue;
    }
    echo $item['item_name'] . ": " . $item['quantity'] . "\n";
    $lowStockItems = true;
  }
  if (!$lowStockItems) {
    echo "No items are currently low on stock.\n";
  }
}

# --- 5. Add Discount Feature ---
/**
 * Applies a percentage discount to all items.
 * @param array &$inventory The inventory array (passed by reference).
 * @param float $discountRate The discount rate (e.g., 0.10 for 10%).
*/
function applyDiscount(&$inventory, $discountRate) {
  echo "\nApplying " . ($discountRate * 100) . "% discount to all items:\n";
  
  // Use a for loop to iterate through the array by index-based looping 
  // which is a simple and effective way to modify the array directly.
  for($i = 0; $i < count($inventory); $i++) {
    $origionalPrice = $inventory[$i]['price'];
    $newPrice = $origionalPrice * (1 - $discountRate);
    $inventory[$i]['price'] = round($newPrice, 2);

    printf(
      "%s: $%s -> $%s\n",
      $inventory[$i]['item_name'],
      number_format($origionalPrice, 2),
      number_format($inventory[$i]['price'], 2)
    );
    // echo  . ":\t$" . number_format($item['price'], 2) . " -> $" . number_format($discountedItem, 2) . "\n";
  }
}

// Title
echo "Welcome to the Inventory Management System\n\n";

// Display Initial Inventory
echo "Current Inventory:\n";
displayInventory($inventory);
// Perform sample updates
echo "\nUpdating inventory...\n";
updateQuantity($inventory, "Apple", 200);
updateQuantity($inventory, "Banana", 170);
updateQuantity($inventory, "Pie", 200);

// Check for low stock items
echo "\nChecking low stock items...\n";
checkLowStock($inventory, 100);

// Apply discount
applyDiscount($inventory, 0.10);

// Display final updated inventory
echo "\nFinal Inventory:\n";
displayInventory($inventory, true);
?>