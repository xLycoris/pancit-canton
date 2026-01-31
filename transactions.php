<?php
include 'db.php';
include 'navbar.php';

if (isset($_POST['add_transaction'])) {
    $stmt = $pdo->prepare("INSERT INTO InventoryTransactions 
        (TransactionID, ProductID, TransactionType, Quantity, TransactionDate, UserID, Notes)
        VALUES (?, ?, ?, ?, NOW(), ?, ?)");
    try {
        $stmt->execute([
            $_POST['TransactionID'],
            $_POST['ProductID'],
            $_POST['TransactionType'],
            $_POST['Quantity'],
            $_POST['UserID'],
            $_POST['Notes']
        ]);
        echo "<p style='color:green'>Transaction added successfully.</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
    }
}

?>

<div class="container">
<h2>Inventory Transactions</h2>

<form method="post">
    <input name="TransactionID" placeholder="ID" required>
    <input name="ProductID" placeholder="Product ID">
    <input name="TransactionType" placeholder="IN / OUT">
    <input name="Quantity" placeholder="Quantity">
    <input name="UserID" placeholder="Employee ID">
    <input name="Notes" placeholder="Notes">
    <button name="add">Add Transaction</button>
</form>

<table>
<tr>
<th>ID</th><th>Product</th><th>Type</th><th>Qty</th><th>Date</th>
</tr>

<?php
$sql = "SELECT * FROM InventoryTransactions";
foreach ($pdo->query($sql) as $row) {
    echo "<tr>
        <td>{$row['TransactionID']}</td>
        <td>{$row['ProductID']}</td>
        <td>{$row['TransactionType']}</td>
        <td>{$row['Quantity']}</td>
        <td>{$row['TransactionDate']}</td>
    </tr>";
}
?>
</table>
</div>
