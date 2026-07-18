<?php
require_once 'config.php';

// Fetch all sellers with their product counts
$sql = "SELECT s.*, COUNT(p.id) as product_count 
        FROM sellers s 
        LEFT JOIN products p ON s.id = p.seller_id 
        GROUP BY s.id 
        ORDER BY s.block, s.class_number";
$sellers_result = $conn->query($sql);

// Store sellers in an array for easier access
$sellers_by_location = [];
while ($seller = $sellers_result->fetch_assoc()) {
    $key = $seller['block'] . '_' . $seller['class_number'];
    if (!isset($sellers_by_location[$key])) {
        $sellers_by_location[$key] = [];
    }
    $sellers_by_location[$key][] = $seller;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Map - Atikilt Tera</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            min-height: 100vh;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-top: 20px;
        }
        
        .header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto 30px;
        }
        
        .legend {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }
        
        .color-box {
            width: 20px;
            height: 20px;
            border-radius: 4px;
        }
        
        .market-map {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .block-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s;
        }
        
        .block-section:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.4);
        }
        
        .block-header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .block-title {
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .block-info {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 15px;
        }
        
        .class-item {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .class-item:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.05);
        }
        
        .class-item.occupied {
            background: rgba(46, 204, 113, 0.3);
            border: 2px solid #2ecc71;
        }
        
        .class-item.empty {
            background: rgba(231, 76, 60, 0.3);
            border: 2px solid #e74c3c;
        }
        
        .class-number {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .class-status {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        
        .seller-count {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #e74c3c;
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .seller-details {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 30px;
            margin-top: 40px;
            backdrop-filter: blur(10px);
            min-height: 300px;
        }
        
        .details-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .details-header h2 {
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .sellers-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            min-height: 200px;
        }
        
        .seller-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            border-left: 4px solid #6a11cb;
            transition: all 0.3s;
        }
        
        .seller-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        
        .seller-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .seller-location {
            color: #6a11cb;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .seller-products {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .back-home {
            text-align: center;
            margin-top: 40px;
        }
        
        .home-link {
            display: inline-block;
            background: white;
            color: #6a11cb;
            padding: 15px 40px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .home-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .view-products-btn {
            background: #6a11cb;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .view-products-btn:hover {
            background: #2575fc;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .market-map {
                grid-template-columns: 1fr;
            }
            
            .sellers-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-map-marked-alt"></i> Atikilt Tera Market Map</h1>
            <p>Click on any class number to see which sellers occupy that location</p>
            
            <div class="legend">
                <div class="legend-item">
                    <div class="color-box" style="background: #2ecc71;"></div>
                    <span>Occupied Stall</span>
                </div>
                <div class="legend-item">
                    <div class="color-box" style="background: #e74c3c;"></div>
                    <span>Available Stall</span>
                </div>
                <div class="legend-item">
                    <div class="color-box" style="background: #6a11cb;"></div>
                    <span>Seller Location</span>
                </div>
            </div>
        </div>
        
        <div class="market-map">
            <?php 
            // Create array of blocks
            $blocks = ['A', 'B', 'C', 'D', 'E', 'F'];
            
            foreach ($blocks as $block): 
                // Get sellers for this block
                $block_sellers = [];
                foreach ($sellers_by_location as $key => $sellers) {
                    if (strpos($key, $block . '_') === 0) {
                        $block_sellers = array_merge($block_sellers, $sellers);
                    }
                }
                
                // Count occupied classes in this block
                $occupied_classes = [];
                foreach ($block_sellers as $seller) {
                    $occupied_classes[$seller['class_number']] = true;
                }
            ?>
            <div class="block-section">
                <div class="block-header">
                    <div class="block-title">
                        <i class="fas fa-th-large"></i> Block <?php echo $block; ?>
                    </div>
                    <div class="block-info">
                        <?php 
                        $occupied_count = count($occupied_classes);
                        echo "$occupied_count out of 20 stalls occupied";
                        ?>
                    </div>
                </div>
                
                <div class="class-grid">
                    <?php 
                    // Create class numbers from 101 to 120 for this block
                    for ($i = 1; $i <= 20; $i++): 
                        $class_num = ($i < 10) ? "10$i" : "1$i";
                        $key = $block . '_' . $class_num;
                        $occupied = isset($sellers_by_location[$key]);
                        $seller_count = $occupied ? count($sellers_by_location[$key]) : 0;
                    ?>
                    <div class="class-item <?php echo $occupied ? 'occupied' : 'empty'; ?>"
                         onclick="showSellers('<?php echo $block; ?>', '<?php echo $class_num; ?>')"
                         data-block="<?php echo $block; ?>"
                         data-class="<?php echo $class_num; ?>">
                        <div class="class-number"><?php echo $class_num; ?></div>
                        <div class="class-status">
                            <?php echo $occupied ? 'Occupied' : 'Available'; ?>
                        </div>
                        <?php if ($occupied && $seller_count > 0): ?>
                            <div class="seller-count"><?php echo $seller_count; ?></div>
                        <?php endif; ?>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="seller-details" id="sellerDetails">
            <div class="details-header">
                <h2 id="detailsTitle"><i class="fas fa-store"></i> Seller Information</h2>
                <p id="detailsSubtitle">Click on any class number above to see seller details</p>
            </div>
            
            <div class="sellers-list" id="sellersList">
                <!-- Seller cards will be loaded here via JavaScript -->
                <div style="text-align: center; padding: 40px; color: rgba(255,255,255,0.7);">
                    <i class="fas fa-mouse-pointer" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <h3>Click on any class number to view sellers</h3>
                    <p>Green boxes are occupied, red boxes are available</p>
                </div>
            </div>
        </div>
        
        <div class="back-home">
            <a href="index.html" class="home-link">
                <i class="fas fa-home"></i> Back to Home
            </a>
        </div>
    </div>
    
    <script>
        // Store sellers data from PHP to JavaScript
        const sellersData = <?php echo json_encode($sellers_by_location); ?>;
        
        function showSellers(block, classNumber) {
            const sellerDetails = document.getElementById('sellerDetails');
            const sellersList = document.getElementById('sellersList');
            const detailsTitle = document.getElementById('detailsTitle');
            const detailsSubtitle = document.getElementById('detailsSubtitle');
            
            // Create the key to look up sellers
            const key = block + '_' + classNumber;
            const sellers = sellersData[key] || [];
            
            // Update the title and subtitle
            detailsTitle.innerHTML = `<i class="fas fa-store"></i> Block ${block}, Class ${classNumber}`;
            detailsSubtitle.textContent = `${sellers.length} seller(s) found at this location`;
            
            // Clear previous results
            sellersList.innerHTML = '';
            
            if (sellers.length > 0) {
                sellers.forEach(seller => {
                    const sellerCard = document.createElement('div');
                    sellerCard.className = 'seller-card';
                    sellerCard.innerHTML = `
                        <div class="seller-name">
                            <i class="fas fa-user"></i>
                            ${seller.full_name}
                        </div>
                        <div class="seller-location">
                            <i class="fas fa-map-marker-alt"></i>
                            Block ${seller.block}, Class ${seller.class_number}
                        </div>
                        <div class="seller-products">
                            <strong>Username:</strong> ${seller.username}<br>
                            <strong>Products Listed:</strong> ${seller.product_count} items<br>
                            <strong>Phone:</strong> ${seller.phone || 'Not provided'}<br>
                            <strong>Registered:</strong> ${new Date(seller.registration_date).toLocaleDateString()}
                        </div>
                        <button class="view-products-btn" onclick="viewSellerProducts(${seller.id})">
                            <i class="fas fa-boxes"></i> View Products
                        </button>
                    `;
                    sellersList.appendChild(sellerCard);
                });
            } else {
                sellersList.innerHTML = `
                    <div style="text-align: center; padding: 40px; color: rgba(255,255,255,0.7); grid-column: 1 / -1;">
                        <i class="fas fa-store-slash" style="font-size: 3rem; margin-bottom: 20px;"></i>
                        <h3>No sellers at this location</h3>
                        <p>This stall (Block ${block}, Class ${classNumber}) is currently available</p>
                        <p>Perfect spot for new sellers!</p>
                    </div>
                `;
            }
            
            // Scroll to details section smoothly
            sellerDetails.scrollIntoView({ behavior: 'smooth' });
            
            // Highlight the clicked class
            document.querySelectorAll('.class-item').forEach(item => {
                item.classList.remove('active');
            });
            
            const clickedItem = document.querySelector(`.class-item[data-block="${block}"][data-class="${classNumber}"]`);
            if (clickedItem) {
                clickedItem.classList.add('active');
                clickedItem.style.boxShadow = '0 0 20px rgba(106, 17, 203, 0.8)';
                clickedItem.style.borderColor = '#6a11cb';
            }
        }
        
        function viewSellerProducts(sellerId) {
            // Redirect to buyer search page filtered by this seller
            window.location.href = `buyer_search.php?seller_id=${sellerId}`;
        }
        
        // Initialize with first occupied class if exists
        document.addEventListener('DOMContentLoaded', function() {
            // Find first occupied class and display it
            for (const key in sellersData) {
                if (sellersData[key].length > 0) {
                    const [block, classNum] = key.split('_');
                    showSellers(block, classNum);
                    break;
                }
            }
        });
    </script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>l,.