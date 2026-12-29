document.addEventListener("DOMContentLoaded", () => {
  initStockInPage();
});

function initStockInPage() {
  const isStockIn = document
    .querySelector("h1")
    ?.textContent.includes("Stok Masuk");
  if (!isStockIn) return;

  const modal = document.getElementById("stock-modal");
  const form = document.getElementById("stock-form");
  if (!modal || !form) return;

  const addBtn = document.getElementById("add-stock");
  const productSelect = document.getElementById("stock-product");
  const partnerSelect = document.getElementById("stock-partner");
  const qtyInput = document.getElementById("stock-qty");
  const priceInput = document.getElementById("stock-purchase-price");
  const ruleEl = document.getElementById("stock-unit-rule");
  const previewEl = document.getElementById("stock-conversion-preview");
  const warningEl = document.getElementById("supplier-warning");
  const productWarningEl = document.getElementById("product-warning");
  const errorEl = document.getElementById("stock-error");
  const submitBtn = document.getElementById("stock-submit-btn") || form.querySelector('button[type="submit"]');
  const qtyLabel = document.getElementById("stock-quantity-label");
  const priceLabel = document.getElementById("stock-purchase-price-label");

  const products = parseJsonAttr(form, "data-products", []);
  const allSuppliers = parseJsonAttr(form, "data-suppliers", []);

  function getSelectedProduct() {
    const id = Number(productSelect?.value || 0);
    return products.find((p) => Number(p.id) === id) || null;
  }

  function updateProducts(supplierId) {
    if (!productSelect) return;

    const currentProductId = productSelect.value;
    const filtered = supplierId
      ? products.filter(
          (p) =>
            Array.isArray(p.suppliers) &&
            p.suppliers.some((s) => Number(s.id) === Number(supplierId)),
        )
      : products;

    if (supplierId && filtered.length === 0) {
      productSelect.innerHTML = '<option value="">(Tidak ada produk)</option>';
      if (productWarningEl) productWarningEl.classList.remove("hidden");
      if (submitBtn) submitBtn.disabled = true;
    } else {
      if (productWarningEl) productWarningEl.classList.add("hidden");
      if (submitBtn) submitBtn.disabled = false;
      productSelect.innerHTML =
        '<option value="">-- Pilih Produk --</option>' +
        filtered
          .map(
            (p) =>
              `<option value="${p.id}">${escapeHtml(p.name)} (Kemasan: ${escapeHtml(p.purchaseUnit)})</option>`,
          )
          .join("");

      if (
        currentProductId &&
        filtered.some((p) => String(p.id) === String(currentProductId))
      ) {
        productSelect.value = currentProductId;
      } else if (supplierId && filtered.length === 1) {
        productSelect.value = String(filtered[0].id);
      }
    }
  }

  function updateSuppliers(prod) {
    if (!partnerSelect) return;

    const currentSupplierId = partnerSelect.value;
    const suppliers = prod
      ? Array.isArray(prod.suppliers)
        ? prod.suppliers
        : []
      : allSuppliers;

    if (suppliers.length === 0) {
      partnerSelect.innerHTML = '<option value="">(Tidak ada supplier)</option>';
      if (warningEl) warningEl.classList.toggle("hidden", !prod);
      if (submitBtn) submitBtn.disabled = true;
    } else {
      if (warningEl) warningEl.classList.add("hidden");
      if (submitBtn) submitBtn.disabled = false;
      partnerSelect.innerHTML =
        '<option value="">-- Pilih Supplier --</option>' +
        suppliers
          .map(
            (s) =>
              `<option value="${s.id}">${escapeHtml(s.name)}</option>`,
          )
          .join("");

      if (
        currentSupplierId &&
        suppliers.some((s) => String(s.id) === String(currentSupplierId))
      ) {
        partnerSelect.value = currentSupplierId;
      } else if (prod && suppliers.length === 1) {
        partnerSelect.value = String(suppliers[0].id);
      }
    }
  }

  function updateConversion() {
    const prod = getSelectedProduct();
    if (!prod) {
      if (ruleEl) ruleEl.textContent = "Pilih produk terlebih dahulu";
      if (previewEl) previewEl.textContent = "Masukkan jumlah kemasan masuk";
      if (qtyLabel) qtyLabel.textContent = "Jumlah kemasan masuk";
      if (priceLabel) priceLabel.textContent = "Harga beli per kemasan";
      return;
    }

    const pUnit = prod.purchaseUnit || "Kemasan";
    const bUnit = prod.baseUnit || "Pcs";
    const conv = Number(prod.conversion) || 1;

    if (qtyLabel) qtyLabel.textContent = `Jumlah kemasan masuk (${pUnit})`;
    if (priceLabel) priceLabel.textContent = `Harga beli per kemasan (${pUnit})`;
    if (ruleEl) ruleEl.textContent = `Aturan kemasan: 1 ${pUnit} = ${conv} ${bUnit}`;

    const qty = Number(qtyInput?.value || 0);
    const price = Number(priceInput?.value || 0);
    const totalBase = qty * conv;
    const totalCost = price * qty;

    if (previewEl) {
      previewEl.textContent =
        qty > 0
          ? `Total masuk: ${qty} ${pUnit} = ${totalBase} ${bUnit} (Estimasi nilai pengadaan: ${formatRupiah(totalCost)})`
          : "Masukkan jumlah kemasan masuk";
    }
  }

  productSelect?.addEventListener("change", () => {
    const prod = getSelectedProduct();
    updateSuppliers(prod);
    updateConversion();
  });

  partnerSelect?.addEventListener("change", () => {
    const supplierId = Number(partnerSelect.value || 0);
    updateProducts(supplierId);
    updateConversion();
  });

  qtyInput?.addEventListener("input", updateConversion);
  priceInput?.addEventListener("input", updateConversion);

  if (addBtn) {
    addBtn.addEventListener("click", () => {
      resetFormState(form, errorEl);
      if (qtyInput) qtyInput.value = "1";
      updateProducts(0);
      updateSuppliers(null);
      updateConversion();
      openModal("stock-modal");
    });
  }

  const preselectedId = Number(
    new URLSearchParams(window.location.search).get("product") || 0,
  );
  if (preselectedId > 0) {
    const prod = products.find((p) => Number(p.id) === preselectedId);
    if (prod) {
      resetFormState(form, errorEl);
      if (qtyInput) qtyInput.value = "1";
      updateProducts(0);
      if (productSelect) productSelect.value = String(prod.id);
      updateSuppliers(prod);
      updateConversion();
      openModal("stock-modal");
      history.replaceState(null, "", window.location.pathname);
    }
  }

  bindFormErrorClear(form);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    await submitAjaxForm({
      form,
      url: "/stock-in/create",
      method: "POST",
      submitBtn,
      errorEl,
      modalId: "stock-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan stok masuk.",
    });
  });
}
