<?php 
require_once __DIR__ . '/../config/db.php'; 
require_once __DIR__ . '/functions.php'; 
trackVisitor($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3M Store - Premium Ecommerce</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
    <div class="announcement-bar">
        <div class="container">
            <p>🔥 10% Discount on All Products – Limited Time Offer!</p>
        </div>
    </div>
    <header id="header">
        <div class="container nav-flex">
            <div class="nav-left">
                <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
                    <img src="assets/images/logo.png" alt="3M STORE" class="nav-logo">
                </a>
                
                <nav class="nav-links">
                    <a href="<?php echo SITE_URL; ?>/index.php">Home</a>
                    <a href="<?php echo SITE_URL; ?>/shop.php">Shop</a>
                    <a href="<?php echo SITE_URL; ?>/faq.php">FAQ</a>
                    <a href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
                </nav>
            </div>

            <nav class="nav-actions">
                <div class="currency-selector">
                    <select id="currencySelector" class="minimal-select" onchange="updateCurrency(this.value)" style="background: transparent; border: 1px solid #ddd; padding: 5px; border-radius: 4px; cursor: pointer; font-size: 12px; font-weight: 600;">
                        <?php 
                        $current_currency = $_SESSION['currency'] ?? 'PKR';
                        $supported_currencies = getSupportedCurrencies();
                        foreach ($supported_currencies as $cur): ?>
                            <option value="<?php echo $cur; ?>" <?php echo $current_currency === $cur ? 'selected' : ''; ?>>
                                <?php echo $cur; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <a href="<?php echo SITE_URL; ?>/cart.php" class="cart-icon">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="cart-badge"><?php echo getCartCount(); ?></span>
                </a>
                <div class="menu-toggle" id="menuToggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>

    <script>
    // Exchange rates and symbols for client-side conversion
    const exchangeData = {
        rates: <?php echo json_encode(getExchangeRates()['rates'] ?? [], JSON_FORCE_OBJECT); ?>,
        symbols: {
            'PKR': 'Rs. ',
            'USD': '$',
            'INR': '₹',
            'GBP': '£',
            'AED': 'د.إ '
        },
        decimals: {
            'PKR': 0, 'INR': 0, 'AED': 0, 'USD': 2, 'GBP': 2
        }
    };

    function updateCurrency(currency) {
        // 1. Update session via AJAX
        fetch('<?php echo SITE_URL; ?>/api/update-currency.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'currency=' + currency
        });

        // 2. Store in localStorage
        localStorage.setItem('selectedCurrency', currency);

        // 3. Update all prices
        const priceElements = document.querySelectorAll('.price-convert');
        const rate = (currency === 'PKR') ? 1 : (exchangeData.rates[currency] || 0);
        const symbol = exchangeData.symbols[currency] || '';
        const dec = exchangeData.decimals[currency] !== undefined ? exchangeData.decimals[currency] : 2;

        if (rate > 0) {
            priceElements.forEach(el => {
                const basePrice = parseFloat(el.getAttribute('data-base-price'));
                if (!isNaN(basePrice)) {
                    const converted = basePrice * rate;
                    const formatted = new Intl.NumberFormat('en-US', {
                        minimumFractionDigits: dec,
                        maximumFractionDigits: dec
                    }).format(converted);
                    el.textContent = symbol + formatted;
                }
            });
        }
    }
    </script>

    <div class="mobile-menu" id="mobileMenu">
        <a href="<?php echo SITE_URL; ?>/index.php">Home</a>
        <a href="<?php echo SITE_URL; ?>/shop.php">Shop</a>
        <a href="<?php echo SITE_URL; ?>/faq.php">FAQ</a>
        <a href="<?php echo SITE_URL; ?>/contact.php">Contact</a>
    </div>
    <div class="overlay" id="overlay"></div>
