// ===== GLOBAL VARIABLES =====
let cart = [];
let isLoading = false;

// ===== UTILITY FUNCTIONS =====
function showAlert(message, type = "success") {
  const alertDiv = document.createElement("div");
  alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
  alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

  const container = document.querySelector(".container") || document.body;
  container.insertBefore(alertDiv, container.firstChild);

  // Auto dismiss after 5 seconds
  setTimeout(() => {
    if (alertDiv.parentNode) {
      alertDiv.remove();
    }
  }, 5000);
}

function showLoading(element) {
  if (element) {
    element.innerHTML = '<div class="spinner mx-auto"></div>';
    element.disabled = true;
  }
  isLoading = true;
}

function hideLoading(element, originalText) {
  if (element) {
    element.innerHTML = originalText;
    element.disabled = false;
  }
  isLoading = false;
}

function formatCurrency(amount) {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
  }).format(amount);
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

// ===== CART FUNCTIONS =====
function addToCart(productId, quantity = 1) {
  if (isLoading) return;

  const button = event.target;
  const originalText = button.innerHTML;
  showLoading(button);

  fetch("add_to_cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `product_id=${productId}&quantity=${quantity}`,
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading(button, originalText);

      if (data.success) {
        showAlert("Product added to cart successfully!");
        updateCartCount();
      } else {
        showAlert(data.message || "Failed to add product to cart", "danger");
      }
    })
    .catch((error) => {
      hideLoading(button, originalText);
      showAlert("An error occurred. Please try again.", "danger");
      console.error("Error:", error);
    });
}

function updateCartCount() {
  fetch("api/get_cart_count.php")
    .then((response) => response.json())
    .then((data) => {
      const cartBadge = document.getElementById("cart-count");
      if (cartBadge) {
        cartBadge.textContent = data.count;
        cartBadge.style.display = data.count > 0 ? "inline" : "none";
      }
    })
    .catch((error) => console.error("Error updating cart count:", error));
}

function updateCartItemQuantity(itemId, newQuantity) {
  if (newQuantity <= 0) {
    removeCartItem(itemId);
    return;
  }

  fetch("api/update_cart_item.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: `item_id=${itemId}&quantity=${newQuantity}`,
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        location.reload(); // Refresh to update totals
      } else {
        showAlert(data.message || "Failed to update quantity", "danger");
      }
    })
    .catch((error) => {
      showAlert("An error occurred. Please try again.", "danger");
      console.error("Error:", error);
    });
}

function removeCartItem(itemId) {
  if (confirm("Are you sure you want to remove this item from your cart?")) {
    fetch("api/remove_cart_item.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `item_id=${itemId}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          location.reload();
        } else {
          showAlert(data.message || "Failed to remove item", "danger");
        }
      })
      .catch((error) => {
        showAlert("An error occurred. Please try again.", "danger");
        console.error("Error:", error);
      });
  }
}

// ===== SEARCH AND FILTER FUNCTIONS =====
function filterProducts() {
  const searchTerm = document
    .getElementById("search-input")
    ?.value.toLowerCase();
  const categoryFilter = document.getElementById("category-filter")?.value;
  const sortBy = document.getElementById("sort-by")?.value;

  const productCards = document.querySelectorAll(".product-card");

  productCards.forEach((card) => {
    const productName = card
      .querySelector(".product-name")
      ?.textContent.toLowerCase();
    const productDescription = card
      .querySelector(".product-description")
      ?.textContent.toLowerCase();
    const productCategory = card.dataset.category;

    let showCard = true;

    // Search filter
    if (
      searchTerm &&
      !productName.includes(searchTerm) &&
      !productDescription.includes(searchTerm)
    ) {
      showCard = false;
    }

    // Category filter
    if (
      categoryFilter &&
      categoryFilter !== "all" &&
      productCategory !== categoryFilter
    ) {
      showCard = false;
    }

    card.style.display = showCard ? "block" : "none";
  });

  // Sort products
  const productContainer = document.querySelector(".products-container");
  if (productContainer && sortBy) {
    const products = Array.from(productContainer.children);

    products.sort((a, b) => {
      if (sortBy === "name") {
        const nameA = a.querySelector(".product-name")?.textContent || "";
        const nameB = b.querySelector(".product-name")?.textContent || "";
        return nameA.localeCompare(nameB);
      } else if (sortBy === "price-low") {
        const priceA = parseFloat(
          a
            .querySelector(".product-price")
            ?.textContent.replace(/[^0-9.]/g, "") || 0
        );
        const priceB = parseFloat(
          b
            .querySelector(".product-price")
            ?.textContent.replace(/[^0-9.]/g, "") || 0
        );
        return priceA - priceB;
      } else if (sortBy === "price-high") {
        const priceA = parseFloat(
          a
            .querySelector(".product-price")
            ?.textContent.replace(/[^0-9.]/g, "") || 0
        );
        const priceB = parseFloat(
          b
            .querySelector(".product-price")
            ?.textContent.replace(/[^0-9.]/g, "") || 0
        );
        return priceB - priceA;
      }
      return 0;
    });

    products.forEach((product) => productContainer.appendChild(product));
  }
}

// ===== FORM VALIDATION =====
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;

  const inputs = form.querySelectorAll(
    "input[required], select[required], textarea[required]"
  );
  let isValid = true;

  inputs.forEach((input) => {
    if (!input.value.trim()) {
      input.classList.add("is-invalid");
      isValid = false;
    } else {
      input.classList.remove("is-invalid");
    }
  });

  // Email validation
  const emailInputs = form.querySelectorAll('input[type="email"]');
  emailInputs.forEach((input) => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (input.value && !emailRegex.test(input.value)) {
      input.classList.add("is-invalid");
      isValid = false;
    }
  });

  // Password confirmation
  const passwordInput = form.querySelector('input[name="password"]');
  const confirmPasswordInput = form.querySelector(
    'input[name="confirm_password"]'
  );
  if (
    passwordInput &&
    confirmPasswordInput &&
    passwordInput.value !== confirmPasswordInput.value
  ) {
    confirmPasswordInput.classList.add("is-invalid");
    isValid = false;
  }

  return isValid;
}

// ===== MODAL FUNCTIONS =====
function openModal(modalId) {
  const modal = new bootstrap.Modal(document.getElementById(modalId));
  modal.show();
}

function closeModal(modalId) {
  const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
  if (modal) {
    modal.hide();
  }
}

// ===== DASHBOARD FUNCTIONS =====
function loadDashboardStats() {
  fetch("api/get_dashboard_stats.php")
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        updateStatCards(data.stats);
      }
    })
    .catch((error) => console.error("Error loading dashboard stats:", error));
}

function updateStatCards(stats) {
  Object.keys(stats).forEach((key) => {
    const element = document.getElementById(`stat-${key}`);
    if (element) {
      element.textContent = stats[key];
    }
  });
}

// ===== APPOINTMENT FUNCTIONS =====
function bookAppointment() {
  if (!validateForm("appointment-form")) {
    showAlert("Please fill in all required fields correctly.", "danger");
    return;
  }

  const form = document.getElementById("appointment-form");
  const formData = new FormData(form);

  const button = form.querySelector('button[type="submit"]');
  const originalText = button.innerHTML;
  showLoading(button);

  fetch("api/book_appointment.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      hideLoading(button, originalText);

      if (data.success) {
        showAlert("Appointment booked successfully!");
        form.reset();
        closeModal("appointmentModal");
      } else {
        showAlert(data.message || "Failed to book appointment", "danger");
      }
    })
    .catch((error) => {
      hideLoading(button, originalText);
      showAlert("An error occurred. Please try again.", "danger");
      console.error("Error:", error);
    });
}

// ===== PRODUCT MANAGEMENT FUNCTIONS =====
function deleteProduct(productId) {
  if (
    confirm(
      "Are you sure you want to delete this product? This action cannot be undone."
    )
  ) {
    fetch("api/delete_product.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `product_id=${productId}`,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          showAlert("Product deleted successfully!");
          location.reload();
        } else {
          showAlert(data.message || "Failed to delete product", "danger");
        }
      })
      .catch((error) => {
        showAlert("An error occurred. Please try again.", "danger");
        console.error("Error:", error);
      });
  }
}

function editProduct(productId) {
  // Load product data and populate form
  fetch(`api/get_product.php?id=${productId}`)
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        const product = data.product;
        document.getElementById("edit-product-id").value = product.product_id;
        document.getElementById("edit-product-name").value = product.name;
        document.getElementById("edit-product-description").value =
          product.description;
        document.getElementById("edit-product-price").value = product.price;
        document.getElementById("edit-product-stock").value =
          product.stock_quantity;
        document.getElementById("edit-product-category").value =
          product.category;
        document.getElementById("edit-product-prescription").checked =
          product.requires_prescription == 1;

        openModal("editProductModal");
      }
    })
    .catch((error) => {
      showAlert("Failed to load product data", "danger");
      console.error("Error:", error);
    });
}

// ===== INITIALIZATION =====
document.addEventListener("DOMContentLoaded", function () {
  // Initialize tooltips
  const tooltipTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
  );
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });

  // Initialize popovers
  const popoverTriggerList = [].slice.call(
    document.querySelectorAll('[data-bs-toggle="popover"]')
  );
  popoverTriggerList.map(function (popoverTriggerEl) {
    return new bootstrap.Popover(popoverTriggerEl);
  });

  // Add event listeners for search and filter
  const searchInput = document.getElementById("search-input");
  const categoryFilter = document.getElementById("category-filter");
  const sortBy = document.getElementById("sort-by");

  if (searchInput) {
    searchInput.addEventListener("input", filterProducts);
  }

  if (categoryFilter) {
    categoryFilter.addEventListener("change", filterProducts);
  }

  if (sortBy) {
    sortBy.addEventListener("change", filterProducts);
  }

  // Initialize cart count
  updateCartCount();

  // Load dashboard stats if on dashboard page
  if (document.querySelector(".dashboard-stats")) {
    loadDashboardStats();
  }

  // Add smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    });
  });

  // Add fade-in animation to cards
  const cards = document.querySelectorAll(".card");
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("fade-in-up");
      }
    });
  });

  cards.forEach((card) => observer.observe(card));
});

// ===== EXPORT FUNCTIONS FOR GLOBAL USE =====
window.MediCareApp = {
  addToCart,
  updateCartItemQuantity,
  removeCartItem,
  filterProducts,
  validateForm,
  showAlert,
  bookAppointment,
  deleteProduct,
  editProduct,
  formatCurrency,
  formatDate,
};
