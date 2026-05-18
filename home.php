<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Saver - Home</title>
    <link rel="stylesheet" href="landing-style.css">
</head>
<body>

<div id="public-header" class="container section" style="padding: 20px 0; display: flex; justify-content: space-between; align-items: center;">
    <a onclick="goToPage('home-page')" class="logo">
        <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo">
    </a>
    <div class="nav-links">
        <a onclick="goToPage('shoppers-page')">For Shoppers</a>
        <a onclick="goToPage('vendors-page')">For Vendors</a>
        <a onclick="goToPage('pricing-page')">Pricing</a>
        <a href="browse_deals.php">Browse Deals</a>
    </div>
    <div class="nav-buttons buttons-group" style="margin: 0;">
        <a href="index.php" class="btn btn-outline">Log In</a>
        <a href="index.php" class="btn btn-green">Get Started</a>
    </div>
    <button class="mobile-btn" onclick="toggleMenu()">☰</button>
</div>

<div id="mobile-menu">
    <a onclick="goToPage('shoppers-page')">For Shoppers</a>
    <a onclick="goToPage('vendors-page')">For Vendors</a>
    <a onclick="goToPage('pricing-page')">Pricing</a>
    <a href="browse_deals.php">Browse Deals</a>
    <a href="index.php">Log In</a>
    <a href="index.php">Get Started</a>
</div>

<div id="home-page" style="display: block;">
    <div class="section container">
        <div class="flex flex-center hero-row gap-40">
            <div class="col">
                <div class="badge">⚡ SAVE 50% ON GROCERIES TODAY</div>
                <h1>Rescue Food,<br><span class="text-green">Save Money.</span></h1>
                <p>The dual-sided platform connecting local supermarkets with shoppers to eliminate food waste. Browse deals, reserve online, and pick up in-store.</p>
                <div class="buttons-group">
                    <a onclick="goToPage('shoppers-page')" class="btn btn-green">🛒 Start Saving</a>
                    <a onclick="goToPage('vendors-page')" class="btn btn-outline">🏪 List Your Store</a>
                </div>
            </div>
            <div class="col">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" class="img-fluid" alt="Groceries">
            </div>
        </div>
    </div>

    <div class="section bg-light">
        <div class="container">
            <div class="text-center" style="margin-bottom: 40px;">
                <h2>A Win-Win for Everyone</h2>
                <p>Our platform bridges the gap between waste and sustainability.</p>
            </div>
            <div class="flex">
                <div class="col card">
                    <h3>👤 For Shoppers</h3>
                    <p>Get premium quality groceries at half the price. Browse local inventory, reserve your favorites, and pick them up at your convenience.</p>
                    <ul>
                        <li>✔️ 50% off retail prices</li>
                        <li>✔️ Support local sustainability</li>
                        <li>✔️ No hidden fees</li>
                    </ul>
                    <a onclick="goToPage('shoppers-page')" class="bold text-green">Learn More →</a>
                </div>
                <div class="col card">
                    <h3>🤝 For Vendors</h3>
                    <p>Recover revenue on items that would otherwise be thrown away. Drive new foot traffic to your store and boost your ESG rating.</p>
                    <ul>
                        <li>✔️ Reduce disposal costs</li>
                        <li>✔️ Gain new loyal customers</li>
                        <li>✔️ Real-time inventory dashboard</li>
                    </ul>
                    <a onclick="goToPage('vendors-page')" class="bold text-orange">Partner with Us →</a>
                </div>
            </div>
        </div>
    </div>

    <div class="section bg-dark">
        <div class="container flex footer-wrap">
            <div class="col">
                <h3><img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 90px;"></h3>
                <p style="font-size: 14px;">The future of sustainable grocery shopping. Join the movement to end food waste.</p>
            </div>
            <div class="col footer-links">
                <h4>Platform</h4>
                <a href="browse_deals.php">Browse Deals</a><a href="#">Find Stores</a><a onclick="goToPage('pricing-page')">Pricing</a>
            </div>
            <div class="col footer-links">
                <h4>Company</h4>
                <a href="#">About Us</a><a href="#">Sustainability</a><a href="#">Contact</a>
            </div>
            <div class="col footer-links">
                <h4>Legal</h4>
                <a href="#">Privacy Policy</a><a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</div>

<div id="shoppers-page" style="display: none;">
    <div class="section bg-green text-center">
        <div class="container">
            <h1>Eat Well. Save Big. Help<br>the Planet.</h1>
            <p style="max-width: 600px; margin: 0 auto 30px;">Join thousands of shoppers getting high-quality groceries at 50% off while reducing food waste in their local communities.</p>
            <div class="buttons-group" style="justify-content: center;">
                <a href="browse_deals.php" class="btn btn-white">Find Deals Near Me</a>
                <a href="#" class="btn btn-trans">How it Works</a>
            </div>
        </div>
    </div>

    <div class="section container text-center">
        <h2 style="margin-bottom: 5px;">Your 3-Step Guide to Saving</h2>
        <p style="margin-bottom: 50px;">It's as simple as browse, reserve, and pick up.</p>
        <div class="flex">
            <div class="col card bg-light">
                <div class="step-num">1</div>
                <h3 style="font-size: 20px;">🔍 Browse Deals</h3>
                <p style="font-size: 14px;">Enter your location to see real-time inventory from local supermarkets. Discover fresh produce, dairy, and bakery items at 50% off.</p>
            </div>
            <div class="col card bg-light">
                <div class="step-num">2</div>
                <h3 style="font-size: 20px;">📋 Reserve Online</h3>
                <p style="font-size: 14px;">Found something you like? Click 'Reserve' to lock in the deal. No payment is required online – we hold the items for you.</p>
            </div>
            <div class="col card bg-light">
                <div class="step-num">3</div>
                <h3 style="font-size: 20px;">📍 Pick up & Pay</h3>
                <p style="font-size: 14px;">Head to the store, show your reservation code at the customer service desk or cashier, and pay the discounted price.</p>
            </div>
        </div>
    </div>

    <div class="section container">
        <div class="flex flex-center hero-row">
            <div class="col">
                <h2 style="margin-bottom: 30px;">Why Shoppers Love Us</h2>
                <div class="benefit-item">
                    <h4>💳 Massive Savings</h4>
                    <p>Save up to $200/month on your grocery bill by purchasing items nearing their best-before dates.</p>
                </div>
                <div class="benefit-item">
                    <h4>🌱 Eco-Conscious Living</h4>
                    <p>Every reservation prevents food from ending up in a landfill, reducing CO2 emissions.</p>
                </div>
                <div class="benefit-item">
                    <h4>⭐ Premium Brands</h4>
                    <p>Access high-end organic and specialty brands that are usually outside your budget.</p>
                </div>
            </div>
            <div class="col" style="position: relative;">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=1000" class="img-fluid" alt="Fresh Groceries">
                <div class="quote">
                    <p>"I saved $45 on my first trip! The produce was perfectly fresh and the process was so smooth."</p>
                    <span style="font-size: 14px;">— Sarah J., Eco-Shopper</span>
                </div>
            </div>
        </div>
    </div>

    <div class="section bg-dark text-center">
        <div class="container">
            <h2>Ready to start saving?</h2>
            <p style="margin-bottom: 30px;">Join the community of savvy shoppers today. It's free, forever.</p>
            <a href="index.php" class="btn btn-green">Create Your Free Account</a>
        </div>
    </div>

    <div class="container section" style="padding: 30px 0;">
        <div class="flex space-between flex-center footer-wrap">
            <a onclick="goToPage('home-page')" class="logo">
                <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 90px;">
            </a>
            <div class="footer-simple-links">
                <a href="#">Privacy</a><a href="#">Terms</a><a href="#">Cookies</a>
            </div>
        </div>
    </div>
</div>

<div id="deals-page" style="display: none; background: #fff;">
    

    <div class="app-body">
        <div class="sidebar">
            <div class="filter-group">
                <h4>📍 LOCATION</h4>
                <select>
                    <option>Alexandria, Egypt</option>
                    <option>Cairo, Egypt</option>
                </select>
            </div>
            
            <div class="filter-group">
                <h4>📚 CATEGORIES</h4>
                <label><input type="checkbox" checked> All Deals</label>
                <label><input type="checkbox"> Fresh Produce</label>
                <label><input type="checkbox"> Bakery</label>
                <label><input type="checkbox"> Dairy & Eggs</label>
                <label><input type="checkbox"> Meat & Seafood</label>
            </div>

            <div class="filter-group">
                <h4>⏱️ URGENCY</h4>
                <label><input type="checkbox"> Expiring Today</label>
                <label><input type="checkbox"> Expiring Tomorrow</label>
            </div>
        </div>

        <div class="main-content">
            <div class="flex space-between flex-center">
                <div>
                    <h2 style="margin-bottom: 5px;">Active Deals</h2>
                    <p class="text-muted" style="margin: 0;">Found 128 deals near your location.</p>
                </div>
                <div class="flex flex-center" style="gap: 10px;">
                    <span class="text-muted">Sort by:</span>
                    <select style="padding: 8px 15px; border: 1px solid #E2E8F0; border-radius: 20px; outline: none;">
                        <option>Expiring Soonest</option>
                        <option>Lowest Price</option>
                    </select>
                </div>
            </div>

            <div class="deals-grid">
                <div class="deal-card">
                    <div class="deal-img-box">
                        <span class="badge-red">50% OFF</span>
                        <span class="badge-time">⏱️ 04h : 22m</span>
                        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=400" alt="Produce">
                    </div>
                    <div class="deal-info">
                        <span class="tag">FRESH PRODUCE</span>
                        <h4>Organic Strawberries (1lb)</h4>
                        <p>🏪 Metro Market</p>
                        <div class="price-row">
                            <div><span class="price-main">30 EGP</span><span class="price-strike">60 EGP</span></div>
                            <span class="stock-left">5 items left</span>
                        </div>
                        <a href="index.php" class="btn btn-green w-100">➕ Reserve Deal</a>
                    </div>
                </div>

                <div class="deal-card">
                    <div class="deal-img-box" style="background: #fffbeb; color: #fcd34d;">
                        <span class="badge-red">50% OFF</span>
                        <span class="badge-time">⏱️ 01h : 15m</span>
                        🍞
                    </div>
                    <div class="deal-info">
                        <span class="tag" style="color: #F59E0B;">BAKERY</span>
                        <h4>Artisan Ciabatta Loaf</h4>
                        <p>🏪 Daily Bread Bakery</p>
                        <div class="price-row">
                            <div><span class="price-main">15 EGP</span><span class="price-strike">30 EGP</span></div>
                            <span class="stock-left">2 items left</span>
                        </div>
                        <a href="index.php" class="btn btn-green w-100">➕ Reserve Deal</a>
                    </div>
                </div>

                <div class="deal-card">
                    <div class="deal-img-box" style="background: #f0fdf4; color: #6ee7b7;">
                        <span class="badge-red">50% OFF</span>
                        <span class="badge-time">⏱️ 08h : 45m</span>
                        🥛
                    </div>
                    <div class="deal-info">
                        <span class="tag">DAIRY</span>
                        <h4>Organic Whole Milk (1L)</h4>
                        <p>🏪 Carrefour</p>
                        <div class="price-row">
                            <div><span class="price-main">20 EGP</span><span class="price-strike">40 EGP</span></div>
                            <span class="stock-left">12 items left</span>
                        </div>
                        <a href="index.php" class="btn btn-green w-100">➕ Reserve Deal</a>
                    </div>
                </div>

                <div class="deal-card">
                    <div class="deal-img-box" style="background: #faf5ff; color: #fca5a5;">
                        <span class="badge-red">50% OFF</span>
                        <span class="badge-time">⏱️ 02h : 10m</span>
                        🥩
                    </div>
                    <div class="deal-info">
                        <span class="tag" style="color: #10B981;">MEAT</span>
                        <h4>Grass-Fed Ground Beef (1kg)</h4>
                        <p>🏪 Spinneys</p>
                        <div class="price-row">
                            <div><span class="price-main">150 EGP</span><span class="price-strike">300 EGP</span></div>
                            <span class="stock-left">4 items left</span>
                        </div>
                        <a href="index.php" class="btn btn-green w-100">➕ Reserve Deal</a>
                    </div>
                </div>
            </div>

            <div class="text-center">
                <button class="btn btn-outline-gray">Load More Deals</button>
            </div>
        </div>
    </div>
</div>

<div id="vendors-page" style="display: none;">
    <div class="section bg-dark">
        <div class="container">
            <div class="flex flex-center hero-row gap-40">
                <div class="col">
                    <div class="badge" style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2);">📈 B2B REVENUE RECOVERY</div>
                    <h1>Turn Waste into<br><span class="text-green">Revenue.</span></h1>
                    <p style="color: rgba(255,255,255,0.8);">Join the leading food rescue network. Recover up to 70% of losses on expiring inventory while driving new foot traffic to your aisles.</p>
                    <div class="buttons-group">
                        <a href="index.php" class="btn btn-green">Start Free Trial</a>
                        <a href="#" class="btn btn-trans">Book a Demo</a>
                    </div>
                </div>
                <div class="col">
                    <div style="background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.2); border-radius: 15px; height: 350px; display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.5);">
                        📷 Supermarket Manager
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section container text-center">
        <h2 style="margin-bottom: 5px;">Why Partner with Us?</h2>
        <p style="margin-bottom: 50px;">Our SaaS platform is built specifically for grocery operations, making inventory management seamless and profitable.</p>
        <div class="flex">
            <div class="col card text-left">
                <div class="icon-circle" style="background: #e0f2fe; color: #0284c7; margin-bottom: 20px; border: none; font-size: 20px;">📱</div>
                <h3 style="font-size: 18px;">Real-time Dashboard</h3>
                <p style="font-size: 14px;">Manage your listings instantly. Upload items, set stock levels, and monitor reservations in real-time from any device.</p>
            </div>
            <div class="col card text-left">
                <div class="icon-circle" style="background: #ffedd5; color: #ea580c; margin-bottom: 20px; border: none; font-size: 20px;">👥</div>
                <h3 style="font-size: 18px;">Increased Foot Traffic</h3>
                <p style="font-size: 14px;">Shoppers coming for deals often buy additional full-priced items. 65% of our users report making unplanned purchases during pick-up.</p>
            </div>
            <div class="col card text-left">
                <div class="icon-circle" style="background: #dcfce7; color: #16a34a; margin-bottom: 20px; border: none; font-size: 20px;">📊</div>
                <h3 style="font-size: 18px;">Sustainability Reports</h3>
                <p style="font-size: 14px;">Get monthly ESG data on how much food waste you've prevented and CO2 saved. Perfect for corporate social responsibility reports.</p>
            </div>
        </div>
    </div>

    <div class="section bg-light">
        <div class="container flex flex-center hero-row gap-40">
            <div class="col">
                <div class="dashboard-mockup">
                    <div class="flex space-between flex-center" style="margin-bottom: 20px; border-bottom: 1px solid #E2E8F0; padding-bottom: 10px;">
                        <span class="bold">Vendor Dashboard</span>
                        <span style="color: #ccc; letter-spacing: 2px;">●●●</span>
                    </div>
                    <div class="flex space-between flex-center" style="margin-bottom: 20px;">
                        <div class="flex flex-center" style="gap: 15px;">
                            <div class="icon-circle" style="width: 36px; height: 36px; background: #f0fdf4; color: #10B981; border: none; font-size: 14px;">🍏</div>
                            <div>
                                <div class="bold" style="font-size: 13px;">Organic Apples (1kg Bag)</div>
                                <div style="font-size: 11px; color: #9ca3af;">Expires in 2 days</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bold text-green" style="font-size: 13px;">25 EGP</div>
                            <div style="font-size: 11px; color: #9ca3af; text-decoration: line-through;">50 EGP</div>
                        </div>
                    </div>
                    <div class="flex space-between flex-center" style="margin-bottom: 30px;">
                        <div class="flex flex-center" style="gap: 15px;">
                            <div class="icon-circle" style="width: 36px; height: 36px; background: #f0fdf4; color: #10B981; border: none; font-size: 14px;">🥖</div>
                            <div>
                                <div class="bold" style="font-size: 13px;">Artisan Sourdough</div>
                                <div style="font-size: 11px; color: #9ca3af;">Expires tonight</div>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="bold text-green" style="font-size: 13px;">20 EGP</div>
                            <div style="font-size: 11px; color: #9ca3af; text-decoration: line-through;">40 EGP</div>
                        </div>
                    </div>
                    <div style="border-top: 1px solid #E2E8F0; padding-top: 20px;">
                        <div class="flex space-between" style="font-size: 10px; font-weight: bold; color: #6b7280; margin-bottom: 8px;">
                            <span>MONTHLY IMPACT</span>
                            <span class="text-green">+12.5%</span>
                        </div>
                        <div style="height: 6px; background: #E2E8F0; border-radius: 3px; width: 100%;"><div style="width: 75%; height: 100%; background: #10B981; border-radius: 3px;"></div></div>
                    </div>
                </div>
            </div>
            <div class="col">
                <h2 style="margin-bottom: 20px;">Effortless Integration</h2>
                <p style="margin-bottom: 30px;">We've designed our platform to fit into your existing workflow without requiring complex IT changes.</p>
                <div class="flex flex-nowrap" style="gap: 15px; margin-bottom: 25px;">
                    <div class="icon-circle" style="background: #dcfce7; color: #10B981; width: 28px; height: 28px; min-width: 28px; border: none; font-weight: bold; font-size: 14px;">✓</div>
                    <div>
                        <h4 style="margin-bottom: 5px; font-size: 14px;">Rapid Onboarding</h4>
                        <p style="font-size: 13px; margin: 0;">Get your store listed and start recovering revenue in under 24 hours.</p>
                    </div>
                </div>
                <div class="flex flex-nowrap" style="gap: 15px; margin-bottom: 25px;">
                    <div class="icon-circle" style="background: #dcfce7; color: #10B981; width: 28px; height: 28px; min-width: 28px; border: none; font-weight: bold; font-size: 14px;">✓</div>
                    <div>
                        <h4 style="margin-bottom: 5px; font-size: 14px;">No Hardware Required</h4>
                        <p style="font-size: 13px; margin: 0;">Our web-based dashboard works on any tablet, smartphone, or PC.</p>
                    </div>
                </div>
                <div class="flex flex-nowrap" style="gap: 15px; margin-bottom: 25px;">
                    <div class="icon-circle" style="background: #dcfce7; color: #10B981; width: 28px; height: 28px; min-width: 28px; border: none; font-weight: bold; font-size: 14px;">✓</div>
                    <div>
                        <h4 style="margin-bottom: 5px; font-size: 14px;">Automated Notifications</h4>
                        <p style="font-size: 13px; margin: 0;">Get instant alerts via email or SMS whenever a shopper reserves an item.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section bg-green text-center">
        <div class="container">
            <h2>Join 500+ Supermarkets already fighting<br>food waste.</h2>
            <p>Start your 14-day free trial today. No credit card required.</p>
            <a href="index.php" class="btn btn-white" style="margin-top: 20px;">Get Started Now</a>
        </div>
    </div>

    <div class="bg-dark section" style="padding: 30px 0;">
        <div class="container flex space-between flex-center footer-wrap">
            <a onclick="goToPage('home-page')" class="logo" style="color: white;">
                <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 90px;">
            </a>
            <div style="font-size: 12px; color: rgba(255,255,255,0.6);">© 2026 Empowering sustainable grocery retail.</div>
            <div class="footer-simple-links">
                <a href="index.php" style="color: rgba(255,255,255,0.6);">Vendor Login</a>
                <a href="#" style="color: rgba(255,255,255,0.6);">Support</a>
                <a href="#" style="color: rgba(255,255,255,0.6);">API Docs</a>
            </div>
        </div>
    </div>
</div>

<div id="pricing-page" style="display: none;">
    <div class="section text-center">
        <div class="container">
            <h1>Simple, Transparent <span class="text-green">Pricing.</span></h1>
            <p style="max-width: 600px; margin: 0 auto;">Choose the plan that fits your supermarket's size and volume. No hidden fees, cancel anytime.</p>
            
            <div class="pricing-toggle">
                <span>Monthly</span>
                <label class="switch">
                    <input type="checkbox" id="billing-toggle">
                    <span class="slider"></span>
                </label>
                <span>Yearly <span class="text-green">(Save 20%)</span></span>
            </div>

            <div class="pricing-cards">
                <div class="pricing-card">
                    <h3 class="text-left" style="font-size: 22px;">Basic</h3>
                    <p class="text-left" style="font-size: 13px; color: #6b7280; height: 40px;">Ideal for small local grocery stores and independent shops.</p>
                    <div class="pricing-price">$49<span>/month</span></div>
                    <ul class="pricing-features">
                        <li><span class="check-icon">✓</span> Up to 50 active listings</li>
                        <li><span class="check-icon">✓</span> Standard dashboard</li>
                        <li><span class="check-icon">✓</span> Email support</li>
                        <li class="disabled"><span class="cross-icon">✕</span> Advanced analytics</li>
                        <li class="disabled"><span class="cross-icon">✕</span> Priority placement</li>
                    </ul>
                    <a href="index.php" class="btn btn-light w-100">Start Free Trial</a>
                </div>

                <div class="pricing-card pro">
                    <div class="pricing-badge">MOST POPULAR</div>
                    <h3 class="text-left" style="font-size: 22px;">Pro</h3>
                    <p class="text-left" style="font-size: 13px; color: #6b7280; height: 40px;">Perfect for medium-sized supermarkets with high inventory turnover.</p>
                    <div class="pricing-price">$149<span>/month</span></div>
                    <ul class="pricing-features">
                        <li><span class="check-icon">✓</span> Unlimited active listings</li>
                        <li><span class="check-icon">✓</span> Advanced real-time analytics</li>
                        <li><span class="check-icon">✓</span> Priority listing placement</li>
                        <li><span class="check-icon">✓</span> Sustainability ESG reports</li>
                        <li><span class="check-icon">✓</span> 24/7 Priority support</li>
                    </ul>
                    <a href="index.php" class="btn btn-green w-100">Start Free Trial</a>
                </div>

                <div class="pricing-card">
                    <h3 class="text-left" style="font-size: 22px;">Enterprise</h3>
                    <p class="text-left" style="font-size: 13px; color: #6b7280; height: 40px;">Custom solutions for grocery chains and large retail groups.</p>
                    <div class="pricing-price">Custom<span>pricing</span></div>
                    <ul class="pricing-features">
                        <li><span class="check-icon">✓</span> Multi-store management</li>
                        <li><span class="check-icon">✓</span> API access & POS integration</li>
                        <li><span class="check-icon">✓</span> Dedicated account manager</li>
                        <li><span class="check-icon">✓</span> Custom feature development</li>
                        <li><span class="check-icon">✓</span> Whitelabel options</li>
                    </ul>
                    <a href="#" class="btn btn-dark-green w-100">Contact Sales</a>
                </div>
            </div>
        </div>
    </div>

    <div class="section bg-light">
        <div class="container text-center">
            <h2 style="margin-bottom: 40px;">Frequently Asked Questions</h2>
            <div class="faq-container text-left">
                <div class="faq-item active">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>How does the 14-day free trial work?</span>
                        <span style="color: #ccc;">+</span>
                    </div>
                    <div class="faq-answer">
                        You get full access to all features of your chosen plan. No credit card is required to start. We'll remind you when your trial is ending.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>Can I change my plan later?</span>
                        <span style="color: #ccc;">+</span>
                    </div>
                    <div class="faq-answer">
                        Absolutely. You can upgrade or downgrade your plan at any time from your dashboard. Changes will be reflected in your next billing cycle.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" onclick="toggleFaq(this)">
                        <span>What kind of support do you offer?</span>
                        <span style="color: #ccc;">+</span>
                    </div>
                    <div class="faq-answer">
                        Basic plans include email support. Pro and Enterprise plans have access to priority chat support and a dedicated success team.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section" style="padding: 40px 0;">
        <div class="container text-center">
            <a onclick="goToPage('home-page')" class="logo" style="justify-content: center; margin-bottom: 15px;">
                <img src="Gemini_Generated_Image_c1awbnc1awbnc1aw-removebg-preview.png" alt="Logo" class="site-logo" style="height: 90px;">
            </a>
            <p style="font-size: 14px; color: #6b7280; margin-bottom: 20px;">Join the mission to end food waste while boosting your bottom line.</p>
            <div class="footer-simple-links" style="display: flex; justify-content: center; gap: 20px;">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Help Center</a>
            </div>
        </div>
    </div>
</div>

<script src="landing-script.js"></script>

</body>
</html>