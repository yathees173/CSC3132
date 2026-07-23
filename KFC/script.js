// Cart state
let cart = [];
let total = 0;

// Add item
function addToCart(name, price) {
  const existing = cart.find((i) => i.name === name);
  if (existing) {
    existing.qty += 1;
  } else {
    cart.push({ name, price, qty: 1 });
  }
  total += price;
  renderCart();
  toggleCart(true);
}

// Render cart
function renderCart() {
  const list = document.getElementById("cartItems");
  const totalEl = document.getElementById("cartTotal");
  list.innerHTML = "";

  cart.forEach((item, idx) => {
    const li = document.createElement("li");
    li.className = "cart-item";

    const name = document.createElement("span");
    name.className = "name";
    name.textContent = `${item.name} × ${item.qty}`;

    const price = document.createElement("span");
    price.className = "price";
    price.textContent = `$${(item.price * item.qty).toFixed(2)}`;

    const controls = document.createElement("div");
    controls.style.display = "flex";
    controls.style.gap = "6px";

    const minus = document.createElement("button");
    minus.className = "chip";
    minus.textContent = "–";
    minus.onclick = () => {
      item.qty -= 1;
      total -= item.price;
      if (item.qty <= 0) cart.splice(idx, 1);
      renderCart();
    };

    const plus = document.createElement("button");
    plus.className = "chip";
    plus.textContent = "+";
    plus.onclick = () => {
      item.qty += 1;
      total += item.price;
      renderCart();
    };

    const remove = document.createElement("button");
    remove.className = "chip";
    remove.textContent = "Remove";
    remove.onclick = () => {
      total -= item.price * item.qty;
      cart.splice(idx, 1);
      renderCart();
    };

    controls.append(minus, plus, remove);
    li.append(name, price, controls);
    list.appendChild(li);
  });

  totalEl.textContent = `$${total.toFixed(2)}`;
}

// Toggle cart drawer
function toggleCart(open) {
  const drawer = document.getElementById("cartDrawer");
  drawer.classList.toggle("open", !!open);
}

// Clear cart
function clearCart() {
  cart = [];
  total = 0;
  renderCart();
}

// Checkout (demo)
function checkout() {
  if (!cart.length) {
    alert("Your cart is empty.");
    return;
  }
  alert(`Thank you! Your total is $${total.toFixed(2)}.\n(This is a demo checkout.)`);
  clearCart();
  toggleCart(false);
}

// Smooth scroll
function scrollToSection(id) {
  const el = document.getElementById(id);
  if (el) el.scrollIntoView({ behavior: "smooth", block: "start" });
}

// Topbar demo actions
document.getElementById("startOrderBtn")?.addEventListener("click", () => scrollToSection("menu"));
document.getElementById("deliveryBtn")?.addEventListener("click", () => alert("Set to delivery (demo)"));
document.getElementById("pickupBtn")?.addEventListener("click", () => alert("Set to pickup (demo)"));
document.getElementById("signInBtn")?.addEventListener("click", () => alert("Sign in (demo)"));