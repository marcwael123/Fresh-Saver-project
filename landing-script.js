// --- Navigation Logic ---
function toggleMenu() {
    var menu = document.getElementById("mobile-menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
}

function goToPage(pageId) {
    document.getElementById('home-page').style.display = 'none';
    document.getElementById('shoppers-page').style.display = 'none';
    document.getElementById('deals-page').style.display = 'none';
    document.getElementById('vendors-page').style.display = 'none';
    document.getElementById('pricing-page').style.display = 'none';

    if (pageId === 'deals-page') {
        document.getElementById('public-header').style.display = 'none';
        applyFilters();
    } else {
        document.getElementById('public-header').style.display = 'flex';
    }

    document.getElementById(pageId).style.display = 'block';
    window.scrollTo(0, 0);
    document.getElementById("mobile-menu").style.display = "none";
}

// --- Pricing Logic ---
function togglePricing() {
    const isYearly = document.getElementById("billing-toggle").checked;
    const priceBasic = document.getElementById("price-basic");
    const pricePro = document.getElementById("price-pro");

    if (isYearly) {
        priceBasic.innerHTML = "$39<span>/mo (billed yearly)</span>";
        pricePro.innerHTML = "$119<span>/mo (billed yearly)</span>";
    } else {
        priceBasic.innerHTML = "$49<span>/mo</span>";
        pricePro.innerHTML = "$149<span>/mo</span>";
    }
}

function toggleFaq(element) {
    var item = element.parentElement;
    item.classList.toggle("active");
}

// --- Deals & Filter Logic ---
const dealsData = [
    { id: 1, name: "Organic Strawberries (1lb)", store: "Whole Foods Market", cat: "Produce", loc: "New York, NY", price: 2.99, oldPrice: 5.99, discount: "50%", time: "04h : 22m", sortTime: 4, urgency: "today", stock: 5, img: "https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&q=80&w=400", bg: "#f0fdf4", color: "#10B981" },
    { id: 2, name: "Artisan Ciabatta Loaf", store: "Daily Bread Bakery", cat: "Bakery", loc: "New York, NY", price: 1.75, oldPrice: 3.50, discount: "50%", time: "01h : 15m", sortTime: 1, urgency: "today", stock: 2, emoji: "🍞", bg: "#fffbeb", color: "#F59E0B" },
    { id: 3, name: "Organic Whole Milk (1/2 Gal)", store: "Trader Joe's", cat: "Dairy & Eggs", loc: "New York, NY", price: 2.25, oldPrice: 4.50, discount: "50%", time: "08h : 45m", sortTime: 8, urgency: "today", stock: 12, emoji: "🥛", bg: "#f0fdf4", color: "#6ee7b7" },
    { id: 4, name: "Grass-Fed Ground Beef (1lb)", store: "Safeway", cat: "Meat & Seafood", loc: "Chicago, IL", price: 4.49, oldPrice: 8.99, discount: "50%", time: "02h : 10m", sortTime: 2, urgency: "today", stock: 4, emoji: "🥩", bg: "#faf5ff", color: "#fca5a5" },
    { id: 5, name: "Fresh Avocados (3-pack)", store: "Whole Foods Market", cat: "Produce", loc: "Los Angeles, CA", price: 3.50, oldPrice: 7.00, discount: "50%", time: "14h : 30m", sortTime: 14, urgency: "tomorrow", stock: 8, emoji: "🥑", bg: "#f0fdf4", color: "#10B981" },
    { id: 6, name: "Free-Range Brown Eggs", store: "Trader Joe's", cat: "Dairy & Eggs", loc: "Los Angeles, CA", price: 2.99, oldPrice: 5.99, discount: "50%", time: "22h : 15m", sortTime: 22, urgency: "tomorrow", stock: 15, emoji: "🥚", bg: "#fffbeb", color: "#F59E0B" },
    { id: 7, name: "Sourdough Baguette", store: "LA Bakery", cat: "Bakery", loc: "Los Angeles, CA", price: 1.50, oldPrice: 3.00, discount: "50%", time: "03h : 00m", sortTime: 3, urgency: "today", stock: 6, emoji: "🥖", bg: "#fffbeb", color: "#F59E0B" },
    { id: 8, name: "Wild Caught Salmon (0.5lb)", store: "Safeway", cat: "Meat & Seafood", loc: "New York, NY", price: 5.99, oldPrice: 11.99, discount: "50%", time: "18h : 00m", sortTime: 18, urgency: "tomorrow", stock: 3, emoji: "🐟", bg: "#e0f2fe", color: "#0284c7" }
];

function toggleAllCategories(allCheckbox) {
    const catCheckboxes = document.querySelectorAll('.cat-filter');
    catCheckboxes.forEach(cb => cb.checked = false);
    if (!allCheckbox.checked) {
        allCheckbox.checked = true;
    }
    applyFilters();
}

function applyFilters() {
    const location = document.getElementById("filter-location").value;
    const search = document.getElementById("search-input").value.toLowerCase();
    const sort = document.getElementById("sort-filter").value;

    const urgencyBoxes = Array.from(document.querySelectorAll('.urg-filter')).filter(cb => cb.checked).map(cb => cb.value);
    const allCatChecked = document.getElementById("cat-all").checked;
    const catBoxes = Array.from(document.querySelectorAll('.cat-filter')).filter(cb => cb.checked).map(cb => cb.value);

    if (catBoxes.length > 0 && allCatChecked) {
        document.getElementById("cat-all").checked = false;
    } else if (catBoxes.length === 0 && !allCatChecked) {
        document.getElementById("cat-all").checked = true;
    }

    let filtered = dealsData.filter(deal => {
        if (location !== "All" && deal.loc !== location) return false;
        if (search && !deal.name.toLowerCase().includes(search) && !deal.store.toLowerCase().includes(search)) return false;
        if (!document.getElementById("cat-all").checked && !catBoxes.includes(deal.cat)) return false;
        if (urgencyBoxes.length > 0 && !urgencyBoxes.includes(deal.urgency)) return false;
        return true;
    });

    if (sort === "price-low") {
        filtered.sort((a, b) => a.price - b.price);
    } else {
        filtered.sort((a, b) => a.sortTime - b.sortTime);
    }

    renderDeals(filtered);
}

function renderDeals(deals) {
    const container = document.getElementById("deals-container");
    const countText = document.getElementById("deal-count");

    countText.innerText = `Found ${deals.length} deals matching your criteria.`;
    container.innerHTML = "";

    if (deals.length === 0) {
        container.innerHTML = `<div class="empty-state" style="grid-column: 1 / -1; text-align: center; padding: 40px;"><h3>No deals found</h3><p>Try adjusting your filters or location.</p></div>`;
        return;
    }

    deals.forEach(deal => {
        const visualContent = deal.img
            ? `<img src="${deal.img}" alt="${deal.name}">`
            : deal.emoji;

        const card = `
            <div class="deal-card">
                <div class="deal-img-box" style="background: ${deal.bg}; color: ${deal.color};">
                    <span class="badge-red">${deal.discount} OFF</span>
                    <span class="badge-time">⏱️ ${deal.time}</span>
                    ${visualContent}
                </div>
                <div class="deal-info">
                    <span class="tag" style="color: ${deal.color};">${deal.cat}</span>
                    <h4>${deal.name}</h4>
                    <p>🏪 ${deal.store}</p>
                    <div class="price-row">
                        <div><span class="price-main">$${deal.price.toFixed(2)}</span><span class="price-strike">$${deal.oldPrice.toFixed(2)}</span></div>
                        <span class="stock-left">${deal.stock} items left</span>
                    </div>
                    <button class="btn btn-green w-100" onclick="addToCart('${deal.name.replace(/'/g, "\\'")}', ${deal.price})">➕ Reserve Deal</button>
                </div>
            </div>
        `;
        container.innerHTML += card;
    });
}

// --- Cart System ---
let cart = [];

function addToCart(itemName, itemPrice) {
    cart.push({ name: itemName, price: itemPrice });
    updateCartCounter();
    showToast(`🛒 Added <strong>${itemName}</strong> to your reservations!`);
    renderCart();
}

function removeFromCart(index) {
    const removedItem = cart.splice(index, 1)[0];
    updateCartCounter();
    renderCart();
    showToast(`❌ Removed <strong>${removedItem.name}</strong>.`);
}

function updateCartCounter() {
    const counterElement = document.getElementById("cart-counter");
    counterElement.innerText = cart.length;
    counterElement.style.display = cart.length > 0 ? "block" : "none";
}

function toggleCart() {
    const modal = document.getElementById("cart-modal");
    const overlay = document.getElementById("cart-overlay");

    if (modal.classList.contains("open")) {
        modal.classList.remove("open");
        overlay.style.display = "none";
    } else {
        modal.classList.add("open");
        overlay.style.display = "block";
        renderCart();
    }
}

function renderCart() {
    const cartBody = document.getElementById("cart-body");
    const cartTotal = document.getElementById("cart-total-price");

    cartBody.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
        cartBody.innerHTML = "<p style='text-align:center; color:#6b7280; margin-top:20px;'>Your cart is empty.</p>";
    } else {
        cart.forEach((item, index) => {
            total += item.price;
            cartBody.innerHTML += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        <span class="cart-item-price">$${item.price.toFixed(2)}</span>
                    </div>
                    <button class="delete-btn" onclick="removeFromCart(${index})">🗑️</button>
                </div>
            `;
        });
    }

    cartTotal.innerText = `$${total.toFixed(2)}`;
}

function showToast(message) {
    const wrapper = document.getElementById("toast-wrapper");
    const toast = document.createElement("div");
    toast.className = "toast";
    toast.innerHTML = message;

    wrapper.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Initialize on load
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll('.cat-filter').forEach(cb => {
        cb.addEventListener('change', () => {
            if (cb.checked) document.getElementById("cat-all").checked = false;
        });
    });
});