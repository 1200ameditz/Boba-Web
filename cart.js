const DELIVERY_FEE = 40;
const GST_FEE = 20;

let cart = loadCart();

function loadCart() {
    try {
        const savedCart = JSON.parse(localStorage.getItem("cart")) || [];

        return savedCart
            .filter((item) => item && item.name && Number(item.price) > 0)
            .map((item) => ({
                name: String(item.name),
                price: Number(item.price),
                image: String(item.image || ""),
                quantity: Math.max(1, Number(item.quantity) || 1),
            }));
    } catch (error) {
        return [];
    }
}

function saveCart() {
    localStorage.setItem("cart", JSON.stringify(cart));
}

function findCartItemIndex(name) {
    return cart.findIndex((item) => item.name === name);
}

function openCart() {
    document.getElementById("cartSidebar")?.classList.add("active");
    document.getElementById("overlay")?.classList.add("show");
}

function closeCart() {
    document.getElementById("cartSidebar")?.classList.remove("active");
    document.getElementById("overlay")?.classList.remove("show");
}

function addToCart(button) {
    const name = button.dataset.name;
    const price = Number(button.dataset.price);
    const image = button.dataset.image;

    if (!name || !price) {
        return;
    }

    const existingItem = cart.find((item) => item.name === name);

    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ name, price, image, quantity: 1 });
    }

    updateCart();
    openCart();
}

function increaseQty(index) {
    if (!cart[index]) {
        return;
    }

    cart[index].quantity += 1;
    updateCart();
}

function decreaseQty(index) {
    if (!cart[index]) {
        return;
    }

    if (cart[index].quantity > 1) {
        cart[index].quantity -= 1;
    } else {
        cart.splice(index, 1);
    }

    updateCart();
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCart();
}

function updateProductQuantity(button) {
    const actionBox = button.closest(".cart-action");
    const addButton = actionBox?.querySelector(".add-cart");

    if (!addButton) {
        return;
    }

    const itemIndex = findCartItemIndex(addButton.dataset.name);

    if (itemIndex === -1) {
        return;
    }

    if (button.classList.contains("plus")) {
        cart[itemIndex].quantity += 1;
    }

    if (button.classList.contains("minus")) {
        if (cart[itemIndex].quantity > 1) {
            cart[itemIndex].quantity -= 1;
        } else {
            cart.splice(itemIndex, 1);
        }
    }

    updateCart();
}

function getCartTotals() {
    const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);
    const delivery = itemCount > 0 ? DELIVERY_FEE : 0;
    const gst = itemCount > 0 ? GST_FEE : 0;

    return {
        subtotal,
        itemCount,
        delivery,
        gst,
        grandTotal: subtotal + delivery + gst,
    };
}

function createCartItem(item, index, layout = "sidebar") {
    const itemBox = document.createElement("div");
    itemBox.className = layout === "page" ? "cart-box" : "cart-item";

    const image = document.createElement("img");
    image.src = item.image;
    image.alt = item.name;
    image.onerror = () => {
        image.src = "https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=1200&auto=format&fit=crop";
    };

    const details = document.createElement("div");
    details.className = layout === "page" ? "cart-details" : "cart-info";

    const title = document.createElement(layout === "page" ? "h2" : "h4");
    title.textContent = item.name;

    const price = document.createElement("p");
    price.innerHTML = `&#8377;${item.price}`;

    const quantityBox = document.createElement("div");
    quantityBox.className = "qty-box";

    const minusButton = document.createElement("button");
    minusButton.type = "button";
    minusButton.textContent = "-";
    minusButton.dataset.cartAction = "decrease";
    minusButton.dataset.index = index;
    minusButton.setAttribute("aria-label", `Decrease ${item.name}`);

    const quantity = document.createElement("span");
    quantity.textContent = item.quantity;

    const plusButton = document.createElement("button");
    plusButton.type = "button";
    plusButton.textContent = "+";
    plusButton.dataset.cartAction = "increase";
    plusButton.dataset.index = index;
    plusButton.setAttribute("aria-label", `Increase ${item.name}`);

    const removeButton = document.createElement("button");
    removeButton.type = "button";
    removeButton.className = "remove-item";
    removeButton.dataset.cartAction = "remove";
    removeButton.dataset.index = index;
    removeButton.setAttribute("aria-label", `Remove ${item.name}`);
    removeButton.innerHTML = '<i class="fa-solid fa-trash"></i>';

    quantityBox.append(minusButton, quantity, plusButton);
    details.append(title, price, quantityBox);
    itemBox.append(image, details, removeButton);

    return itemBox;
}

function renderSidebarCart() {
    const sidebarItems = document.getElementById("cart-items");

    if (!sidebarItems) {
        return;
    }

    sidebarItems.innerHTML = "";

    if (cart.length === 0) {
        sidebarItems.innerHTML = `
            <div class="empty-cart">
                <i class="fa-solid fa-bag-shopping"></i>
                <h3>Your cart is empty</h3>
                <a href="menu.php" class="small-link">Explore Menu</a>
            </div>
        `;
        return;
    }

    cart.forEach((item, index) => {
        sidebarItems.appendChild(createCartItem(item, index));
    });
}

function renderCartPage() {
    const cartContainer = document.getElementById("cart-container");

    if (!cartContainer) {
        return;
    }

    cartContainer.innerHTML = "";

    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="empty-cart empty-cart-page">
                <i class="fa-solid fa-cart-shopping"></i>
                <h2>Your cart is empty</h2>
                <p>Add your favourite food and drinks from the menu.</p>
                <a href="menu.php" class="btn">Explore Menu</a>
            </div>
        `;
        return;
    }

    cart.forEach((item, index) => {
        cartContainer.appendChild(createCartItem(item, index, "page"));
    });
}

function renderCheckoutList() {
    const checkoutItems = document.getElementById("checkout-items");

    if (!checkoutItems) {
        return;
    }

    checkoutItems.innerHTML = "";

    if (cart.length === 0) {
        checkoutItems.innerHTML = '<p class="muted-text">No items selected.</p>';
        return;
    }

    cart.forEach((item) => {
        const row = document.createElement("div");
        row.className = "checkout-item";

        const name = document.createElement("span");
        name.textContent = `${item.name} x ${item.quantity}`;

        const amount = document.createElement("strong");
        amount.innerHTML = `&#8377;${item.price * item.quantity}`;

        row.append(name, amount);
        checkoutItems.appendChild(row);
    });
}

function syncProductControls() {
    document.querySelectorAll(".cart-action").forEach((actionBox) => {
        const addButton = actionBox.querySelector(".add-cart");
        const quantityWrap = actionBox.querySelector(".qty-wrap");
        const quantityNumber = actionBox.querySelector(".qty-number");

        if (!addButton || !quantityWrap || !quantityNumber) {
            return;
        }

        const item = cart.find((cartItem) => cartItem.name === addButton.dataset.name);

        if (item) {
            addButton.classList.add("hidden");
            quantityWrap.classList.remove("hidden");
            quantityNumber.textContent = item.quantity;
        } else {
            addButton.classList.remove("hidden");
            quantityWrap.classList.add("hidden");
            quantityNumber.textContent = "1";
        }
    });
}

function updateTotals() {
    const totals = getCartTotals();

    const countElements = document.querySelectorAll("#cart-count");
    countElements.forEach((element) => {
        element.textContent = totals.itemCount;
    });

    setText("cart-total", totals.grandTotal);
    setText("sidebar-subtotal", totals.subtotal);
    setText("sidebar-delivery", totals.delivery);
    setText("sidebar-gst", totals.gst);
    setText("total-items", totals.itemCount);
    setText("subtotal", totals.subtotal);
    setText("delivery-fee", totals.delivery);
    setText("gst-fee", totals.gst);
    setText("grand-total", totals.grandTotal);
}

function setText(id, value) {
    const element = document.getElementById(id);

    if (element) {
        element.textContent = value;
    }
}

function updateCart() {
    saveCart();
    renderSidebarCart();
    renderCartPage();
    renderCheckoutList();
    syncProductControls();
    updateTotals();
}

function handleCheckoutSubmit(event) {
    const form = event.target;

    if (form.id !== "checkoutForm") {
        return;
    }

    event.preventDefault();

    const message = document.getElementById("order-message");

    if (cart.length === 0) {
        if (message) {
            message.textContent = "Please add at least one item before placing an order.";
            message.className = "form-message error";
        }
        return;
    }

    const orderId = `HG${Date.now().toString().slice(-6)}`;
    cart = [];
    saveCart();
    updateCart();
    form.reset();

    if (message) {
        message.textContent = `Order placed successfully. Your order ID is ${orderId}.`;
        message.className = "form-message success";
    }
}

document.addEventListener("click", (event) => {
    const addButton = event.target.closest(".add-cart");
    const openButton = event.target.closest("[data-open-cart]");
    const closeButton = event.target.closest("[data-close-cart]");
    const actionButton = event.target.closest("[data-cart-action]");
    const productQtyButton = event.target.closest(".qty-btn");

    if (addButton) {
        addToCart(addButton);
        return;
    }

    if (productQtyButton) {
        updateProductQuantity(productQtyButton);
        return;
    }

    if (openButton) {
        openCart();
        return;
    }

    if (closeButton) {
        closeCart();
        return;
    }

    if (actionButton) {
        const index = Number(actionButton.dataset.index);
        const action = actionButton.dataset.cartAction;

        if (action === "increase") {
            increaseQty(index);
        }

        if (action === "decrease") {
            decreaseQty(index);
        }

        if (action === "remove") {
            removeItem(index);
        }
    }
});

document.addEventListener("submit", handleCheckoutSubmit);
document.addEventListener("DOMContentLoaded", updateCart);

window.openCart = openCart;
window.closeCart = closeCart;
window.increaseQty = increaseQty;
window.decreaseQty = decreaseQty;
window.removeItem = removeItem;
