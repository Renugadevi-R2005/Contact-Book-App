<?php

$conn = new mysqli("localhost", "root", "", "contact_app");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$action = $_POST['action'];

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];

if ($action == "add") {
    $sql = "INSERT INTO contacts (name, phone, email, address) VALUES ('$name', '$phone', '$email', '$address')";
    if ($conn->query($sql)) echo "Contact Added Successfully";

} elseif ($action == "view") {
    $result = $conn->query("SELECT * FROM contacts");

    echo "<h3>All Contacts</h3>";
    echo "<table><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['name']."</td>
                <td>".$row['phone']."</td>
                <td>".$row['email']."</td>
                <td>".$row['address']."</td>
              </tr>";
    }
    echo "</table>";

} elseif ($action == "update") {
    $sql = "UPDATE contacts SET phone='$phone', email='$email', address='$address' WHERE name='$name'";
    if ($conn->query($sql)) echo "Contact Updated Successfully";

} elseif ($action == "delete") {
    $sql = "DELETE FROM contacts WHERE name='$name'";
    if ($conn->query($sql)) echo "Contact Deleted Successfully";
}

$conn->close();
?>