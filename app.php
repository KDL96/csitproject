<?php
header('Content-Type: application/javascript');
?>
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
const products = [
  {
    id: 1,
    title: "Air Force",
    price: 119,
    desc: "Classic street-ready comfort with premium cushioning.",
    bg: "linear-gradient(135deg,#232323,#111111)",
    colors: [
      { code: "black", img: "./img/air.png" },
      { code: "darkblue", img: "./img/air2.png" },
    ],
  },
  {
    id: 2,
    title: "Air Jordan",
    price: 149,
    desc: "Bold hoops heritage with responsive support.",
    bg: "linear-gradient(135deg,#2a1f5c,#3e2a8a)",
    colors: [
      { code: "lightgray", img: "./img/jordan.png" },
      { code: "green", img: "./img/jordan2.png" },
    ],
  },
  {
    id: 3,
    title: "Blazer",
    price: 109,
    desc: "Retro basketball style built for everyday wear.",
    bg: "linear-gradient(135deg,#004d40,#00695c)",
    colors: [
      { code: "lightgray", img: "./img/blazer.png" },
      { code: "green", img: "./img/blazer2.png" },
    ],
  },
  {
    id: 4,
    title: "Crater",
    price: 129,
    desc: "Eco-friendly cushioning with a modern edge.",
    bg: "linear-gradient(135deg,#371b58,#7c3a97)",
    colors: [
      { code: "black", img: "./img/crater.png" },
      { code: "lightgray", img: "./img/crater2.png" },
    ],
  },
  {
    id: 5,
    title: "Hippie",
    price: 99,
    desc: "Summer-ready comfort with a relaxed fit.",
    bg: "linear-gradient(135deg,#8d6e63,#b18661)",
    colors: [
      { code: "gray", img: "./img/hippie.png" },
      { code: "black", img: "./img/hippie2.png" },
    ],
  },
  {
    id: 6,
    title: "Sky Runner",
    price: 139,
    desc: "Lightweight speed shoes made for fast city miles.",
    bg: "linear-gradient(135deg,#6c8cff,#2233aa)",
    colors: [
      { code: "lightblue", img: "./img/air2.png" },
      { code: "navy", img: "./img/jordan2.png" },
    ],
  },
  {
    id: 7,
    title: "Lunar Trail",
    price: 159,
    desc: "Trail-ready grip and cushioning for rugged routes.",
    bg: "linear-gradient(135deg,#333333,#000000)",
    colors: [
      { code: "darkgray", img: "./img/crater2.png" },
      { code: "ivory", img: "./img/hippie2.png" },
    ],
  },
];
const sizes = ["40", "41", "42", "43", "44", "45"];
const wrapper = $(".sliderWrapper");
const navBottom = $(".navBottom");
const currentProductImg = $(".productImg");
const currentProductTitle = $(".productTitle");
const currentProductPrice = $(".productPrice");
const currentProductDesc = $(".productDesc");
const colorRow = $(".colors");
const sizeRow = $(".sizes");
const payment = $(".payment");
const closeButton = $(".close");
const productButton = $(".productButton");
let chosenProduct = products[0];
const keyAction = (fn) => (e) => {
  if (["Enter", " "].includes(e.key)) {
    e.preventDefault();
    fn(e);
  }
};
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
        <div class="sliderBg" style="background:${product.bg};"></div>
        <h1 class="sliderTitle">${product.title.toUpperCase()}<br />NEW<br />SEASON</h1>
        <h2 class="sliderPrice">$${product.price}</h2>
        <a href="#product"><button class="buyButton">BUY NOW!</button></a>
      </div>`
    )
    .join("");
  wrapper.style.width = `${products.length * 100}vw`;
};
const renderOptions = () => {
  colorRow.innerHTML = chosenProduct.colors
    .map(
      (color, index) => `<div class="color" role="button" tabindex="0" aria-label="${color.code}" data-index="${index}" style="background:${color.code};"></div>`
    )
    .join("");
  sizeRow.innerHTML = sizes.map((size) => `<div class="size" role="button" tabindex="0">${size}</div>`).join("");
};
const updateProduct = (product) => {
  chosenProduct = product;
  wrapper.style.transform = `translateX(${-100 * products.indexOf(product)}vw)`;
  currentProductImg.src = product.colors[0].img;
  currentProductTitle.textContent = product.title;
  currentProductPrice.textContent = `$${product.price}`;
  currentProductDesc.textContent = product.desc;
  setActiveMenu(products.indexOf(product));
  renderOptions();
};
const selectColor = (index) => {
  if (!chosenProduct.colors[index]) return;
  currentProductImg.src = chosenProduct.colors[index].img;
  $$(".color", colorRow).forEach((color, idx) => color.classList.toggle("selected", idx === index));
};
const selectSize = (element) => {
  $$(".size", sizeRow).forEach((size) => size.classList.remove("selected"));
  element.classList.add("selected");
};
const openPayment = () => {
  const token = localStorage.getItem("accessToken");
  if (!token) {
    if (confirm("Please sign in to continue with checkout. Go to login page?")) {
      window.location.href = "hello.html";
    }
    return;
  }
  payment.hidden = false;
  payment.style.display = "flex";
  document.body.style.overflow = "hidden";
  const firstInput = payment.querySelector("input");
  firstInput?.focus();
};
const closePayment = () => {
  payment.hidden = true;
  payment.style.display = "none";
  document.body.style.overflow = "";
};
const initEvents = () => {
  navBottom.addEventListener("click", (event) => {
    const item = event.target.closest(".menuItem");
    if (item) updateProduct(products[item.dataset.index]);
  });
  navBottom.addEventListener("keypress", (event) => {
    const item = event.target.closest(".menuItem");
    if (item) keyAction(() => updateProduct(products[item.dataset.index]))(event);
  });
  colorRow.addEventListener("click", (event) => {
    const color = event.target.closest(".color");
    if (color) selectColor(+color.dataset.index);
  });
  colorRow.addEventListener("keypress", (event) => {
    const color = event.target.closest(".color");
    if (color) keyAction(() => selectColor(+color.dataset.index))(event);
  });
  sizeRow.addEventListener("click", (event) => {
    const size = event.target.closest(".size");
    if (size) selectSize(size);
  });
  sizeRow.addEventListener("keypress", (event) => {
    const size = event.target.closest(".size");
    if (size) keyAction(() => selectSize(size))(event);
  });
  productButton?.addEventListener("click", openPayment);
  closeButton?.addEventListener("click", closePayment);
  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !payment.hidden) closePayment();
  });
};
const init = () => {
  renderMenu();
  renderSlider();
  updateProduct(products[0]);
  initEvents();
};
init();

