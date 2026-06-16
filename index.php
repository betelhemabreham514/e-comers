<?php 
include 'db.php'; 

if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $sql = "INSERT INTO products (name, price, stock) VALUES ('$name', '$price', '$stock')";
    $conn->query($sql);
    header("Location: index.php");
}

if (isset($_POST['place_order'])) {
    $product_id = $_POST['product_id'];
    $customer_name = $_POST['customer_name'];
    $quantity = $_POST['quantity'];
    
    $sql_order = "INSERT INTO orders (product_id, customer_name, quantity) VALUES ('$product_id', '$customer_name', '$quantity')";
    if ($conn->query($sql_order)) {
        $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
    }
    header("Location: index.php");
}

if (isset($_GET['update_status']) && isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $new_status = $_GET['update_status'];
    
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Commerce Product & Order Tracker</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f4; }
        .container { display: flex; gap: 20px; }
        .box { background: white; padding: 20px; border-radius: 8px; flex: 1; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h2 { color: #333; border-bottom: 2px solid #ddd; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007BFF; color: white; }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #218838; }
        .status-badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; font-size: 12px; }
        .Pending { background-color: #ffc107; color: black; }
        .Shipped { background-color: #17a2b8; color: white; }
        .Delivered { background-color: #28a745; color: white; }
    </style>
</head>
<body>

    <h1>🛒 E-Commerce Product & Order Tracker</h1>
    <hr>

    <div class="container">
    
        <div class="box">
            <h2>📦 Product Management</h2>
            <form method="POST">
                <h3>Add New Product</h3>
                <input type="text" name="name" placeholder="Product Name" required>
                <input type="number" step="0.01" name="price" placeholder="Price (ETB)" required>
                <input type="number" name="stock" placeholder="Available Stock" required>
                <button type="submit" name="add_product">Save Product</button>
            </form>

            <h3>In-Stock Products</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                </tr>
                <?php
                $products = $conn->query("SELECT * FROM products");
                while($p = $products->fetch_assoc()) {
                    echo "<tr>
                            <td>{$p['id']}</td>
                            <td>{$p['name']}</td>
                            <td>{$p['price']} ETB</td>
                            <td>{$p['stock']}</td>
                          </tr>";
                }
                ?>
            </table>
        </div>

        <div class="box">
            <h2>📋 Order Tracker</h2>
            <form method="POST">
                <h3>Place New Order</h3>
                <input type="text" name="customer_name" placeholder="Customer Name" required>
                <select name="product_id" required>
                    <option value="">-- Select Product --</option>
                    <?php
                    $products = $conn->query("SELECT * FROM products WHERE stock > 0");
                    while($p = $products->fetch_assoc()) {
                        echo "<option value='{$p['id']}'>{$p['name']} ({$p['stock']} left)</option>";
                    }
                    ?>
                </select>
                <input type="number" name="quantity" min="1" placeholder="Quantity" required>
                <button type="submit" name="place_order" style="background-color: #007BFF;">Submit Order</button>
            </form>

            <h3>Customer Orders</h3>
            <table>
                <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <?php
                $orders = $conn->query("SELECT orders.*, products.name AS prod_name FROM orders JOIN products ON orders.product_id = products.id ORDER BY orders.id DESC");
                while($o = $orders->fetch_assoc()) {
                    echo "<tr>
                            <td>{$o['customer_name']}</td>
                            <td>{$o['prod_name']}</td>
                            <td>{$o['quantity']}</td>
                            <td><span class='status-badge {$o['status']}'>{$o['status']}</span></td>
                            <td>
                                <select onchange='location = this.value;'>
                                    <option value=''>Change Status</option>
                                    <option value='index.php?order_id={$o['id']}&update_status=Pending'>Pending</option>
                                    <option value='index.php?order_id={$o['id']}&update_status=Shipped'>Shipped</option>
                                    <option value='index.php?order_id={$o['id']}&update_status=Delivered'>Delivered</option>
                                </select>
                            </td>
                          </tr>";
                }
                ?>
            </table>
        </div>
    </div>

</body>
</html>