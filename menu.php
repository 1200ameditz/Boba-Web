<?php

require_once "db.php";

/* =====================================================
================ SEARCH & CATEGORY =====================
===================================================== */

$search =
trim($_GET["search"] ?? "");

$category =
trim($_GET["category"] ?? "");

$allowedCategories = [

    "Veg",
    "Non Veg",
    "Boba",
    "Coffee",
    "Dessert",
    "Cold Drinks"

];

$categoryIcons = [

    "Veg" => "fa-leaf",
    "Non Veg" => "fa-drumstick-bite",
    "Boba" => "fa-glass-water",
    "Coffee" => "fa-mug-hot",
    "Dessert" => "fa-ice-cream",
    "Cold Drinks" => "fa-wine-glass"

];

/* =====================================================
================ VALIDATE CATEGORY =====================
===================================================== */

if(
    $category !== "" &&
    !in_array($category,$allowedCategories,true)
){

    $category = "";

}

/* =====================================================
================ QUERY ================================
===================================================== */

$query =
"SELECT * FROM menu_items WHERE 1";

$params = [];
$types = "";

/* SEARCH */

if($search !== ""){

    $query .=
    " AND name LIKE ?";

    $params[] =
    "%" . $search . "%";

    $types .= "s";

}

/* CATEGORY */

if($category !== ""){

    $query .=
    " AND category = ?";

    $params[] =
    $category;

    $types .= "s";

}

$query .=
" ORDER BY id DESC";

/* =====================================================
================ PREPARE ===============================
===================================================== */

$stmt =
mysqli_prepare($conn,$query);

/* BIND */

if(!empty($params)){

    mysqli_stmt_bind_param(
        $stmt,
        $types,
        ...$params
    );

}

/* EXECUTE */

mysqli_stmt_execute($stmt);

$result =
mysqli_stmt_get_result($stmt);

$totalItems =
mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Hungroo Cafe | Premium Menu

</title>

<!-- CSS -->

<link
rel="stylesheet"
href="Style.css">

<!-- FONT -->

<link
rel="preconnect"
href="https://fonts.googleapis.com">

<link
rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<!-- FONT AWESOME -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- =====================================================
================ NAVBAR ================================
===================================================== -->

<?php include "Navbar.php"; ?>

<!-- =====================================================
================ MAIN ==================================
===================================================== -->

<main class="menu-page">

<!-- =====================================================
================ HERO ==================================
===================================================== -->

<section class="menu-hero">

    <div class="hero-glow"></div>

    <!-- LEFT -->

    <div class="menu-hero-content">

        <span class="menu-badge">

            Hungroo Café Specials

        </span>

        <h1>

            Taste The <br>
            Premium Experience

        </h1>

        <p>

            Explore handcrafted burgers,
            refreshing coffee, bubble tea,
            desserts and café specials
            made fresh every day.

        </p>

        <!-- BUTTONS -->

        <div class="hero-buttons">

            <a
                href="#menu-grid"
                class="hero-btn">

                <i class="fa-solid fa-utensils"></i>

                Explore Menu

            </a>

            <a
                href="cart.php"
                class="hero-btn-outline">

                <i class="fa-solid fa-cart-shopping"></i>

                View Cart

            </a>

        </div>

        <!-- STATS -->

        <div class="menu-hero-stats">

            <div class="hero-stat-box">

                <h3>

                    <?php echo $totalItems; ?>+

                </h3>

                <span>

                    Fresh Dishes

                </span>

            </div>

            <div class="hero-stat-box">

                <h3>

                    4.9★

                </h3>

                <span>

                    Customer Rating

                </span>

            </div>

            <div class="hero-stat-box">

                <h3>

                    15 Min

                </h3>

                <span>

                    Fast Delivery

                </span>

            </div>

        </div>

    </div>

    <!-- RIGHT -->

    <div class="menu-hero-image">

        <img
            src="resturant.png"
            alt="Hungroo Cafe">

        <!-- FLOAT CARD -->

        <div class="floating-card">

            <i class="fa-solid fa-star"></i>

            <div>

                <h4>

                    Premium Taste

                </h4>

                <p>

                    Loved By Foodies

                </p>

            </div>

        </div>

    </div>

</section>

<!-- =====================================================
================ WRAPPER ===============================
===================================================== -->

<section class="menu-wrapper">

    <!-- =====================================================
    ================= SIDEBAR =============================
    ===================================================== -->

    <aside class="menu-sidebar">

        <!-- SEARCH -->

        <form
            method="GET"
            action="menu.php"
            class="menu-search-box">

            <?php if($category !== ""){ ?>

                <input
                    type="hidden"
                    name="category"
                    value="<?php echo htmlspecialchars($category); ?>">

            <?php } ?>

            <label>

                Search Menu

            </label>

            <div class="menu-search-input">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"

                    placeholder="Burger, Coffee..."

                    value="<?php echo htmlspecialchars($search); ?>">

            </div>

            <button type="submit">

                Search Food

            </button>

        </form>

        <!-- CATEGORY -->

        <div class="menu-categories">

            <div class="sidebar-title">

                <span>

                    Categories

                </span>

                <h2>

                    Browse Food

                </h2>

            </div>

            <!-- SCROLL -->

            <div class="category-scroll">

                <!-- ALL -->

                <a
                    href="menu.php"

                    class="<?php echo $category === "" ? "active" : ""; ?>">

                    <i class="fa-solid fa-border-all"></i>

                    All Items

                </a>

                <!-- LOOP -->

                <?php foreach($allowedCategories as $cat){ ?>

                    <a
                        href="menu.php?category=<?php echo urlencode($cat); ?>"

                        class="<?php echo $category === $cat ? "active" : ""; ?>">

                        <i class="fa-solid <?php echo $categoryIcons[$cat]; ?>"></i>

                        <?php echo htmlspecialchars($cat); ?>

                    </a>

                <?php } ?>

            </div>

        </div>

    </aside>

    <!-- =====================================================
    ================= CONTENT ===============================
    ===================================================== -->

    <section class="menu-content-area">

        <!-- TOPBAR -->

        <div class="menu-topbar">

            <div>

                <span class="menu-small-title">

                    Fresh Picks

                </span>

                <h2>

                    <?php

                    echo $category !== ""
                    ? htmlspecialchars($category)
                    : "All Menu Items";

                    ?>

                </h2>

            </div>

            <div class="menu-result">

                <i class="fa-solid fa-bowl-food"></i>

                <p>

                    <?php echo $totalItems; ?>

                    Items Available

                </p>

            </div>

        </div>

        <!-- GRID -->

        <div
            class="menu-grid"
            id="menu-grid">

            <!-- EMPTY -->

            <?php if($totalItems === 0){ ?>

                <div class="empty-menu">

                    <i class="fa-solid fa-utensils"></i>

                    <h2>

                        No Items Found

                    </h2>

                    <p>

                        Try another category or search.

                    </p>

                </div>

            <?php } ?>

            <!-- LOOP -->

            <?php while($row = mysqli_fetch_assoc($result)){ ?>

                <article class="food-card">

                    <!-- IMAGE -->

                    <div class="food-image">

                        <div class="food-bg-shape"></div>

                        <img

                            src="images/<?php echo htmlspecialchars($row["image"]); ?>"

                            alt="<?php echo htmlspecialchars($row["name"]); ?>"

                            loading="lazy"

                            onerror="this.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=900&auto=format&fit=crop'">

                        <!-- CATEGORY -->

                        <span class="food-tag">

                            <i class="fa-solid <?php echo $categoryIcons[$row["category"]] ?? "fa-utensils"; ?>"></i>

                            <?php echo htmlspecialchars($row["category"]); ?>

                        </span>

                    </div>

                    <!-- CONTENT -->

                    <div class="food-content">

                        <!-- TOP -->

                        <div class="food-top">

                            <h3>

                                <?php echo htmlspecialchars($row["name"]); ?>

                            </h3>

                            <span>

                                ₹<?php echo htmlspecialchars($row["price"]); ?>

                            </span>

                        </div>

                        <!-- DESC -->

                        <p>

                            <?php echo htmlspecialchars($row["description"]); ?>

                        </p>

                        <!-- META -->

                        <div class="food-meta">

                            <span>

                                <i class="fa-solid fa-star"></i>

                                4.8 Rating

                            </span>

                            <span>

                                <i class="fa-solid fa-clock"></i>

                                15 Min

                            </span>

                        </div>

                        <!-- CART -->

                        <div
                            class="menu-cart-box"

                            data-name="<?php echo htmlspecialchars($row["name"]); ?>"

                            data-price="<?php echo htmlspecialchars($row["price"]); ?>"

                            data-image="images/<?php echo htmlspecialchars($row["image"]); ?>">

                        </div>

                    </div>

                </article>

            <?php } ?>

        </div>

    </section>

</section>

</main>

<!-- =====================================================
================ FOOTER ================================
===================================================== -->

<?php include "footer.php"; ?>

<!-- =====================================================
================ TOP BUTTON ============================
===================================================== -->

<button
id="topBtn"
type="button">

    <i class="fa-solid fa-arrow-up"></i>

</button>

<!-- =====================================================
================ JS ====================================
===================================================== -->

<script>

/* =====================================================
================ CART SYSTEM ==========================
===================================================== */

let cart =
JSON.parse(
localStorage.getItem("hungroo-cart")
) || [];

/* SAVE */

function saveCart(){

    localStorage.setItem(
        "hungroo-cart",
        JSON.stringify(cart)
    );

}

/* UPDATE COUNT */

function updateCartCount(){

    const countEl =
    document.getElementById("cart-count");

    if(!countEl) return;

    let total = 0;

    cart.forEach(item => {

        total += item.qty;

    });

    countEl.textContent = total;

}

/* =====================================================
================ BUTTONS ==============================
===================================================== */

function renderCartButtons(){

    document
    .querySelectorAll(".menu-cart-box")
    .forEach(box => {

        const name =
        box.dataset.name;

        const existing =
        cart.find(
        item => item.name === name
        );

        /* EXISTS */

        if(existing){

            box.innerHTML = `

            <div class="qty-wrapper">

                <button
                    class="qty-btn minus">

                    -

                </button>

                <span>

                    ${existing.qty}

                </span>

                <button
                    class="qty-btn plus">

                    +

                </button>

            </div>

            `;

            /* PLUS */

            box
            .querySelector(".plus")
            .onclick = () => {

                existing.qty++;

                saveCart();

                renderCartButtons();

                updateCartCount();

            };

            /* MINUS */

            box
            .querySelector(".minus")
            .onclick = () => {

                existing.qty--;

                if(existing.qty <= 0){

                    cart =
                    cart.filter(
                    item => item.name !== name
                    );

                }

                saveCart();

                renderCartButtons();

                updateCartCount();

            };

        } else {

            box.innerHTML = `

            <button class="food-btn">

                <i class="fa-solid fa-cart-shopping"></i>

                Add To Cart

            </button>

            `;

            box
            .querySelector(".food-btn")
            .onclick = () => {

                cart.push({

                    name:
                    box.dataset.name,

                    price:
                    parseInt(
                    box.dataset.price
                    ),

                    image:
                    box.dataset.image,

                    qty:1

                });

                saveCart();

                renderCartButtons();

                updateCartCount();

            };

        }

    });

}

/* =====================================================
================ TOP BUTTON ===========================
===================================================== */

const topButton =
document.getElementById("topBtn");

/* SHOW */

window.addEventListener(
"scroll",
()=>{

    topButton.classList.toggle(
    "show",

    document.documentElement.scrollTop > 300
    );

});

/* CLICK */

topButton.addEventListener(
"click",
()=>{

    window.scrollTo({

        top:0,

        behavior:"smooth"

    });

});

/* INIT */

renderCartButtons();

updateCartCount();

</script>

</body>
</html>