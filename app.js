const CART_KEY = "angkor_cart";
let cart = JSON.parse(localStorage.getItem(CART_KEY) || "[]");

function addToCart(p){
  const item = {id:p.id, name:p.name, price:p.price};
  cart.push(item);
  localStorage.setItem(CART_KEY, JSON.stringify(cart));
  updateCount();
  alert("Added to cart!");
}

function updateCount(){
  document.getElementById("cart-count").innerText = cart.length;
}

updateCount();

function placeOrder(){
  const fd = new FormData();
  fd.append('cart', JSON.stringify(cart));

  fetch('/angkor-shop/user/place_order.php', {
    method: "POST",
    body: fd
  })
  .then(r=>r.text())
  .then(msg=>{
    alert(msg);
    cart = [];
    localStorage.setItem(CART_KEY, "[]");
    updateCount();
  });
}
