// Wishlist functionality for wishlist.html
const cart = JSON.parse(localStorage.getItem("cart")) || []
const wishlist = JSON.parse(localStorage.getItem("wishlist")) || []

// Update counters
function updateCounters() {
  const cartCounter = document.getElementById("cart-counter")
  const wishlistCounter = document.getElementById("wishlist-counter")

  if (cartCounter) cartCounter.textContent = cart.length
  if (wishlistCounter) wishlistCounter.textContent = wishlist.length
}

// Load wishlist items
function loadWishlistItems() {
  const wishlistContainer = document.getElementById("wishlist-items")

  if (!wishlistContainer) return

  if (wishlist.length === 0) {
    wishlistContainer.innerHTML = `
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-heart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">قائمة الأمنيات فارغة</h5>
                    <p class="text-muted">لم تقومي بإضافة أي منتجات لقائمة الأمنيات بعد</p>
                    <a href="products.html" class="btn btn-rose">تصفحي المنتجات</a>
                </div>
            </div>
        `
    return
  }

  let itemsHTML = ""

  wishlist.forEach((item, index) => {
    itemsHTML += `
            <div class="col-lg-4 col-md-6">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="${item.image}" class="card-img-top" alt="${item.name}" style="height: 250px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 m-2">
                            <button class="btn btn-sm btn-light rounded-circle" onclick="removeFromWishlist(${index})">
                                <i class="fas fa-heart text-danger"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title text-olive-800">${item.name}</h5>
                        <div class="d-flex justify-content-center align-items-center gap-2 mb-3">
                            <span class="h5 text-rose-600 mb-0">${item.price} درهم</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-rose flex-fill" onclick="addToCartFromWishlist(${index})">
                                <i class="fas fa-shopping-cart me-1"></i>
                                أضيفي للسلة
                            </button>
                            <button class="btn btn-outline-danger" onclick="removeFromWishlist(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `
  })

  wishlistContainer.innerHTML = itemsHTML
}

// Add to cart from wishlist
function addToCartFromWishlist(index) {
  const item = wishlist[index]
  if (!item) return

  const existingCartItem = cart.find((cartItem) => cartItem.id === item.id)

  if (existingCartItem) {
    existingCartItem.quantity += 1
  } else {
    cart.push({
      ...item,
      quantity: 1,
    })
  }

  localStorage.setItem("cart", JSON.stringify(cart))
  updateCounters()
  showNotification("تم إضافة المنتج للسلة بنجاح!", "success")
}

// Remove from wishlist
function removeFromWishlist(index) {
  wishlist.splice(index, 1)
  localStorage.setItem("wishlist", JSON.stringify(wishlist))
  loadWishlistItems()
  updateCounters()
  showNotification("تم حذف المنتج من قائمة الأمنيات", "info")
}

// Show notification
function showNotification(message, type = "success") {
  const notification = document.createElement("div")
  notification.className = `alert alert-${type === "success" ? "success" : type === "error" ? "danger" : type === "warning" ? "warning" : "info"} position-fixed`
  notification.style.cssText = "top: 20px; right: 20px; z-index: 9999; min-width: 300px;"
  notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === "success" ? "check-circle" : type === "error" ? "exclamation-circle" : type === "warning" ? "exclamation-triangle" : "info-circle"} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `

  document.body.appendChild(notification)

  setTimeout(() => {
    if (notification.parentElement) {
      notification.remove()
    }
  }, 5000)
}

// Initialize page
document.addEventListener("DOMContentLoaded", () => {
  updateCounters()
  loadWishlistItems()
})
