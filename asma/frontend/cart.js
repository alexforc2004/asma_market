// Cart functionality for pannier.html
const cart = JSON.parse(localStorage.getItem("cart")) || []
const wishlist = JSON.parse(localStorage.getItem("wishlist")) || []
const bootstrap = window.bootstrap // Declare the bootstrap variable

// Update counters
function updateCounters() {
  const cartCounter = document.getElementById("cart-counter")
  const wishlistCounter = document.getElementById("wishlist-counter")

  if (cartCounter) cartCounter.textContent = cart.length
  if (wishlistCounter) wishlistCounter.textContent = wishlist.length
}

// Load cart items
function loadCartItems() {
  const cartItemsContainer = document.getElementById("cart-items")
  const subtotalElement = document.getElementById("subtotal")
  const totalElement = document.getElementById("total")

  if (!cartItemsContainer) return

  if (cart.length === 0) {
    cartItemsContainer.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">السلة فارغة</h5>
                <p class="text-muted">لم تقومي بإضافة أي منتجات بعد</p>
                <a href="products.html" class="btn btn-rose">تصفحي المنتجات</a>
            </div>
        `
    return
  }

  let subtotal = 0
  let itemsHTML = ""

  cart.forEach((item, index) => {
    const itemTotal = item.price * item.quantity
    subtotal += itemTotal

    itemsHTML += `
            <div class="d-flex align-items-center py-3 border-bottom">
                <img src="${item.image}" alt="${item.name}" class="rounded me-3" style="width: 80px; height: 80px; object-fit: cover;">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.name}</h6>
                    <p class="text-muted small mb-2">${item.price} درهم</p>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${index}, -1)">-</button>
                        <span class="mx-3">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                </div>
                <div class="text-end">
                    <p class="mb-1 fw-bold">${itemTotal} درهم</p>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `
  })

  cartItemsContainer.innerHTML = itemsHTML

  if (subtotalElement) subtotalElement.textContent = subtotal + " درهم"
  if (totalElement) totalElement.textContent = subtotal + " درهم"
}

// Update quantity
function updateQuantity(index, change) {
  if (cart[index]) {
    cart[index].quantity += change
    if (cart[index].quantity <= 0) {
      cart.splice(index, 1)
    }
    localStorage.setItem("cart", JSON.stringify(cart))
    loadCartItems()
    updateCounters()
  }
}

// Remove from cart
function removeFromCart(index) {
  cart.splice(index, 1)
  localStorage.setItem("cart", JSON.stringify(cart))
  loadCartItems()
  updateCounters()
  showNotification("تم حذف المنتج من السلة", "info")
}

// Proceed to checkout
function proceedToCheckout() {
  if (cart.length === 0) {
    showNotification("السلة فارغة! أضيفي منتجات أولاً", "warning")
    return
  }

  // Load order summary in modal
  const orderSummary = document.getElementById("order-summary")
  const finalTotal = document.getElementById("final-total")

  let summaryHTML = ""
  let total = 0

  cart.forEach((item) => {
    const itemTotal = item.price * item.quantity
    total += itemTotal
    summaryHTML += `
            <div class="d-flex justify-content-between mb-2">
                <span>${item.name} × ${item.quantity}</span>
                <span>${itemTotal} درهم</span>
            </div>
        `
  })

  if (orderSummary) orderSummary.innerHTML = summaryHTML
  if (finalTotal) finalTotal.textContent = total + " درهم"

  // Show modal
  const modal = new bootstrap.Modal(document.getElementById("checkoutModal"))
  modal.show()
}

// Submit order
function submitOrder() {
  const form = document.getElementById("checkoutForm")
  const formData = new FormData(form)

  // Validate form
  if (!form.checkValidity()) {
    form.reportValidity()
    return
  }

  const submitButton = document.querySelector('[onclick="submitOrder()"]')
  const originalText = submitButton.innerHTML
  submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري الإرسال...'
  submitButton.disabled = true

  // Prepare order data
  const orderData = {
    customer: {
      firstName: formData.get("firstName"),
      lastName: formData.get("lastName"),
      phone: formData.get("phone"),
      city: formData.get("city"),
      address: formData.get("address"),
      notes: formData.get("notes"),
    },
    items: cart,
    total: cart.reduce((sum, item) => sum + item.price * item.quantity, 0),
    orderDate: new Date().toISOString(),
  }

  fetch("process_order.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify(orderData),
  })
    .then((response) => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`)
      }
      return response.json()
    })
    .then((data) => {
      if (data.success) {
        // Clear cart
        localStorage.removeItem("cart")
        cart.length = 0

        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById("checkoutModal"))
        modal.hide()

        // Show success message
        showNotification("تم الطلب بنجاح انتظر الرد من أسماء", "success")

        // Redirect to thank you page or reload
        setTimeout(() => {
          window.location.href = "index.html"
        }, 2000)
      } else {
        throw new Error(data.message || "حدث خطأ في إرسال الطلب")
      }
    })
    .catch((error) => {
      console.error("Error:", error)
      if (error.message.includes("Failed to fetch")) {
        showNotification("تعذر الاتصال بالخادم. تأكدي من الاتصال بالإنترنت", "error")
      } else if (error.message.includes("HTTP error")) {
        showNotification("خطأ في الخادم. حاولي مرة أخرى لاحقاً", "error")
      } else {
        showNotification(error.message || "حدث خطأ غير متوقع", "error")
      }
    })
    .finally(() => {
      submitButton.innerHTML = originalText
      submitButton.disabled = false
    })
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
  loadCartItems()
})
