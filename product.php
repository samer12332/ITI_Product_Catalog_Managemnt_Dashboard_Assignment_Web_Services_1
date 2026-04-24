<?php
$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product = null;
$errorMessage = '';

if ($productId <= 0) {
    $errorMessage = 'Invalid product id. Please select a valid product from the catalog.';
} else {
    $apiUrl = 'https://dummyjson.com/products/' . $productId;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        $errorMessage = 'Sorry, we could not load the product details right now. Please try again later.';
    } else {
        $data = json_decode($response, true);

        if (!is_array($data)) {
            $errorMessage = 'We received invalid product data from the API.';
        } elseif ($httpCode !== 200) {
            $errorMessage = 'The requested product could not be found.';
        } elseif (!isset($data['id'])) {
            $errorMessage = 'The API response is missing required product information.';
        } else {
            $product = $data;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="page-shell">
        <div class="top-bar">
            <a class="back-link" href="index.php">&larr; Back to Catalog</a>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="message error-message">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php else: ?>
            <?php
            $title = isset($product['title']) ? $product['title'] : 'Untitled Product';
            $description = isset($product['description']) ? $product['description'] : 'No description available.';
            $price = isset($product['price']) ? $product['price'] : 'N/A';
            $discountPercentage = isset($product['discountPercentage']) ? $product['discountPercentage'] : 'N/A';
            $rating = isset($product['rating']) ? $product['rating'] : 'N/A';
            $stock = isset($product['stock']) ? $product['stock'] : 'N/A';
            $brand = isset($product['brand']) ? $product['brand'] : 'N/A';
            $category = isset($product['category']) ? $product['category'] : 'N/A';
            $thumbnail = isset($product['thumbnail']) ? $product['thumbnail'] : '';
            ?>

            <section class="details-card">
                <div class="details-image-wrap">
                    <?php if ($thumbnail !== ''): ?>
                        <img class="details-image" src="<?php echo htmlspecialchars($thumbnail); ?>"
                            alt="<?php echo htmlspecialchars($title); ?>">
                    <?php else: ?>
                        <div class="image-placeholder details-placeholder">No Image</div>
                    <?php endif; ?>
                </div>

                <div class="details-content">
                    <p class="eyebrow">Product Details</p>
                    <h1 class="details-title"><?php echo htmlspecialchars($title); ?></h1>
                    <p class="details-description"><?php echo htmlspecialchars($description); ?></p>

                    <div class="details-grid">
                        <div class="detail-item">
                            <span class="meta-label">Price</span>
                            <strong>$<?php echo htmlspecialchars((string) $price); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="meta-label">Discount</span>
                            <strong><?php echo htmlspecialchars((string) $discountPercentage); ?>%</strong>
                        </div>
                        <div class="detail-item">
                            <span class="meta-label">Rating</span>
                            <strong><?php echo htmlspecialchars((string) $rating); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="meta-label">Stock</span>
                            <strong><?php echo htmlspecialchars((string) $stock); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="meta-label">Brand</span>
                            <strong><?php echo htmlspecialchars((string) $brand); ?></strong>
                        </div>
                        <div class="detail-item">
                            <span class="meta-label">Category</span>
                            <strong><?php echo htmlspecialchars((string) $category); ?></strong>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </div>
</body>

</html>