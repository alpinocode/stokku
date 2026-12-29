document.addEventListener("DOMContentLoaded", () => {
  initProductPage();
});

function initProductPage() {
  const tableBody = document.getElementById("product-rows");
  const addBtn = document.getElementById("add-product");
  const modal = document.getElementById("product-modal");
  const form = document.getElementById("product-form");
  if (!modal || !form) return;

  const modalTitle = document.getElementById("product-modal-title");
  const errorEl = document.getElementById("product-error");
  const readonlyFields = document.getElementById("product-readonly-fields");
  const nameInput = document.getElementById("product-name");
  const skuInput = document.getElementById("product-sku");
  const stockInput = document.getElementById("product-stock");
  const priceInput = document.getElementById("product-price");
  const minStockInput = document.getElementById("product-min-stock");
  const baseUnitSelect = document.getElementById("product-base-unit");
  const purchaseUnitSelect = document.getElementById("product-purchase-unit");
  const conversionInput = document.getElementById("product-conversion");
  const categorySelect = document.getElementById("product-category");
  const descInput = document.getElementById("product-description");
  const submitBtn =
    form.querySelector('button[type="submit"]') ||
    form.querySelector('button:not([type="button"])');

  let currentEditId = null;

  function ensureSelectValue(select, value) {
    if (!select || !value) return;

    const exactMatch = Array.from(select.options).find(
      (option) => option.value === value,
    );
    const caseInsensitiveMatch = Array.from(select.options).find(
      (option) => option.value.toLowerCase() === value.toLowerCase(),
    );
    const matched = exactMatch || caseInsensitiveMatch;

    if (matched) {
      select.value = matched.value;
      return;
    }

    const option = document.createElement("option");
    option.value = value;
    option.textContent = value;
    select.appendChild(option);
    select.value = value;
  }



  if (addBtn) {
    addBtn.addEventListener("click", () => {
      currentEditId = null;
      resetFormState(form, errorEl);
      if (modalTitle) modalTitle.textContent = "Tambah Produk";
      if (readonlyFields) readonlyFields.classList.add("hidden");
      openModal("product-modal");
    });
  }

  function bindRowActions(row) {
    const editBtn = row.querySelector("[data-edit]");
    const deleteBtn = row.querySelector("[data-delete]");

    if (editBtn) {
      editBtn.addEventListener("click", () => {
        currentEditId = editBtn.getAttribute("data-edit") || null;
        resetFormState(form, errorEl);
        if (modalTitle) modalTitle.textContent = "Ubah Produk";
        if (readonlyFields) readonlyFields.classList.remove("hidden");

        const pData = parseJsonAttr(editBtn, "data-product");

        const name =
          pData?.name || row.querySelector("b")?.textContent.trim() || "";
        const sku =
          pData?.code || row.querySelector("small")?.textContent.trim() || "";
        const price = pData?.price ?? "";
        const minStock = pData?.minStock ?? "";
        const baseUnit = pData?.baseUnit || "Pcs";
        const purchaseUnit = pData?.purchaseUnit || "Karton";
        const conversion = pData?.quantityPerPurchaseUnit || 1;
        const description = pData?.description || "";
        const categoryId = pData?.categoryId || "";

        if (nameInput) nameInput.value = name;
        if (skuInput) skuInput.value = sku;
        if (stockInput) stockInput.value = pData?.stock ?? 0;
        if (priceInput) priceInput.value = price;
        if (minStockInput) minStockInput.value = minStock;
        ensureSelectValue(baseUnitSelect, baseUnit);
        ensureSelectValue(purchaseUnitSelect, purchaseUnit);
        if (conversionInput) conversionInput.value = conversion;
        if (descInput) descInput.value = description;

        if (categorySelect) {
          if (categoryId) {
            categorySelect.value = categoryId;
          }
          if (!categorySelect.value && pData?.category) {
            const matchOpt = Array.from(categorySelect.options).find(
              (opt) =>
                opt.text.trim() === pData.category ||
                opt.dataset.name === pData.category,
            );
            if (matchOpt) categorySelect.value = matchOpt.value;
          }
        }

        openModal("product-modal");
      });
    }

    if (deleteBtn) {
      deleteBtn.addEventListener("click", () => {
        const productId = deleteBtn.getAttribute("data-delete");
        const name =
          deleteBtn.getAttribute("data-name") ||
          row.querySelector("b")?.textContent.trim() ||
          "produk ini";

        if (!productId) return;

        confirmTwoStepDelete({
          url: `/products/${encodeURIComponent(productId)}`,
          title: "Hapus Produk?",
          message: `Apakah Anda yakin ingin menghapus "${name}"? Data produk yang dihapus tidak dapat dipulihkan.`,
          cascadeTitle: "Produk Memiliki Data Terkait!",
          fallbackError: "Gagal menghapus produk.",
          buildCascadeMessage: ({ suppliers = 0, stock_ins = 0, stock_outs = 0, total = 0 }) => {
            const parts = [];
            if (suppliers > 0) parts.push(`${suppliers} relasi supplier`);
            if (stock_ins > 0) parts.push(`${stock_ins} riwayat stok masuk`);
            if (stock_outs > 0) parts.push(`${stock_outs} riwayat stok keluar`);
            return `"${name}" terhubung dengan ${parts.join(", ")} (total ${total} data). Semua data tersebut akan ikut terhapus permanen. Yakin ingin tetap menghapus?`;
          },
        });
      });
    }
  }

  if (tableBody) {
    tableBody.querySelectorAll("tr").forEach(bindRowActions);
  }

  bindFormErrorClear(form);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const url = currentEditId
      ? `/products/${encodeURIComponent(currentEditId)}`
      : "/products/create";
    const method = currentEditId ? "PATCH" : "POST";

    await submitAjaxForm({
      form,
      url,
      method,
      submitBtn,
      errorEl,
      modalId: "product-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan produk.",
    });
  });
}
