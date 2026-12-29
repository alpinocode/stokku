document.addEventListener("DOMContentLoaded", () => {
  initEmployeePage();
});

function initEmployeePage() {
  const tableBody = document.getElementById("employee-rows");
  const addBtn = document.getElementById("add-employee");
  const modal = document.getElementById("employee-modal");
  const form = document.getElementById("employee-form");
  if (!modal || !form) return;

  const modalTitle = document.getElementById("employee-modal-title");
  const errorEl = document.getElementById("employee-error");
  const nameInput = document.getElementById("employee-name");
  const emailInput = document.getElementById("employee-email");
  const phoneInput = document.getElementById("employee-phone");
  const passwordInput = document.getElementById("employee-password");
  const submitBtn =
    form.querySelector('button[type="submit"]') ||
    form.querySelector('button:not([type="button"])');

  let currentEditId = null;



  if (addBtn) {
    addBtn.addEventListener("click", () => {
      currentEditId = null;
      resetFormState(form, errorEl);
      if (modalTitle) modalTitle.textContent = "Tambah Karyawan";
      if (passwordInput) passwordInput.required = true;
      openModal("employee-modal");
    });
  }

  function bindRowActions(row) {
    const editBtn = row.querySelector("[data-edit]");
    const deleteBtn = row.querySelector("[data-delete]");

    if (editBtn) {
      editBtn.addEventListener("click", () => {
        currentEditId = editBtn.getAttribute("data-edit") || null;
        resetFormState(form, errorEl);
        if (modalTitle) modalTitle.textContent = "Ubah Karyawan";
        if (passwordInput) passwordInput.required = false;

        const empData = parseJsonAttr(editBtn, "data-employee");

        const name =
          empData?.name || row.querySelector("b")?.textContent.trim() || "";
        const email =
          empData?.email ||
          row.querySelector("small")?.textContent.trim() ||
          "";
        const phone =
          empData?.phone ||
          (row.cells[1]?.textContent.trim() === "-"
            ? ""
            : row.cells[1]?.textContent.trim()) ||
          "";

        if (nameInput) nameInput.value = name;
        if (emailInput) emailInput.value = email;
        if (phoneInput) phoneInput.value = phone;
        if (passwordInput) passwordInput.value = "";

        openModal("employee-modal");
      });
    }

    if (deleteBtn) {
      deleteBtn.addEventListener("click", () => {
        const userId = deleteBtn.getAttribute("data-delete");
        const name =
          deleteBtn.getAttribute("data-name") ||
          row.querySelector("b")?.textContent.trim() ||
          "karyawan ini";

        if (!userId) return;

        confirmTwoStepDelete({
          url: `/employees/${encodeURIComponent(userId)}`,
          title: "Hapus Karyawan?",
          message: `Apakah Anda yakin ingin menghapus akun ${name}? Anggota ini tidak akan lagi memiliki hak akses.`,
          cascadeTitle: "Karyawan Memiliki Data Terkait!",
          fallbackError: "Gagal menghapus karyawan.",
          buildCascadeMessage: ({ stock_ins = 0, stock_outs = 0, total = 0 }) => {
            const parts = [];
            if (stock_ins > 0) parts.push(`${stock_ins} riwayat stok masuk`);
            if (stock_outs > 0) parts.push(`${stock_outs} riwayat stok keluar`);
            return `Akun "${name}" terhubung dengan ${parts.join(", ")} (total ${total} data). Semua data tersebut akan ikut terhapus permanen. Yakin ingin tetap menghapus?`;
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
    const password = passwordInput?.value || "";

    const url = currentEditId
      ? `/employees/${encodeURIComponent(currentEditId)}`
      : "/employees";
    const method = currentEditId ? "PATCH" : "POST";

    let body = null;
    if (currentEditId) {
      const formData = new FormData(form);
      if (!password) {
        formData.delete("password");
      }
      body = new URLSearchParams(formData).toString();
    }

    await submitAjaxForm({
      form,
      url,
      method,
      body,
      submitBtn,
      errorEl,
      modalId: "employee-modal",
      errorMessageFallback: "Terjadi kesalahan saat menyimpan data karyawan.",
    });
  });
}
