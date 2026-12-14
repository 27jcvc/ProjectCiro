<?php

require_once __DIR__ . '/../../../model/CartModel.php';
[$cartItems, $subtotal, $shipping, $total] = clientCartSummary($_SESSION['cart'] ?? []);
