(() => {
  const PAGE_SIZE = 6;
  const STORAGE_KEY = "stokku-app";

  const defaultUser = {
    id: "usr-owner",
    name: "Pemilik Toko",
    email: "owner@stokku.id",
    phone: "081234567890",
    role: "Pemilik",
  };

  const defaultEmployees = [
    { id: "usr-owner", name: "Pemilik Toko", email: "owner@stokku.id", phone: "081234567890", role: "Pemilik" },
    { id: "usr-1", name: "Rina Kasir", email: "rina@stokku.id", phone: "081234567891", role: "Karyawan" },
    { id: "usr-2", name: "Dimas Gudang", email: "dimas@stokku.id", phone: "081234567892", role: "Karyawan" },
  ];

  const readStoredData = () => {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (!raw) {
        return { user: defaultUser, employees: defaultEmployees };
      }
      const parsed = JSON.parse(raw);
      return {
        user: { ...defaultUser, ...(parsed.user ?? {}) },
        employees: Array.isArray(parsed.employees) && parsed.employees.length ? parsed.employees : defaultEmployees,
      };
    } catch (error) {
      return { user: defaultUser, employees: defaultEmployees };
    }
  };

  const state = readStoredData();

  const escapeHtml = (value = "") => String(value).replace(/[&<>\"']/g, (char) => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;",
  }[char]));

  const initials = (name = "") => name.split(" ").filter(Boolean).slice(0, 2).map((part) => part[0]).join("").toUpperCase() || "ST";

  const renderPagination = (container, totalItems, currentPage, onPageChange) => {
    if (!container) return;
    const totalPages = Math.max(1, Math.ceil(totalItems / PAGE_SIZE));
    const safePage = Math.min(Math.max(1, currentPage), totalPages);

    container.innerHTML = `
      <span>Halaman ${safePage} dari ${totalPages}</span>
      <div class="flex items-center gap-2">
        <button type="button" class="rounded-lg border border-[#dde2de] px-2.5 py-1.5 ${safePage === 1 ? 'cursor-not-allowed opacity-50' : ''}" data-page="prev" ${safePage === 1 ? 'disabled' : ''}>Sebelumnya</button>
        <button type="button" class="rounded-lg border border-[#dde2de] px-2.5 py-1.5 ${safePage === totalPages ? 'cursor-not-allowed opacity-50' : ''}" data-page="next" ${safePage === totalPages ? 'disabled' : ''}>Berikutnya</button>
      </div>
    `;

    const prev = container.querySelector('[data-page="prev"]');
    const next = container.querySelector('[data-page="next"]');
    prev?.addEventListener("click", () => onPageChange(Math.max(1, safePage - 1)));
    next?.addEventListener("click", () => onPageChange(Math.min(totalPages, safePage + 1)));
  };

  const saveData = () => {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  };

  const setUser = (nextUser) => {
    state.user = { ...state.user, ...nextUser };
    saveData();
  };

  const openModal = (modalId) => {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.remove("hidden");
    modal.classList.add("flex");
  };

  const closeModal = (modalId) => {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  };

  const showConfirm = ({ message, onConfirm }) => {
    const title = document.querySelector("[data-confirm-title]");
    const content = document.querySelector("[data-confirm-message]");
    const submit = document.querySelector("[data-confirm-submit]");
    const cancel = document.querySelector("[data-confirm-cancel]");

    if (!title || !content || !submit || !cancel) return;

    title.textContent = "Hapus data?";
    content.textContent = message;
    submit.onclick = () => {
      onConfirm?.();
      closeModal("confirm-modal");
    };
    cancel.onclick = () => closeModal("confirm-modal");
    openModal("confirm-modal");
  };

  const hashPassword = async (password) => {
    const encoder = new TextEncoder();
    const data = encoder.encode(password);
    const hashBuffer = await crypto.subtle.digest("SHA-256", data);
    return Array.from(new Uint8Array(hashBuffer)).map((byte) => byte.toString(16).padStart(2, "0")).join("");
  };

  const initPage = (label, options = {}) => {
    const currentUser = state.user || defaultUser;
    const pageLabel = document.getElementById("page-label");
    const userRole = document.getElementById("user-role");
    const profileName = document.getElementById("profile-name");
    const profileRole = document.getElementById("profile-role");
    const initialsEl = document.getElementById("profile-initials");

    if (pageLabel) pageLabel.textContent = label;
    if (userRole) userRole.textContent = currentUser.role;
    if (profileName) profileName.textContent = currentUser.name;
    if (profileRole) profileRole.textContent = currentUser.role;
    if (initialsEl) initialsEl.textContent = initials(currentUser.name);

    if (options.ownerOnly && currentUser.role !== "Pemilik") {
      return false;
    }

    return true;
  };

  if (initPage("Karyawan", { ownerOnly: true })) {
    const search = document.querySelector("#employee-search");
    const tableBody = document.querySelector("#employee-rows");
    const empty = document.querySelector("#employee-empty");
    const pagination = document.querySelector("#employee-pagination");
    const form = document.querySelector("#employee-form");
    const error = document.querySelector("#employee-error");
    let editIndex = null;
    let page = 1;

    const render = () => {
      const term = search?.value.trim().toLowerCase() ?? "";
      const filtered = state.employees.filter((employee) => employee.name.toLowerCase().includes(term));
      page = Math.min(page, Math.max(1, Math.ceil(filtered.length / PAGE_SIZE || 1)));

      if (!tableBody) return;

      tableBody.innerHTML = filtered.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE).map((employee) => {
        const index = state.employees.indexOf(employee);
        const canDelete = employee.id !== state.user.id && !(employee.role === "Pemilik" && state.employees.filter((account) => account.role === "Pemilik").length === 1);
        return `
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-full bg-[#eaf5ee] text-[10px] font-bold text-[#176b3a]">${escapeHtml(initials(employee.name))}</div>
                <div>
                  <b>${escapeHtml(employee.name)}</b><br>
                  <small>${escapeHtml(employee.email)}</small>
                </div>
              </div>
            </td>
            <td>${escapeHtml(employee.phone)}</td>
            <td>${escapeHtml(employee.role)}</td>
            <td>
              <div class="flex gap-2">
                <button type="button" data-edit="${index}" class="table-action">Ubah</button>
                ${canDelete ? `<button type="button" data-delete="${index}" class="table-action !text-red-600">Hapus</button>` : ""}
              </div>
            </td>
          </tr>
        `;
      }).join("");

      empty?.classList.toggle("hidden", filtered.length > 0);
      renderPagination(pagination, filtered.length, page, (nextPage) => {
        page = nextPage;
        render();
      });

      tableBody.querySelectorAll("[data-edit]").forEach((button) => button.addEventListener("click", () => openEmployee(Number(button.dataset.edit))));
      tableBody.querySelectorAll("[data-delete]").forEach((button) => button.addEventListener("click", () => deleteEmployee(Number(button.dataset.delete))));
    };

    const openEmployee = (index = null) => {
      editIndex = index;
      const employee = index === null ? null : state.employees[index];
      form.reset();
      error.classList.add("hidden");
      const modalTitle = document.querySelector("#employee-modal-title");
      const employeeName = document.querySelector("#employee-name");
      const employeeEmail = document.querySelector("#employee-email");
      const employeePhone = document.querySelector("#employee-phone");
      const employeePassword = document.querySelector("#employee-password");

      if (modalTitle) modalTitle.textContent = employee ? "Ubah Karyawan" : "Tambah Karyawan";
      if (employeeName) employeeName.value = employee?.name ?? "";
      if (employeeEmail) employeeEmail.value = employee?.email ?? "";
      if (employeePhone) employeePhone.value = employee?.phone ?? "";
      if (employeePassword) employeePassword.required = index === null || !employee?.credentialHash;
      openModal("employee-modal");
    };

    const deleteEmployee = (index) => {
      const employee = state.employees[index];
      if (!employee) return;
      showConfirm({
        message: `Apakah Anda yakin ingin menghapus ${employee.name}? Data yang sudah dihapus tidak dapat dikembalikan.`,
        onConfirm: () => {
          state.employees.splice(index, 1);
          saveData();
          render();
        },
      });
    };

    form?.addEventListener("submit", async (event) => {
      event.preventDefault();
      const data = new FormData(form);
      const name = String(data.get("name") ?? "").trim();
      const email = String(data.get("email") ?? "").trim();
      const phone = String(data.get("phone") ?? "").trim();
      const password = String(data.get("password") ?? "");
      const existing = editIndex === null ? null : state.employees[editIndex];
      const role = existing?.role ?? "Karyawan";
      let message = "";

      if (!name) message = "Nama lengkap wajib diisi.";
      else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) message = "Format email tidak valid.";
      else if (!/^[0-9\s\-+()]{8,15}$/.test(phone)) message = "Nomor telepon tidak valid.";
      else if ((editIndex === null && !password) || (password && password.length < 8)) message = "Kata sandi minimal 8 karakter.";
      else if (state.employees.some((employee, index) => employee.email.toLowerCase() === email.toLowerCase() && index !== editIndex)) message = "Email sudah digunakan. Silakan gunakan email lain.";

      if (message) {
        error.textContent = message;
        error.classList.remove("hidden");
        return;
      }

      const employee = {
        id: existing?.id ?? `usr-${crypto.randomUUID()}`,
        name,
        email,
        phone,
        role,
        credentialHash: password ? await hashPassword(password) : existing?.credentialHash,
      };

      if (editIndex === null) state.employees.unshift(employee);
      else state.employees[editIndex] = employee;

      if (employee.id === state.user.id) {
        setUser({ id: employee.id, name, email, role });
      }

      saveData();
      closeModal("employee-modal");
      page = 1;
      render();
    });

    document.querySelector("#add-employee")?.addEventListener("click", () => openEmployee());
    document.querySelectorAll("[data-close-employee]").forEach((button) => button.addEventListener("click", () => closeModal("employee-modal")));
    search?.addEventListener("input", () => {
      page = 1;
      render();
    });
    render();
  }
})();