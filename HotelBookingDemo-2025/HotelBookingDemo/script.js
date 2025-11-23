let cartCount = 0;

function addToCart(roomName, price) {
  cartCount++;
  document.getElementById("cart-count").innerText =
    "Số phòng đã chọn: " + cartCount;
}
