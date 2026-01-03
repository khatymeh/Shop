/**
 * اسکریپت‌های اصلی سایت
 * فروشگاه دمنوش‌های گیاهی
 */

// تغییر وضعیت منوی موبایل
function toggleMobileMenu() {
  const nav = document.getElementById("mainNav")
  nav.classList.toggle("active")
}

// افزودن به سبد خرید
async function addToCart(productId) {
  try {
    const response = await fetch("ajax/cart.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=add&product_id=${productId}`,
    })

    const data = await response.json()

    if (data.success) {
      showNotification("محصول به سبد خرید اضافه شد", "success")
      updateCartBadge(data.cartCount)
    } else {
      if (data.message === "login_required") {
        window.location.href = "login.php"
      } else {
        showNotification(data.message, "error")
      }
    }
  } catch (error) {
    showNotification("خطا در برقراری ارتباط", "error")
  }
}

// تغییر تعداد در سبد خرید
async function updateCartQuantity(productId, action) {
  try {
    const response = await fetch("ajax/cart.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=${action}&product_id=${productId}`,
    })

    const data = await response.json()

    if (data.success) {
      location.reload()
    } else {
      showNotification(data.message, "error")
    }
  } catch (error) {
    showNotification("خطا در برقراری ارتباط", "error")
  }
}

// حذف از سبد خرید
async function removeFromCart(productId) {
  if (!confirm("آیا از حذف این محصول مطمئن هستید؟")) return

  try {
    const response = await fetch("ajax/cart.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `action=remove&product_id=${productId}`,
    })

    const data = await response.json()

    if (data.success) {
      location.reload()
    } else {
      showNotification(data.message, "error")
    }
  } catch (error) {
    showNotification("خطا در برقراری ارتباط", "error")
  }
}

// افزودن/حذف از علاقه‌مندی‌ها
async function toggleFavorite(productId, button) {
  try {
    const response = await fetch("ajax/favorites.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: `product_id=${productId}`,
    })

    const data = await response.json()

    if (data.success) {
      button.classList.toggle("favorited")
      showNotification(data.message, "success")
      updateFavoritesBadge(data.favoritesCount)
    } else {
      if (data.message === "login_required") {
        window.location.href = "login.php"
      } else {
        showNotification(data.message, "error")
      }
    }
  } catch (error) {
    showNotification("خطا در برقراری ارتباط", "error")
  }
}

// ارسال نظر
async function submitComment(event) {
  event.preventDefault()
  const form = event.target
  const formData = new FormData(form)

  try {
    const response = await fetch("ajax/comments.php", {
      method: "POST",
      body: formData,
    })

    const data = await response.json()

    if (data.success) {
      showNotification("نظر شما ثبت شد و پس از تأیید نمایش داده می‌شود", "success")
      form.reset()
    } else {
      if (data.message === "login_required") {
        window.location.href = "login.php"
      } else {
        showNotification(data.message, "error")
      }
    }
  } catch (error) {
    showNotification("خطا در برقراری ارتباط", "error")
  }
}

// به‌روزرسانی بج سبد خرید
function updateCartBadge(count) {
  const badges = document.querySelectorAll(".nav-icon .badge")
  badges.forEach((badge, index) => {
    if (index === 1) {
      // سبد خرید دومین آیکون است
      if (count > 0) {
        badge.textContent = count
        badge.style.display = "flex"
      } else {
        badge.style.display = "none"
      }
    }
  })
}

// به‌روزرسانی بج علاقه‌مندی‌ها
function updateFavoritesBadge(count) {
  const badges = document.querySelectorAll(".nav-icon .badge")
  badges.forEach((badge, index) => {
    if (index === 0) {
      // علاقه‌مندی‌ها اولین آیکون است
      if (count > 0) {
        badge.textContent = count
        badge.style.display = "flex"
      } else {
        badge.style.display = "none"
      }
    }
  })
}

// نمایش نوتیفیکیشن
function showNotification(message, type = "success") {
  // حذف نوتیفیکیشن قبلی
  const existingNotif = document.querySelector(".notification")
  if (existingNotif) {
    existingNotif.remove()
  }

  const notification = document.createElement("div")
  notification.className = `notification notification-${type}`
  notification.innerHTML = `
        <i class="fas fa-${type === "success" ? "check-circle" : "exclamation-circle"}"></i>
        <span>${message}</span>
    `

  // استایل نوتیفیکیشن
  notification.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: ${type === "success" ? "#27ae60" : "#c0392b"};
        color: white;
        padding: 15px 25px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideDown 0.3s ease;
    `

  document.body.appendChild(notification)

  // حذف بعد از 3 ثانیه
  setTimeout(() => {
    notification.style.animation = "slideUp 0.3s ease"
    setTimeout(() => notification.remove(), 300)
  }, 3000)
}

// انیمیشن‌های نوتیفیکیشن
const style = document.createElement("style")
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }
    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        to {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
    }
`
document.head.appendChild(style)

// اعتبارسنجی فرم
function validateForm(form) {
  const inputs = form.querySelectorAll("[required]")
  let isValid = true

  inputs.forEach((input) => {
    if (!input.value.trim()) {
      isValid = false
      input.style.borderColor = "#c0392b"
    } else {
      input.style.borderColor = ""
    }
  })

  return isValid
}

// بستن منو با کلیک بیرون
document.addEventListener("click", (e) => {
  const nav = document.getElementById("mainNav")
  const menuBtn = document.querySelector(".mobile-menu-btn")

  if (nav && nav.classList.contains("active") && !nav.contains(e.target) && !menuBtn.contains(e.target)) {
    nav.classList.remove("active")
  }
})
