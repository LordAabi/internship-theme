document.addEventListener("DOMContentLoaded", function() {
  // ===== NAV TOGGLE =====
  const toggle = document.getElementById("nav-toggle");
  const navMenu = document.querySelector(".nav-menu");
  if (toggle && navMenu) {
    toggle.addEventListener("click", function() {
      navMenu.classList.toggle("active");
      const expanded = toggle.getAttribute("aria-expanded") === "true";
      toggle.setAttribute("aria-expanded", !expanded);
    });
  }

  // ===== CART TOTALS =====
  const qtyInputs = document.querySelectorAll(".qty-input");
  const grandTotalEl = document.querySelector(".cart-total");

  function recalcTotals() {
    let grandTotal = 0;
    document.querySelectorAll("tr[data-product-id]").forEach(row => {
      const price = parseFloat(row.dataset.price);
      const stock = parseInt(row.dataset.stock);
      const qtyInput = row.querySelector(".qty-input");
      let qty = parseInt(qtyInput.value) || 0;

      if (qty > stock) {
        qty = stock;
        qtyInput.value = stock;
      }

      const rowTotal = price * qty;
      row.querySelector(".row-total").textContent = "$" + rowTotal.toFixed(2);
      grandTotal += rowTotal;
    });
    if (grandTotalEl) {
      grandTotalEl.textContent = "Grand Total: $" + grandTotal.toFixed(2);
    }
  }

  qtyInputs.forEach(input => {
    input.addEventListener("input", recalcTotals);
  });
  if (qtyInputs.length > 0) {
    recalcTotals();
  }
});
