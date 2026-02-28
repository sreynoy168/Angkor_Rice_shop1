// Simple in-memory cart using localStorage
const CART_KEY = 'angkor_cart_v1';
let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
updateCartCount();


function addToCart(name, price){
cart.push({name, price});
localStorage.setItem(CART_KEY, JSON.stringify(cart));
updateCartCount();
alert(name + ' added to cart');
}


function updateCartCount(){
document.getElementById('cart-count') && (document.getElementById('cart-count').innerText = cart.length);
}


function openCart(){
if(cart.length === 0){ alert('Your cart is empty'); return; }
let text = 'Your cart:\n\n';
let total = 0;
cart.forEach((it, i)=>{ text += `${i+1}. ${it.name} - $${it.price}\n`; total += Number(it.price); });
text += `\nTotal: $${total}`;
alert(text);
}