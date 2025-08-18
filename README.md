# Activity 8: PHP Loops - Inventory Management System

**Project Description:**

This mini-project is designed to help students apply their knowledge of PHP loops in a practical scenario. The objective is to create a simple inventory management system that demonstrates various aspects of PHP loops, including while, do-while, for, and foreach loops, as well as break and continue statements.

**Instructions:**

1. Create a New File:

    * Create a new file named **inventory_management.php**.
    * This file will contain the main script for your inventory management system.

2. Set Up Sample Data:

    * Create an associative array to store inventory data (item name, quantity, price).
    * Include at least 5 different items in your initial inventory.

3. Implement Display Function:

    * Create a function to display the current inventory.
    * Use a foreach loop to iterate through the inventory items.
    * Calculate and display the total value of each item and the entire inventory.

4. Implement Create Update Function:

    * Implement a function to update the quantity of an item in the inventory.
    * Use appropriate loops or conditional statements to find and update the item.
    * Handle cases where the item is not found in the inventory.

5. Implement Low Stock Alert:

    * Create a function that finds items with stock below a specified threshold.
    * Use a loop to iterate through the inventory and check quantities.
    * Display all items that are below the threshold.

6. Add Discount Feature:

    * Implement a function to apply a percentage discount to all items.
    * Use a loop to iterate through the inventory and update prices.
    * Display the original and new prices for each item.

7. Main Program Flow:

    * Display the initial inventory.
    * Perform some sample updates to the inventory.
    * Check for low stock items.
    * Apply a discount to all items.
    * Display the final updated inventory.

8. Implement Error Handling:

    * Add basic error handling to deal with invalid inputs or operations.

9. Use Different Types of Loops:

    * Try to incorporate different types of loops (while, do-while, for, foreach) where appropriate in your program.

10. Add Comments:

    * Use single-line and multi-line comments to explain the purpose of different sections of your code.

11. Test Your Script:

    * Run your PHP script and verify that all sections work as expected.
    * Test with different scenarios (e.g., updating non-existent items, applying different discounts).

12. Extend the Project (Optional):

    * Add a feature to save the inventory to a file and load it back.
    * Implement a simple command-line interface for user interaction.
    * Add a feature to generate a report of the best-selling items.

```cmd
Welcome to the Inventory Management System

Current Inventory:
------------------

Item         Quantity        Price        Total Value
-----------------------------------------------------

Apple        150             $0.50         $75.00
Banana       200             $0.30         $60.00
Orange       100             $0.60         $60.00
Mango        75              $1.20         $90.00
Grape        80              $2.00         $160.00
--------------------------------------------------

Total Inventory Value: $445.00

Updating inventory...
Updated Apple quantity. New quantity: 200
Updated Banana quantity. New quantity: 170
Item not found in inventory.

Checking low stock items...
Items with stock below 100:
Mango: 75
Grape: 80

Applying 10% discount to all items:
Apple: $0.50 -> $0.45
Banana: $0.30 -> $0.27
Orange: $0.60 -> $0.54
Mango: $1.20 -> $1.08
Grape: $2.00 -> $1.80

Final Inventory:
----------------

Item         Quantity        Price        Total Value
-----------------------------------------------------

Apple        200              $0.45        $90.00
Banana       170              $0.27        $45.90
Orange       100              $0.54        $54.00
Mango        75               $1.08        $81.00
Grape        80               $1.80        $144.00
--------------------------------------------------

Total Inventory Value: $414.90```

[GitHub Example](https://github.com/ITonlinelearning-code/CodingProgramme-PHP/blob/main/PHP_08_01Inventory_Managment_System/index.php)

By completing this mini-project, students will demonstrate their understanding of PHP loops, including while, do-while, for, and foreach loops, as well as break and continue statements. They will create a practical application that showcases these concepts and prepares them for more advanced PHP programming tasks. Additionally, they will gain experience in creating and organizing functions, handling data structures, and implementing basic business logic.``
