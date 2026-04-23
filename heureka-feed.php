<?php
// Set content type to XML
header('Content-Type: application/xml; charset=utf-8');

// Include database connection
require_once 'db.php';

// Start XML output
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<SHOP>
<?php
// Get all active products
$query = "SELECT * FROM Products WHERE Active = 1";
$stmt = $pdo->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($products as $product) {
    // Get additional images for the product
    $img_query = "SELECT Img FROM ProductImg WHERE Product = ?";
    $img_stmt = $pdo->prepare($img_query);
    $img_stmt->execute([$product['Name']]);
    $additional_images = $img_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get variants if any
    $variant_query = "SELECT Variant FROM ProductVariants WHERE ProductName = ?";
    $variant_stmt = $pdo->prepare($variant_query);
    $variant_stmt->execute([$product['Name']]);
    $variants = $variant_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Start product element
    echo '<SHOPITEM>';
    
    // Required fields
    echo '<ITEM_ID>' . htmlspecialchars($product['ID']) . '</ITEM_ID>';
    echo '<PRODUCTNAME>' . htmlspecialchars($product['Name']) . '</PRODUCTNAME>';
    echo '<PRODUCT>' . htmlspecialchars($product['Name']) . '</PRODUCT>';
    echo '<DESCRIPTION>' . htmlspecialchars(strip_tags($product['Description'])) . '</DESCRIPTION>';
    echo '<URL>https://drackov.cz/produkt.php?dracek=' . $product['Name'] . '</URL>';
    echo '<IMGURL>https://drackov.cz/img/products/' . htmlspecialchars($product['Img']) . '</IMGURL>';
    
    // Add category text for Heureka - decorative items
    echo '<CATEGORYTEXT>Dekorace > Figurky a sošky > Drakoni</CATEGORYTEXT>';
    
    // Add EAN code (using a custom format for self-manufactured products)
    $base = sprintf('200%09d', $product['ID']); // 12 digits
    $sum = 0;
    for ($i = 0; $i < 12; $i++) {
        $sum += ($i % 2 == 0 ? 1 : 3) * intval($base[$i]);
    }
    $checksum = (10 - ($sum % 10)) % 10;
    echo '<EAN>' . $base . $checksum . '</EAN>';
    
    // Additional images
    foreach ($additional_images as $img) {
        echo '<IMGURL_ALTERNATIVE>https://drackov.cz/img/products/' . htmlspecialchars($img['Img']) . '</IMGURL_ALTERNATIVE>';
    }
    
    // Price and availability
    echo '<PRICE_VAT>' . $product['Price'] . '</PRICE_VAT>';
    echo '<VAT>21</VAT>';
    echo '<DELIVERY_DATE>0</DELIVERY_DATE>';
    echo '<AVAILABILITY>' . ($product['Available'] > 0 ? 'SKLADEM' : 'NA_DOTAZ') . '</AVAILABILITY>';
    
    // Product parameters
    echo '<PARAM>';
    echo '<PARAM_NAME>Kategorie</PARAM_NAME>';
    echo '<VAL>' . htmlspecialchars($product['Cathegory']) . '</VAL>';
    echo '</PARAM>';
    
    echo '<PARAM>';
    echo '<PARAM_NAME>Barva</PARAM_NAME>';
    echo '<VAL>' . htmlspecialchars($product['Color']) . '</VAL>';
    echo '</PARAM>';
    
    echo '<PARAM>';
    echo '<PARAM_NAME>Velikost</PARAM_NAME>';
    echo '<VAL>' . $product['Size'] . ' cm</VAL>';
    echo '</PARAM>';
    
    echo '<PARAM>';
    echo '<PARAM_NAME>Váha</PARAM_NAME>';
    echo '<VAL>' . $product['Weight'] . ' g</VAL>';
    echo '</PARAM>';
    
    // Add variants if any
    if (!empty($variants)) {
        echo '<VARIANT>';
        foreach ($variants as $variant) {
            echo '<VARIANT_NAME>' . htmlspecialchars($variant['Variant']) . '</VARIANT_NAME>';
        }
        echo '</VARIANT>';
    }
    
    echo '</SHOPITEM>';
}
?>
</SHOP> 