<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $tableNumber = isset($_POST['table_number']) ? trim($_POST['table_number']) : '';
    $items = isset($_POST['items']) ? $_POST['items'] : [];

    if (empty($customerName) || empty($tableNumber)) {
        echo "<script>alert('Please enter your name and table number!'); window.history.back();</script>";
        exit;
    }

    $hasItems = false;
    foreach ($items as $itemData) {
        if (isset($itemData['qty']) && (int) $itemData['qty'] > 0) {
            $hasItems = true;
            break;
        }
    }

    if (!$hasItems) {
        echo "<script>alert('Please select at least one item.'); window.history.back();</script>";
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Order එක හදමු
        $stmt = $pdo->prepare("INSERT INTO walkin_orders (customer_name, table_number, status, created_at) VALUES (:name, :table_no, 'PENDING', NOW())");
        $stmt->execute([
            'name' => $customerName,
            'table_no' => $tableNumber
        ]);

        $orderId = $pdo->lastInsertId();

        // 2. Items සහ Options ටික හදමු
        $stmtItem = $pdo->prepare("INSERT INTO walkin_order_items (order_id, menu_item_id, quantity, item_options) VALUES (:oid, :mid, :qty, :opts)");

        foreach ($items as $itemId => $itemData) {
            $qty = isset($itemData['qty']) ? (int) $itemData['qty'] : 0;

            if ($qty > 0) {
                // Dropdowns වලින් ආපු විස්තර ටික අරගෙන කොමා (,) වලින් වෙන් කරලා එක පේලියට හදාගන්නවා
                $optionsArr = isset($itemData['options']) ? $itemData['options'] : [];
                $optionsString = !empty($optionsArr) ? implode(', ', $optionsArr) : null;

                $stmtItem->execute([
                    'oid' => $orderId,
                    'mid' => (int) $itemId,
                    'qty' => $qty,
                    'opts' => $optionsString
                ]);
            }
        }

        $pdo->commit();

        // 3. Success Screen එක
        ?>
        <div
            style="min-height: 60vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 20px;">
            <div
                style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); max-width: 500px; width: 100%; border: 2px solid #d4af37;">
                <h1 style="color: #1a1a1a;">Order Received!</h1>
                <p>Thank you, <strong><?php echo htmlspecialchars($customerName); ?></strong>.</p>
                <h2 style="color: #d4af37;">Table No: <?php echo htmlspecialchars($tableNumber); ?></h2>
                <p>Our chefs are preparing your meal.</p>
                <a href="menu.php"
                    style="background: #1a1a1a; color: #d4af37; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 15px;">Back
                    to Menu</a>
            </div>
        </div>
        <?php

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<div style='text-align:center; padding: 50px; color:red;'><h2>Order Failed!</h2><p>" . htmlspecialchars($e->getMessage()) . "</p></div>";
    }

} else {
    header("Location: menu.php");
    exit;
}

require_once __DIR__ . '/includes/footer.php';