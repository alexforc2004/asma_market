// Cart functionality
const cart = JSON.parse(localStorage.getItem("cart")) || []
const wishlist = JSON.parse(localStorage.getItem("wishlist")) || []

// Update cart and wishlist counters
function updateCounters() {
  const cartCount = document.querySelector(".fa-shopping-cart").nextElementSibling
  const wishlistCount = document.querySelector(".fa-heart").nextElementSibling

  if (cartCount) cartCount.textContent = cart.length
  if (wishlistCount) wishlistCount.textContent = wishlist.length

  console.log("[v0] Updated counters - Cart:", cart.length, "Wishlist:", wishlist.length)
}

// Add to cart functionality
function addToCart(productId, productName, price, image) {
  const existingItem = cart.find((item) => item.id === productId)

  if (existingItem) {
    existingItem.quantity += 1
  } else {
    cart.push({
      id: productId,
      name: productName,
      price: price,
      image: image,
      quantity: 1,
    })
  }

  localStorage.setItem("cart", JSON.stringify(cart))
  updateCounters()

  // Show success message
  showNotification("تم إضافة المنتج للسلة بنجاح!", "success")
}

// Add to wishlist functionality
function addToWishlist(productId, productName, price, image) {
  const existingItem = wishlist.find((item) => item.id === productId)

  if (!existingItem) {
    wishlist.push({
      id: productId,
      name: productName,
      price: price,
      image: image,
    })

    localStorage.setItem("wishlist", JSON.stringify(wishlist))
    updateCounters()

    showNotification("تم إضافة المنتج لقائمة الأمنيات!", "success")
  } else {
    showNotification("المنتج موجود بالفعل في قائمة الأمنيات", "info")
  }
}

// Show notification
function showNotification(message, type = "success") {
  const notification = document.createElement("div")
  notification.className = `alert alert-${type === "success" ? "success" : "info"} position-fixed`
  notification.style.cssText = "top: 20px; right: 20px; z-index: 9999; min-width: 300px;"
  notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === "success" ? "check-circle" : "info-circle"} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
        </div>
    `

  document.body.appendChild(notification)

  setTimeout(() => {
    if (notification.parentElement) {
      notification.remove()
    }
  }, 3000)
}

// Initialize page
document.addEventListener("DOMContentLoaded", () => {
  updateCounters()

  // Add event listeners to navigation cart and wishlist icons
  const navCartLink = document.querySelector(".fa-shopping-cart").closest("a")
  const navWishlistLink = document.querySelector(".fa-heart").closest("a")

  if (navCartLink) navCartLink.href = "pannier.html"
  if (navWishlistLink) navWishlistLink.href = "wishlist.html"

  // Add event listeners to "Add to Cart" buttons
  document.querySelectorAll(".btn").forEach((button, index) => {
    if (button.textContent.includes("أضيفي للسلة")) {
      button.addEventListener("click", function (e) {
        e.preventDefault()

        const card = this.closest(".card")
        const productName = card.querySelector(".card-title").textContent
        const priceText = card.querySelector(".h5").textContent
        const price = Number.parseInt(priceText.replace(/[^\d]/g, ""))
        const image = card.querySelector("img").src
        const productId = "product_" + index

        console.log("[v0] Adding to cart:", { productId, productName, price, image })
        addToCart(productId, productName, price, image)
      })
    }
  })

  // Add event listeners to wishlist buttons
  document.querySelectorAll(".fa-heart").forEach((heart, index) => {
    const button = heart.closest("button")
    if (button && button.closest(".navbar") === null) {
      // Exclude navigation heart
      button.addEventListener("click", function (e) {
        e.preventDefault()

        const card = this.closest(".card")
        const productName = card.querySelector(".card-title").textContent
        const priceText = card.querySelector(".h5").textContent
        const price = Number.parseInt(priceText.replace(/[^\d]/g, ""))
        const image = card.querySelector("img").src
        const productId = "wishlist_" + index

        console.log("[v0] Adding to wishlist:", { productId, productName, price, image })
        addToWishlist(productId, productName, price, image)

        // Toggle heart color
        const heartIcon = this.querySelector(".fa-heart")
        heartIcon.classList.toggle("text-rose-500")
        heartIcon.classList.toggle("text-danger")
      })
    }
  })

  // Filter functionality for products page
  if (window.location.pathname.includes("products.html")) {
    const filterCheckboxes = document.querySelectorAll(".form-check-input")
    const colorButtons = document.querySelectorAll(".btn.rounded-circle")
    const sortSelect = document.querySelector(".form-select")

    // Filter by checkboxes
    filterCheckboxes.forEach((checkbox) => {
      checkbox.addEventListener("change", filterProducts)
    })

    // Filter by colors
    colorButtons.forEach((button) => {
      button.addEventListener("click", function () {
        this.classList.toggle("border-3")
        this.classList.toggle("border-dark")
        filterProducts()
      })
    })

    // Sort functionality
    if (sortSelect) {
      sortSelect.addEventListener("change", sortProducts)
    }
  }

  // Contact form functionality
  const contactForm = document.getElementById("contactForm")
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault()

      const formData = new FormData(this)
      const data = Object.fromEntries(formData)

      // Here you would typically send the data to your PHP backend
      console.log("Contact form data:", data)

      showNotification("تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.", "success")
      this.reset()
    })
  }
})

// Filter products function
function filterProducts() {
  const products = document.querySelectorAll(".product-card")
  const checkedFilters = Array.from(document.querySelectorAll(".form-check-input:checked")).map((cb) => cb.id)
  const selectedColors = Array.from(document.querySelectorAll(".btn.rounded-circle.border-3"))

  products.forEach((product) => {
    const shouldShow = true

    // Apply filters based on your logic
    // This is a simplified version - you'd implement more sophisticated filtering

    if (shouldShow) {
      product.closest(".col-lg-4").style.display = "block"
    } else {
      product.closest(".col-lg-4").style.display = "none"
    }
  })
}

// Sort products function
function sortProducts() {
  const sortValue = document.querySelector(".form-select").value
  const productsContainer = document.querySelector(".row.g-4")
  const products = Array.from(productsContainer.children)

  products.sort((a, b) => {
    const priceA = Number.parseInt(a.querySelector(".h5").textContent.replace(/[^\d]/g, ""))
    const priceB = Number.parseInt(b.querySelector(".h5").textContent.replace(/[^\d]/g, ""))

    switch (sortValue) {
      case "السعر: من الأقل للأعلى":
        return priceA - priceB
      case "السعر: من الأعلى للأقل":
        return priceB - priceA
      default:
        return 0
    }
  })

  // Re-append sorted products
  products.forEach((product) => productsContainer.appendChild(product))
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault()
    const target = document.querySelector(this.getAttribute("href"))
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      })
    }
  })
})

// Add loading animation for images
document.querySelectorAll("img").forEach((img) => {
  img.addEventListener("load", function () {
    this.classList.add("fade-in")
  })
})
