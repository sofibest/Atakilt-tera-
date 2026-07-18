<?php
// Include database connection
include 'config.php';

// Initialize variables
$search_results = [];
$search_done = false;

// Check if search form is submitted
if(isset($_POST['search'])) {
    $block = $_POST['block'];
    $class_number = $_POST['class_number'];
    $product_name = $_POST['product_name'];
    
    // Build search query
    $sql = "SELECT products.*, sellers.full_name, sellers.block, sellers.class_number 
            FROM products 
            JOIN sellers ON products.seller_id = sellers.id 
            WHERE 1=1";
    
    if(!empty($block)) {
        $sql .= " AND sellers.block = '$block'";
    }
    
    if(!empty($class_number)) {
        $sql .= " AND sellers.class_number = '$class_number'";
    }
    
    if(!empty($product_name)) {
        $sql .= " AND products.product_name LIKE '%$product_name%'";
    }
    
    $sql .= " ORDER BY products.price ASC";
    
    $result = $conn->query($sql);
    $search_done = true;
    
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        h1 {
            color: #333;
        }
        
        .search-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        button {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            align-self: flex-end;
        }
        
        button:hover {
            background: #45a049;
        }
        
        .results {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            background: #f9f9f9;
        }
        
        .product-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-price {
            font-size: 24px;
            color: #4CAF50;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .seller-info {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            border-left: 4px solid #2196F3;
        }
        
        .seller-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .seller-location {
            color: #666;
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .home-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            color: #2196F3;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Search Products</h1>
            <p>Find products by block, class number, or product name</p>
        </div>
        
        <div class="search-box">
            <form method="POST" action="" class="search-form">
                <div class="form-group">
                    <label>Market Block</label>
                    <select name="block">
                        <option value="">All Blocks</option>
                        <option value="A">Block A</option>
                        <option value="B">Block B</option>
                        <option value="C">Block C</option>
                        <option value="D">Block D</option>
                        <option value="E">Block E</option>
                        <option value="F">Block F</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Class Number</label>
                    <input type="text" name="class_number" placeholder="101, 102, etc.">
                </div>
                
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="product_name" placeholder="Search by product name">
                </div>
                
                <button type="submit" name="search">Search</button>
            </form>
        </div>
        
        <div class="results">
            <h2>Search Results</h2>
            
            <?php if($search_done): ?>
                <?php if(count($search_results) > 0): ?>
                    <p>Found <?php echo count($search_results); ?> product(s)</p>
                    
                    <div class="product-grid">
                        <?php foreach($search_results as $product): ?>
                        <div class="product-card">
                            <div class="product-name"><?php echo $product['product_name']; ?></div>
                            <div class="product-price"><?php echo $product['price']; ?> ETB</div>
                            
                            <div>Category: <?php echo $product['category']; ?></div>
                            <div>Unit: <?php echo $product['unit']; ?></div>
                            <div>Quantity: <?php echo $product['quantity']; ?></div>
                            
                            <div class="seller-info">
                                <div class="seller-name">Seller: <?php echo $product['full_name']; ?></div>
                                <div class="seller-location">
                                    Location: Block <?php echo $product['block']; ?>, Class <?php echo $product['class_number']; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <h3>No products found</h3>
                        <p>Try different search criteria</p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="no-results">
                    <h3>Enter search criteria above</h3>
                    <p>Search by block, class number, or product name</p>
                </div>
            <?php endif; ?>
        </div>
        
        <a href="index.html" class="home-link">← Back to Home</a>
    </div>
</body>
</html>