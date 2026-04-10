const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const keyAction = (fn) => (e) => {
    if (["Enter", " "].includes(e.key)) {
        e.preventDefault();
        fn(e);
    }
};
const cart = JSON.parse(localStorage.getItem("showshopCart") || "[]");
const sizes = ["40", "41", "42", "43", "44", "45"];
const wrapper = $(".sliderWrapper");
const navBottom = $(".navBottom");
const currentProductImg = $(".productImg");
const currentProductTitle = $(".productTitle");
const currentProductPrice = $(".productPrice");
const currentProductDesc = $(".productDesc");
const colorRow = $(".colors");
const sizeRow = $(".sizes");
const thumbnailRow = $(".thumbnails");
const addToCartBtn = $("#addToCartBtn");
const buyNowBtn = $("#buyNowBtn");
const openCartBtn = $("#openCartBtn");
const cartPanel = $(".cartPanel");
const closeCartBtn = $(".closeCart");
const cartItemsContainer = $(".cartItems");
const cartTotal = $(".cartTotal");
const checkoutCart = $("#checkoutCart");
const aboutBtn = $("#aboutBtn");
const aboutPanel = $(".aboutPanel");
const closeAboutBtn = $(".closeAbout");
let chosenProduct = products[0];
let selectedColorIndex = 0;
let selectedSize = sizes[0];
const saveCart = () => localStorage.setItem("showshopCart", JSON.stringify(cart));
const formatMoney = (value) => `$${value.toFixed(2)}`;
const setActiveMenu = (index) => {
    $$(".menuItem", navBottom).forEach((item, idx) => item.classList.toggle("active", idx === index));
};
const renderMenu = () => {
    navBottom.innerHTML = products
        .map((product, index) => `<h3 class="menuItem" tabindex="0" data-index="${index}">${product.title}</h3>`)
        .join("");
};
const renderSlider = () => {
    wrapper.innerHTML = products
        .map(
            (product) => `
      <div class="sliderItem" role="listitem">
        <img src="${product.colors[0].img}" alt="${product.title}" class="sliderImg" loading="lazy" />
        <div class="sliderBg" style="background:linear-gradient(180deg,rgba(0,0,0,0.4),rgba(0,0,0,0.4)),${product.colors[0].img.includes('air2') ? 'rgba(34,51,170,0.7)' : 'rgba(0,0,0,0.25)'}"></div>
        <h1 class="sliderTitle">${product.title.toUpperCase()}<br />NEW<br />SEASON</h1>
        <h2 class="sliderPrice">$${product.price}</h2>
        <a href="#product"><button class="buyButton">BUY NOW!</button></a>
      </div>`
        )
        .join("");
    wrapper.style.width = `${products.length * 100}vw`;
};
const renderProductOptions = () => {
    colorRow.innerHTML = chosenProduct.colors
        .map(
            (color, index) => `<div class="color${index === selectedColorIndex ? ' selected' : ''}" role="button" tabindex="0" aria-label="${color.code}" data-index="${index}" style="background:${color.code};"></div>`
        )
        .join("");
    sizeRow.innerHTML = sizes
        .map((size) => `<div class="size${size === selectedSize ? ' selected' : ''}" role="button" tabindex="0">${size}</div>`)
        .join("");
    thumbnailRow.innerHTML = chosenProduct.images
        .map((img, index) => `<img class="thumb" src="${img}" alt="${chosenProduct.title} view ${index + 1}" data-index="${index}" />`)
        .join("");
};
const updateProduct = (product, colorIndex = 0) => {
    chosenProduct = product;
    selectedColorIndex = colorIndex;
    selectedSize = sizes[0];
    wrapper.style.transform = `translateX(${-100 * products.indexOf(product)}vw)`;
    currentProductImg.src = product.colors[colorIndex].img;
    currentProductTitle.textContent = product.title;
    currentProductPrice.textContent = formatMoney(product.price);
    currentProductDesc.textContent = product.desc;
    setActiveMenu(products.indexOf(product));
    renderProductOptions();
};
const openCart = () => cartPanel.classList.add("open");
const closeCart = () => cartPanel.classList.remove("open");
const openAbout = () => aboutPanel.classList.add("open");
const closeAbout = () => aboutPanel.classList.remove("open");
const updateCartTotals = () => {
    const total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    cartTotal.textContent = formatMoney(total);
};
const renderCart = () => {
    if (!cart.length) {
        cartItemsContainer.innerHTML = `<div class="emptyCart">Your cart is empty.</div>`;
        updateCartTotals();
        return;
    }
    cartItemsContainer.innerHTML = cart
        .map(
            (item, index) => `
      <div class="cartItem">
        <img src="${item.image}" alt="${item.title}" />
        <div class="cartItemDetails">
          <strong>${item.title}</strong>
          <p>${item.size} • ${item.color}</p>
          <p>${formatMoney(item.price)} x ${item.quantity}</p>
          <div class="cartQuantity">
            <button data-action="decrease" data-index="${index}">-</button>
            <span>${item.quantity}</span>
            <button data-action="increase" data-index="${index}">+</button>
          </div>
          <button class="cartRemove" data-action="remove" data-index="${index}">Remove</button>
        </div>
      </div>`
        )
        .join("");
    updateCartTotals();
};
const addOrUpdateCartItem = (item) => {
    const existing = cart.find((cartItem) => cartItem.productId === item.productId && cartItem.size === item.size && cartItem.color === item.color);
    if (existing) {
        existing.quantity += item.quantity;
    } else {
        cart.push(item);
    }
    saveCart();
    renderCart();
};
const addToCart = () => {
    const color = chosenProduct.colors[selectedColorIndex];
    addOrUpdateCartItem({
        productId: chosenProduct.id,
        title: chosenProduct.title,
        price: chosenProduct.price,
        size: selectedSize,
        color: color.code,
        image: color.img,
        quantity: 1,
    });
    openCart();
};
const handleCartAction = (event) => {
    const button = event.target.closest("button[data-action]");
    if (!button) return;
    const idx = Number(button.dataset.index);
    const action = button.dataset.action;
    if (action === "remove") {
        cart.splice(idx, 1);
    } else if (action === "increase") {
        cart[idx].quantity += 1;
    } else if (action === "decrease") {
        cart[idx].quantity = Math.max(1, cart[idx].quantity - 1);
    }
    saveCart();
    renderCart();
};
const checkout = () => {
    if (!cart.length) {
        alert("Your cart is empty.");
        return;
    }
    if (!localStorage.getItem("accessToken")) {
        if (confirm("Sign in first to checkout?")) {
            window.location.href = "hello.html";
        }
        return;
    }
    alert(`Checkout ready! Total: ${cartTotal.textContent}`);
    cart.length = 0;
    saveCart();
    renderCart();
};
const initEvents = () => {
    navBottom.addEventListener("click", (event) => {
        const item = event.target.closest(".menuItem");
        if (item) updateProduct(products[Number(item.dataset.index)]);
    });
    navBottom.addEventListener("keypress", (event) => {
        const item = event.target.closest(".menuItem");
        if (item) keyAction(() => updateProduct(products[Number(item.dataset.index)]))(event);
    });
    colorRow.addEventListener("click", (event) => {
        const color = event.target.closest(".color");
        if (color) {
            selectedColorIndex = Number(color.dataset.index);
            currentProductImg.src = chosenProduct.colors[selectedColorIndex].img;
            renderProductOptions();
        }
    });
    colorRow.addEventListener("keypress", (event) => {
        const color = event.target.closest(".color");
        if (color) keyAction(() => {
            selectedColorIndex = Number(color.dataset.index);
            currentProductImg.src = chosenProduct.colors[selectedColorIndex].img;
            renderProductOptions();
        })(event);
    });
    sizeRow.addEventListener("click", (event) => {
        const size = event.target.closest(".size");
        if (size) {
            selectedSize = size.textContent;
            renderProductOptions();
        }
    });
    sizeRow.addEventListener("keypress", (event) => {
        const size = event.target.closest(".size");
        if (size) keyAction(() => {
            selectedSize = size.textContent;
            renderProductOptions();
        })(event);
    });
    thumbnailRow.addEventListener("click", (event) => {
        const thumb = event.target.closest(".thumb");
        if (thumb) currentProductImg.src = thumb.src;
    });
    addToCartBtn.addEventListener("click", addToCart);
    buyNowBtn.addEventListener("click", () => {
        openCart();
    });
    openCartBtn.addEventListener("click", openCart);
    closeCartBtn.addEventListener("click", closeCart);
    cartItemsContainer.addEventListener("click", handleCartAction);
    checkoutCart.addEventListener("click", checkout);
    aboutBtn.addEventListener("click", openAbout);
    closeAboutBtn.addEventListener("click", closeAbout);
    window.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeCart();
            closeAbout();
        }
    });
};
const init = () => {
    renderMenu();
    renderSlider();
    updateProduct(products[0]);
    renderCart();
    initEvents();
};
init();
