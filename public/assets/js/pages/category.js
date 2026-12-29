document.addEventListener("DOMContentLoaded", () => {
  initCategoryPage();
});

function initCategoryPage() {
  const tableBody = document.getElementById("category-rows");
  const addBtn = document.getElementById("add-category");
  const modal = document.getElementById("category-modal");
  const form = document.getElementById("category-form");
  if (!modal || !form) return;

  const modalTitle = document.getElementById("category-modal-title");
  const errorEl = document.getElementById("category-error");
  const readonlyFields = document.getElementById("category-readonly-fields");
  const codeInput = document.getElementById("category-code");
  const nameInput = document.getElementById("category-name");
  const descInput = document.getElementById("category-description");
  const submitBtn = form.querySelector('button[type="submit"]');

  let currentEditId = null;



  if (addBtn) {
    addBtn.addEventListener("click", () => {
      currentEditId = null;
      resetFormState(form, errorEl);
      if (modalTitle) modalTitle.textContent = "Tambah Kategori";
      if (readonlyFields) readonlyFields.classList.add("hidden");
      if (codeInput) codeInput.value = "";
      openModal("category-modal");
    });
  }

  function bindRowActions(row) {
    const editBtn = row.querySelector("[data-edit]");
    const deleteBtn = row.querySelector("[data-delete]");

    if (editBtn) {
      editBtn.addEventListener("click", () => {
        currentEditId = editBtn.getAttribute("data-edit") || null;
        resetFormState(form, errorEl);
        if (modalTitle) modalTitle.textContent = "Ubah Kategori";
        if (readonlyFields) readonlyFields.classList.remove("hidden");

        const catData = parseJsonAttr(editBtn, "data-category");

        const name =
          catData?.name || row.querySelector("b")?.textContent.trim() || "";
        const code =
          catData?.code || row.cells[1]?.textContent.trim() || "";
        const desc =
          catData?.description ??
          (row.cells[2]?.textContent.trim() === "-"
            ? ""
            : row.cells[2]?.textContent.trim()) ??
          "";

        if (nameInput) nameInput.value = name;
        if (codeInput) codeInput.value = code;
        if (descInput) descInput.value = desc;

        openModal("category-modal");
      });
    }

    if (deleteBtn) {
      deleteBtn.addEventListener("click", () => {
        const categoryId = deleteBtn.getAttribute("data-delete");
        const name =
          deleteBtn.getAttribute("data-name") ||
          row.querySelector("b")?.textContent.trim() ||
          "kategori ini";

        if (!categoryId) return;

        confirmTwoStepDelete({
          url: `/categories/${encodeURIComponent(categoryId)}`,
          title: "Hapus Kategori?",
          message: `Apakah Anda yakin ingin menghapus kategori "${name}"?`,
          cascadeTitle: "Kategori Memiliki Data Terkait!",
          fallbackError: "Gagal menghapus kategori.",
          buildCascadeMessage: ({ products = 0, suppliers = 0, stock_ins = 0, stock_outs = 0, total = 0 }) => {
            const parts = [];
            if (products > 0) parts.push(`${products} produk`);
            if (suppliers > 0) parts.push(`${suppliers} relasi supplier`);
            if (stock_ins > 0) parts.push(`${stock_ins} riwayat stok masuk`);
            if (stock_outs > 0) parts.push(`${stock_outs} riwayat stok keluar`);
            return `Kategori "${name}" terhubung dengan ${parts.join(", ")} (total ${total} data). Semua data tersebut akan ikut terhapus permanen. Yakin ingin tetap menghapus?`;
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
      ? `/categories/${encodeURIComponent(currentEditId)}`
      : "/categories/create";
    const method = currentEditId ? "PATCH" : "POST";

    await submitAjaxForm({
      form,
      url,
      method,
      submitBtn,
      errorEl,
      modalId: "category-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan kategori.",
    });
  });
}
