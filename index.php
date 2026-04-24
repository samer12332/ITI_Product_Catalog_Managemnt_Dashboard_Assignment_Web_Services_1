<?php
$apiUrl = 'https://dummyjson.com/products';
$products = [];
$errorMessage = '';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    $errorMessage = 'Sorry, we could not load the product catalog right now. Please try again later.';
} else {
    $data = json_decode($response, true);

    if (!is_array($data)) {
        $errorMessage = 'We received an unexpected response from the product service.';
    } elseif ($httpCode !== 200) {
        $errorMessage = 'The product service is currently unavailable. Please try again later.';
    } elseif (!isset($data['products']) || !is_array($data['products'])) {
        $errorMessage = 'No valid products were found in the API response.';
    } else {
        $products = $data['products'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="page-shell">
        <header class="hero">
            <div>
                <p class="eyebrow">Dashboard</p>
                <h1>Product Catalog</h1>
                <p class="hero-text">Browse products pulled from the DummyJSON API using plain PHP and cURL.</p>
            </div>
            <div class="hero-badge">
                <span><?php echo count($products); ?></span>
                <small>Products Loaded</small>
            </div>
        </header>

        <?php if ($errorMessage !== ''): ?>
            <div class="message error-message">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php else: ?>
            <section class="product-grid">
                <?php foreach ($products as $product): ?>
                    <?php
                    $productId = isset($product['id']) ? (int) $product['id'] : 0;
                    $title = isset($product['title']) ? $product['title'] : 'Untitled Product';
                    $description = isset($product['description']) ? $product['description'] : 'No description available.';
                    $price = isset($product['price']) ? $product['price'] : 'N/A';
                    $rating = isset($product['rating']) ? $product['rating'] : 'N/A';
                    $thumbnail = isset($product['thumbnail']) ? $product['thumbnail'] : '';
                    ?>
                    <article class="card">
                        <a class="card-image-link" href="product.php?id=<?php echo $productId; ?>">
                            <?php if ($thumbnail !== ''): ?>
                                <img class="card-image" src="<?php echo htmlspecialchars($thumbnail); ?>"
                                    alt="<?php echo htmlspecialchars($title); ?>">
                            <?php else: ?>
                                <div class="image-placeholder">No Image</div>
                            <?php endif; ?>
                        </a>

                        <div class="card-content">
                            <a class="card-title-link" href="product.php?id=<?php echo $productId; ?>">
                                <h2 class="card-title"><?php echo htmlspecialchars($title); ?></h2>
                            </a>

                            <p class="card-description"><?php echo htmlspecialchars($description); ?></p>

                            <div class="card-meta">
                                <div>
                                    <span class="meta-label">Price</span>
                                    <strong>$<?php echo htmlspecialchars((string) $price); ?></strong>
                                </div>
                                <div>
                                    <span class="meta-label">Rating</span>
                                    <strong><?php echo htmlspecialchars((string) $rating); ?></strong>
                                </div>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</body>

</html>