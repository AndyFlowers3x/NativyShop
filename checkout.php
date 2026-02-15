<?php
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $total = 0;
    $receipt = "Comprobante de Compra\n\n";

    foreach ($data as $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $receipt .= "{$item['product']} x {$item['quantity']} = $subtotal\n";
        $total += $subtotal;
    }

    $receipt .= "\nTotal: $total";
    echo $receipt;
} else {
    echo "Error: No se recibieron datos.";
}
?>
