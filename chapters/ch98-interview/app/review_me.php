<?php
$id = $_GET['id'];
$db = new PDO('mysql:host=localhost;dbname=shop', 'root', 'root');
$r = $db->query("SELECT * FROM orders WHERE id = $id")->fetch();
if ($_GET['delete'] == 1) {
    $db->query("DELETE FROM orders WHERE id = $id");
    mail($r['email'], 'Deleted', 'Your order was deleted');
}
echo '<h1>Order for ' . $r['name'] . '</h1>';
echo 'Total: ' . $r['total'] * 1.18;
