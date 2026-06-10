<?php
/**
 * Refactored Business Logic (MySQLi)
 */

// Multi-Currency Logic
function getExchangeRates() {
    $cache_file = __DIR__ . '/../cache/exchange_rates.json';
    $cache_time = 3600;
    
    $fallbacks = [
        'rates' => [
            'PKR' => 1,
            'USD' => 0.0036,
            'INR' => 0.30,
            'GBP' => 0.0028,
            'AED' => 0.013
        ]
    ];

    if (!is_dir(__DIR__ . '/../cache')) {
        mkdir(__DIR__ . '/../cache', 0777, true);
    }

    if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_time)) {
        $data = json_decode(file_get_contents($cache_file), true);
        if ($data && isset($data['rates'])) return $data;
    }

    $api_url = "https://api.exchangerate-api.com/v4/latest/PKR";
    $response = @file_get_contents($api_url);
    if ($response) {
        $data = json_decode($response, true);
        if ($data && isset($data['rates'])) {
            file_put_contents($cache_file, $response);
            return $data;
        }
    }

    return $fallbacks;
}

function convertPrice($price, $to_currency = null) {
    if (!$to_currency) {
        $to_currency = $_SESSION['currency'] ?? 'PKR';
    }

    if ($to_currency === 'PKR') return $price;

    $rates = getExchangeRates();
    if ($rates && isset($rates['rates'][$to_currency])) {
        return $price * $rates['rates'][$to_currency];
    }

    return $price;
}

function getCurrencySymbol($currency = null) {
    if (!$currency) {
        $currency = $_SESSION['currency'] ?? 'PKR';
    }

    $symbols = [
        'PKR' => 'Rs. ',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'AED' => 'د.إ ',
        'SAR' => 'SAR ',
        'INR' => '₹',
        'CAD' => 'C$',
        'AUD' => 'A$',
    ];

    return $symbols[$currency] ?? $currency . ' ';
}

// Get only the 5 specific supported currencies
function getSupportedCurrencies() {
    return ['PKR', 'INR', 'USD', 'GBP', 'AED'];
}

// Format price with multi-currency support
function formatPrice($price, $currency = null) {
    $price = is_numeric($price) ? (float)$price : 0;
    if (!$currency) {
        $currency = $_SESSION['currency'] ?? 'PKR';
    }
    $converted_price = convertPrice($price, $currency);
    $symbol = getCurrencySymbol($currency);
    
    $formatted = ($currency === 'PKR' || $currency === 'INR' || $currency === 'AED') 
        ? number_format($converted_price, 0) 
        : number_format($converted_price, 2);
        
    return "<span class='price-convert' data-base-price='$price'>$symbol$formatted</span>";
}

// Get all categories
function getCategories($conn) {
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get featured products
function getFeaturedProducts($conn, $limit = 4) {
    $sql = "SELECT * FROM products WHERE is_featured = 1 LIMIT ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    return [];
}

// Get products by category
function getProductsByCategory($conn, $category_slug = null) {
    if ($category_slug) {
        $sql = "SELECT p.* FROM products p JOIN categories c ON p.category_id = c.id WHERE c.slug = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $category_slug);
            $stmt->execute();
            $result = $stmt->get_result();
            $data = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $data;
        }
        return [];
    } else {
        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}

// Get single product
function getProductBySlug($conn, $slug) {
    $sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.slug = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    return null;
}

// Get product by ID
function getProductById($conn, $id) {
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
        return $data;
    }
    return null;
}

// Cart Helpers
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
}

function getCartCount() {
    if (!isset($_SESSION['cart'])) return 0;
    return array_sum($_SESSION['cart']);
}

// Get Cart Items
function getCartItems($conn) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return [];
    
    $items = [];
    foreach ($_SESSION['cart'] as $id => $qty) {
        $product = getProductById($conn, $id);
        if ($product) {
            $product['quantity'] = $qty;
            // Proper discount calculation logic
            $original_price = (float)$product['price'];
            $discount_price = (float)($product['discount_price'] ?? 0);
            
            // Effective price is discount_price if it's set and greater than 0, otherwise original price
            $effective_price = ($discount_price > 0 && $discount_price < $original_price) ? $discount_price : $original_price;
            
            $product['effective_price'] = $effective_price;
            $product['subtotal'] = $effective_price * $qty;
            $items[] = $product;
        }
    }
    return $items;
}

function getCartTotal($conn) {
    $items = getCartItems($conn);
    $total = 0;
    foreach ($items as $item) $total += $item['subtotal'];
    return $total;
}

// Security: Sanitize
function sanitize($conn, $data) {
    if ($data === null) return '';
    $data = trim($data);
    if (!$conn) return htmlspecialchars($data);
    return htmlspecialchars($conn->real_escape_string($data));
}

// Basic real escape helper (deprecated in favor of sanitize)
function mysqli_real_escape_with_specialchars($conn, $data) {
    return sanitize($conn, $data);
}

// Auth Check
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// CSRF Protection
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    return true;
}

// Generate Slug
function generateSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

// Secure File Upload
function uploadFile($file, $target_dir) {
    if (!isset($file) || $file['error'] !== 0) return false;
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_images = ['jpg', 'jpeg', 'png', 'webp'];
    $allowed_videos = ['mp4', 'webm', 'ogg'];
    
    $is_image = in_array($extension, $allowed_images);
    $is_video = in_array($extension, $allowed_videos);
    
    if (!$is_image && !$is_video) return false;
    
    $filename = uniqid() . '.' . $extension;
    $target_file = $target_dir . $filename;
    
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $filename;
    }
    return false;
}

// Get Product Images
function getProductImages($conn, $product_id) {
    $stmt = $conn->prepare("SELECT id, image_path FROM product_images WHERE product_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $data;
    }
    return [];
}

// Track Visitor (Session-based)
function trackVisitor($conn) {
    if (!$conn) return;
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    $session_id = session_id();
    $date = date('Y-m-d');
    
    // Check if we already counted this session today in the database
    // The ON DUPLICATE KEY UPDATE will handle it if we just try to insert
    $sql = "INSERT INTO visitors (session_id, ip_address, visit_date) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE created_at = CURRENT_TIMESTAMP";
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("sss", $session_id, $ip, $date);
            $stmt->execute();
            $stmt->close();
        }
    } catch (Exception $e) {
        error_log("Visitor Tracking Error: " . $e->getMessage());
    }
}
?>
