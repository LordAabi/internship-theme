<?php/* get_header(); ?>

<main id="products">
    <div class="container">
        <h2>Our Products</h2>
        <p>Browse through our latest collection of featured items.</p>

        <?php echo '<h4>✅ Loop started</h4>'; ?>

        <div class="product-grid">
            <?php
            $products = [
                [
                    'title' => 'Smartwatch',
                    'image' => get_template_directory_uri() . '/assets/images/tech/8.jpg',
                    'link'  => site_url('/products/smartwatch'),
                    'desc'  => 'Track your health and stay connected with this sleek smartwatch.',
                ],
                [
                    'title' => 'Laptop',
                    'image' => get_template_directory_uri() . '/assets/images/tech/7.jpg',
                    'link'  => site_url('/products/laptop'),
                    'desc'  => 'Powerful laptop with vibrant display and fast performance.',
                ],
                [
                    'title' => 'Digital Camera',
                    'image' => get_template_directory_uri() . '/assets/images/tech/6.jpg',
                    'link'  => site_url('/products/digital-camera'),
                    'desc'  => 'Capture stunning photos with this high-resolution digital camera.',
                ],
                [
                    'title' => 'Colorful Smartphone',
                    'image' => get_template_directory_uri() . '/assets/images/tech/3.jpg',
                    'link'  => site_url('/products/colorful-smartphone'),
                    'desc'  => 'Vibrant display and smooth performance in a stylish smartphone.',
                ],
            ];

            foreach ($products as $product) {
                echo '<h4>🔁 Looping product: ' . $product['title'] . '</h4>';

                $args = $product;

                echo '<pre>📦 $args before include:</pre>';
                print_r($args);

                include get_template_directory() . '/templates/product-card.php';
            }
            ?>
        </div>
    </div>
</main>

<?php get_footer(); */?>