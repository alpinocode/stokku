document.addEventListener("DOMContentLoaded", () => {
  initSupplierPage();
});

function initSupplierPage() {
  const cardsContainer = document.getElementById("supplier-cards");
  const addBtn = document.getElementById("add-supplier");
  const modal = document.getElementById("supplier-modal");
  const form = document.getElementById("supplier-form");
  if (!modal || !form) return;

  const modalTitle = document.getElementById("supplier-modal-title");
  const errorEl = document.getElementById("supplier-error");
  const nameInput = document.getElementById("supplier-name");
  const contactInput = document.getElementById("supplier-contact");
  const phoneInput = document.getElementById("supplier-phone");
  const productsContainer = document.getElementById("supplier-products");
  const submitBtn =
    form.querySelector('button[type="submit"]') ||
    form.querySelector('button:not([type="button"])');

  let productCatalog = parseJsonAttr(cardsContainer, "data-catalog", []);

  if ((!productCatalog || !productCatalog.length) && productsContainer) {
    productCatalog = [];
    productsContainer
      .querySelectorAll('input[type="checkbox"]')
      .forEach((cb) => {
        productCatalog.push({
          id: Number(cb.value) || cb.value,
          name:
            cb.getAttribute("data-name") ||
            cb.nextElementSibling?.textContent?.trim() ||
            cb.value,
        });
      });
  }

  let currentEditId = null;

  function renderProductCheckboxes(selectedList = []) {
    if (!productsContainer) return;
    const dropdown = productsContainer.closest("[data-product-dropdown]");
    const checkboxes = productsContainer.querySelectorAll('input[type="checkbox"]');
    const normalized = selectedList.map((v) => String(v));

    checkboxes.forEach((cb) => {
      const id = String(cb.value);
      const name = cb.getAttribute("data-name") || "";
      cb.checked = normalized.includes(id) || (name !== "" && normalized.includes(name));
    });

    if (dropdown) {
      const menu = dropdown.querySelector("[data-pd-menu]");
      const arrow = dropdown.querySelector("[data-pd-arrow]");
      if (menu) menu.classList.add("hidden");
      if (arrow) arrow.classList.remove("rotate-180");
      if (typeof syncProductDropdown === "function") {
        syncProductDropdown(dropdown);
      }
    }
  }



  if (addBtn) {
    addBtn.addEventListener("click", () => {
      currentEditId = null;
      resetFormState(form, errorEl);
      if (modalTitle) modalTitle.textContent = "Tambah Supplier";
      renderProductCheckboxes([]);
      openModal("supplier-modal");
    });
  }

  function bindCardActions(card) {
    const editBtn = card.querySelector("[data-edit]");
    const deleteBtn = card.querySelector("[data-delete]");

    if (editBtn) {
      editBtn.addEventListener("click", () => {
        currentEditId = editBtn.getAttribute("data-edit") || null;
        resetFormState(form, errorEl);
        if (modalTitle) modalTitle.textContent = "Ubah Supplier";

        const supplierData = parseJsonAttr(editBtn, "data-supplier");

        const nameEl = card.querySelector("h3");
        const ddList = card.querySelectorAll("dd");
        const contactText = ddList[0]?.textContent || "";
        const parts = contactText.split("·").map((s) => s.trim());
        const contact = supplierData?.contact ?? (parts[0] || "");
        const phone = supplierData?.phone ?? (parts[1] || "");
        const name =
          supplierData?.name ?? (nameEl ? nameEl.textContent.trim() : "");

        const selectedProducts =
          supplierData?.product_ids ||
          (ddList[1]?.textContent || "")
            .split(",")
            .map((s) => s.trim())
            .filter(Boolean);

        if (nameInput) nameInput.value = name;
        if (contactInput) contactInput.value = contact;
        if (phoneInput) phoneInput.value = phone;

        renderProductCheckboxes(selectedProducts);
        openModal("supplier-modal");
      });
    }

    if (deleteBtn) {
      deleteBtn.addEventListener("click", () => {
        const supplierId = deleteBtn.getAttribute("data-delete");
        const name =
          deleteBtn.getAttribute("data-name") ||
          card.querySelector("h3")?.textContent.trim() ||
          "supplier ini";

        if (!supplierId) return;

        confirmTwoStepDelete({
          url: `/suppliers/${encodeURIComponent(supplierId)}`,
          title: "Hapus Supplier?",
          message: `Apakah Anda yakin ingin menghapus "${name}"?`,
          cascadeTitle: "Supplier Memiliki Data Terkait!",
          fallbackError: "Gagal menghapus supplier.",
          buildCascadeMessage: ({ products = 0, stock_ins = 0, total = 0 }) => {
            const parts = [];
            if (products > 0) parts.push(`${products} relasi produk`);
            if (stock_ins > 0) parts.push(`${stock_ins} riwayat stok masuk`);
            return `"${name}" terhubung dengan ${parts.join(", ")} (total ${total} data). Semua data tersebut akan ikut terhapus permanen. Yakin ingin tetap menghapus?`;
          },
        });
      });
    }
  }

  if (cardsContainer) {
    cardsContainer.querySelectorAll("article").forEach(bindCardActions);
  }

  bindFormErrorClear(form);

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const url = currentEditId
      ? `/suppliers/${encodeURIComponent(currentEditId)}`
      : "/suppliers/create";
    const method = currentEditId ? "PATCH" : "POST";

    await submitAjaxForm({
      form,
      url,
      method,
      submitBtn,
      errorEl,
      modalId: "supplier-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan supplier.",
    });
  });
}
