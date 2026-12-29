document.addEventListener("DOMContentLoaded", () => {
  initStockOutPage();
});

function initStockOutPage() {
  const isStockOut = document
    .querySelector("h1")
    ?.textContent.includes("Stok Keluar");
  if (!isStockOut) return;

  const modal = document.getElementById("stock-modal");
  const form = document.getElementById("stock-form");
  if (!modal || !form) return;

  const addBtn = document.getElementById("add-stock");
  const productSelect = document.getElementById("stock-product");
  const reasonSelect = document.getElementById("stock-reason");
  const qtyInput = document.getElementById("stock-qty");
  const ruleEl = document.getElementById("stock-unit-rule");
  const previewEl = document.getElementById("stock-conversion-preview");
  const errorEl = document.getElementById("stock-error");
  const submitBtn = document.getElementById("stock-submit-btn") || form.querySelector('button[type="submit"]');
  const qtyLabel = document.getElementById("stock-quantity-label");

  const products = parseJsonAttr(form, "data-products", []);

  function getSelectedProduct() {
    const id = Number(productSelect?.value || 0);
    return products.find((p) => Number(p.id) === id) || null;
  }

  function updateStockInfo() {
    const prod = getSelectedProduct();
    if (!prod) {
      if (ruleEl) ruleEl.textContent = "Pilih produk terlebih dahulu";
      if (previewEl) {
        previewEl.textContent = "Masukkan jumlah yang ingin dikeluarkan";
        previewEl.classList.remove("text-red-600");
        previewEl.classList.add("text-[#176b3a]");
      }
      if (qtyLabel) qtyLabel.textContent = "Jumlah keluar";
      if (submitBtn) submitBtn.disabled = false;
      return;
    }

    const bUnit = prod.baseUnit || "Pcs";
    const availableStock = Number(prod.stock) || 0;
    const unitPrice = Number(prod.price) || 0;

    if (qtyLabel) qtyLabel.textContent = `Jumlah keluar (${bUnit})`;
    if (ruleEl) ruleEl.textContent = `Sisa stok tersedia: ${availableStock} ${bUnit}`;

    const qty = Number(qtyInput?.value || 0);
    const reason = reasonSelect?.value || "sold";

    if (qty > availableStock) {
      if (previewEl) {
        previewEl.textContent = `Jumlah melebihi stok yang tersedia (${availableStock} ${bUnit})!`;
        previewEl.classList.remove("text-[#176b3a]");
        previewEl.classList.add("text-red-600");
      }
      if (submitBtn) submitBtn.disabled = true;
    } else {
      if (previewEl) {
        previewEl.classList.remove("text-red-600");
        previewEl.classList.add("text-[#176b3a]");
        if (qty > 0) {
          const remaining = availableStock - qty;
          if (reason === "sold" || reason === "Terjual") {
            const revenue = unitPrice * qty;
            previewEl.textContent = `Stok akan berkurang ${qty} ${bUnit}. Sisa: ${remaining} ${bUnit} (Estimasi nilai jual: ${formatRupiah(revenue)})`;
          } else {
            previewEl.textContent = `Stok akan berkurang ${qty} ${bUnit}. Sisa: ${remaining} ${bUnit} (${reason})`;
          }
        } else {
          previewEl.textContent = "Masukkan jumlah yang ingin dikeluarkan";
        }
      }
      if (submitBtn) submitBtn.disabled = false;
    }
  }

  productSelect?.addEventListener("change", updateStockInfo);
  qtyInput?.addEventListener("input", updateStockInfo);
  reasonSelect?.addEventListener("change", updateStockInfo);

  if (addBtn) {
    addBtn.addEventListener("click", () => {
      resetFormState(form, errorEl);
      if (qtyInput) qtyInput.value = "1";
      updateStockInfo();
      openModal("stock-modal");
    });
  }

  bindFormErrorClear(form);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    await submitAjaxForm({
      form,
      url: "/stock-out/create",
      method: "POST",
      submitBtn,
      errorEl,
      modalId: "stock-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan stok keluar.",
    });
  });
}
