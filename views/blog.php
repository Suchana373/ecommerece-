<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second-Hand Marketplace Blog</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
        /* Reset & Base */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        a {
            text-decoration: none;
            color: #1a73e8;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Header */
        .blog-header {
            background-color: #1a73e8;
            color: white;
            text-align: center;
            padding: 50px 20px;
        }

        .blog-header h1 {
            margin: 0 0 10px 0;
            font-size: 38px;
        }

        .blog-header p {
            font-size: 18px;
            margin: 0;
        }

        /* Container */
        .blog-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Blog Posts */
        .blog-post {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .blog-post:hover {
            transform: translateY(-5px);
        }

        .blog-post img {
            width: 100%;
            height: auto;
        }

        .post-content {
            padding: 20px;
        }

        .post-content h2 {
            color: #1a73e8;
            margin-top: 0;
        }

        .post-meta {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .post-content p {
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .post-content ul,
        .post-content ol {
            margin-left: 20px;
            margin-bottom: 15px;
        }

        .post-content ul li,
        .post-content ol li {
            margin-bottom: 8px;
        }

        /* Footer */
        .blog-footer {
            text-align: center;
            padding: 25px;
            background-color: #1a73e8;
            color: #fff;
            margin-top: 40px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .blog-header h1 {
                font-size: 28px;
            }

            .blog-header p {
                font-size: 16px;
            }
        }

  
        .blog-post img {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
           
        }

        .blog-post img:hover,
        .product img:hover {
            transform: scale(1.03);
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="blog-header">
        <h1>Second-Hand Buying & Selling</h1>
        <p>Tips, trends, and guides for buying and selling pre-loved items</p>
    </header>

    <!-- Blog Container -->
    <div class="blog-container">

        <!-- Blog Post 1 -->
        <article class="blog-post">
            <img src="shop1.jfif" alt="Second Hand Market">
            <div class="post-content">
                <h2>Why Buying Second-Hand is Smart</h2>
                <div class="post-meta"><i class="fa fa-calendar"></i> Feb 20, 2026 | <i class="fa fa-user"></i> Admin</div>
                <p>Buying second-hand items is budget-friendly and environmentally friendly. You can find everything from furniture to electronics at a fraction of the cost of new items.</p>
                <p>Popular categories include:</p>
                <ul>
                    <li>Automobiles</li>
                    <li>Electronics & Mobile Phones</li>
                    <li>Beauty & Health</li>
                    <li>Clothing & Accessories</li>
                </ul>
                <p>Always check the condition, ask for detailed images, and negotiate fairly with sellers.</p>
            </div>
        </article>

        <!-- Blog Post 2 -->
        <article class="blog-post">
            <img src="https://via.placeholder.com/900x400?text=Selling+Tips" alt="Selling Tips">
            <div class="post-content">
                <h2>Top Tips for Selling Your Pre-Loved Items</h2>
                <div class="post-meta"><i class="fa fa-calendar"></i> Feb 18, 2026 | <i class="fa fa-user"></i> Admin</div>
                <p>Selling items online can be profitable if you follow key strategies:</p>
                <ol>
                    <li>Take clear, high-quality photos</li>
                    <li>Provide accurate descriptions</li>
                    <li>Set a fair price</li>
                    <li>Respond to buyers promptly</li>
                    <li>Highlight the product category to attract the right audience</li>
                </ol>
                <p>Honesty builds trust and leads to faster sales!</p>
            </div>
        </article>

        <!-- Blog Post 3 -->
        <article class="blog-post">
            <img src="https://via.placeholder.com/900x400?text=Sustainable+Shopping" alt="Sustainable Shopping">
            <div class="post-content">
                <h2>How Second-Hand Shopping Helps the Environment</h2>
                <div class="post-meta"><i class="fa fa-calendar"></i> Feb 15, 2026 | <i class="fa fa-user"></i> Admin</div>
                <p>Purchasing pre-loved items reduces waste, decreases the demand for new production, and cuts down harmful emissions. It's a simple way to live sustainably while enjoying quality products.</p>
                <p>Check out our <a href="/list">products section</a> for amazing deals in your favorite categories!</p>
            </div>
        </article>

    </div>

    <!-- Footer -->
    <footer class="blog-footer">
        <p>&copy; 2026 🛒 ShopName | Your trusted second-hand marketplace</p>
    </footer>

</body>

</html>