<?php
include 'db.php';
include 'navbar.php';

if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO Suppliers VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['SupplierID'],
        $_POST['SupplierName'],
        $_POST['ContactPerson'],
        $_POST['Phone'],
        $_POST['Email'],
        $_POST['Address']
    ]);
}
?>

<div class="container">
<h2>Suppliers</h2>

<form method="post">
    <input name="SupplierID" placeholder="ID" required>
    <input name="SupplierName" placeholder="Supplier Name" required>
    <input name="ContactPerson" placeholder="Contact Person">
    <input name="Phone" placeholder="Phone">
    <input name="Email" placeholder="Email">
    <input name="Address" placeholder="Address">
    <button name="add">Add Supplier</button>
</form>

<table>
<tr>
<th>ID</th><th>Name</th><th>Contact</th><th>Phone</th><th>Email</th><th>Address</th>
</tr>

<?php
foreach ($pdo->query("SELECT * FROM Suppliers") as $row) {
    echo "<tr>
        <td>{$row['SupplierID']}</td>
        <td>{$row['SupplierName']}</td>
        <td>{$row['ContactPerson']}</td>
        <td>{$row['Phone']}</td>
        <td>{$row['Email']}</td>
        <td>{$row['Address']}</td>
    </tr>";
}
?>
</table>
</div>
