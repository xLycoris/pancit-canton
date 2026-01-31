<?php
include 'db.php';
include 'navbar.php';

if (isset($_POST['add_product'])) {
    $stmt = $pdo->prepare("INSERT INTO Products 
        (ProductID, Name, Description, Price, StockQuantity, MinimumStock, SupplierID, CategoryID)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([
            $_POST['ProductID'],
            $_POST['Name'],
            $_POST['Description'],
            $_POST['Price'],
            $_POST['StockQuantity'],
            $_POST['MinimumStock'],
            $_POST['SupplierID'],
            $_POST['CategoryID']
        ]);
        echo "<p style='color:green'>Product added successfully.</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<div class="container">
<h2>Products</h2>

<form method="post">
    <input name="ProductID" placeholder="ID" required>
    <input name="Name" placeholder="Product Name" required>
    <input name="Description" placeholder="Description">
    <input name="Price" placeholder="Price">
    <input name="StockQuantity" placeholder="Stock">
    <input name="MinimumStock" placeholder="Min Stock">
    <input name="SupplierID" placeholder="Supplier ID">
    <input name="CategoryID" placeholder="Category ID">
    <button name="add_product">Add Product</button>
</form>

<table>
<tr>
<th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Supplier</th>
</tr>

<?php
$sql = "SELECT p.*, s.SupplierName 
        FROM Products p 
        LEFT JOIN Suppliers s ON p.SupplierID = s.SupplierID";

foreach ($pdo->query($sql) as $row) {
    echo "<tr>
        <td>{$row['ProductID']}</td>
        <td>{$row['Name']}</td>
        <td>{$row['Price']}</td>
        <td>{$row['StockQuantity']}</td>
        <td>{$row['SupplierName']}</td>
    </tr>";
}
?>
</table>
</div>
