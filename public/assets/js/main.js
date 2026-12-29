const escapeHtml = (value = "") =>
  String(value).replace(
    /[&<>"']/g,
    (char) =>
      ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;",
      })[char],
  );
window.escapeHtml = escapeHtml;

function formatRupiah(amount) {
  return "Rp " + Number(amount || 0).toLocaleString("id-ID");
}
window.formatRupiah = formatRupiah;

function renderIcons() {
  if (typeof icon !== "function") return;
  document.querySelectorAll("[data-icon]").forEach((el) => {
    el.innerHTML = icon(el.dataset.icon, el.dataset.iconClass || "h-5 w-5");
  });
}
window.renderIcons = renderIcons;

function renderRequiredAsterisks(container = document) {
  const fields = container.querySelectorAll(
    "input[required], select[required], textarea[required]",
  );
  fields.forEach((field) => {
    if (field.type === "hidden") return;

    const label =
      field.closest("label") ||
      (field.id ? document.querySelector(`label[for="${field.id}"]`) : null);
    if (!label) return;

    if (
      label.querySelector(".required-asterisk") ||
      label.textContent.includes("*")
    )
      return;

    const star = document.createElement("span");
    star.className = "required-asterisk text-red-500 font-bold ml-1";
    star.textContent = "*";
    star.setAttribute("aria-hidden", "true");

    if (label.contains(field)) {
      const directControlChild = Array.from(label.children).find((child) =>
        child.matches(
          "input, select, textarea, .custom-dropdown, .relative, div",
        ),
      );
      if (directControlChild) {
        directControlChild.before(star);
      } else {
        field.before(star);
      }
    } else {
      label.appendChild(star);
    }
  });
}
window.renderRequiredAsterisks = renderRequiredAsterisks;

function setupPasswordToggle() {
  const toggleBtn = document.getElementById("toggle-password");
  const passwordInput = document.getElementById("password");
  if (!toggleBtn || !passwordInput) return;

  toggleBtn.addEventListener("click", () => {
    const isPassword = passwordInput.type === "password";
    passwordInput.type = isPassword ? "text" : "password";
    toggleBtn.setAttribute("data-icon", isPassword ? "eye-off" : "eye");
    if (typeof renderIcons === "function") {
      renderIcons();
    }
  });
}
window.setupPasswordToggle = setupPasswordToggle;

document.addEventListener("DOMContentLoaded", () => {
  setupPasswordToggle();
});

function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  modal.classList.remove("hidden");
  modal.classList.add("grid");
  document.body.classList.add("overflow-hidden");
  renderIcons();
  renderRequiredAsterisks(modal);
}
window.openModal = openModal;

function closeModal(modalId) {
  const modal =
    typeof modalId === "string" ? document.getElementById(modalId) : modalId;
  if (!modal) return;
  modal.classList.add("hidden");
  modal.classList.remove("grid");

  const openModals = document.querySelectorAll("[data-modal]:not(.hidden)");
  if (openModals.length === 0) {
    document.body.classList.remove("overflow-hidden");
  }
}
window.closeModal = closeModal;

function clearFormFieldErrors(form) {
  if (!form) return;
  form.querySelectorAll("[data-field-error]").forEach((el) => {
    el.textContent = "";
    el.classList.add("hidden");
  });
  form.querySelectorAll(".border-red-500").forEach((el) => {
    el.classList.remove("border-red-500", "!border-red-500");
  });
}
window.clearFormFieldErrors = clearFormFieldErrors;

function applyFormFieldErrors(form, errors) {
  if (!form || !errors) return;
  Object.entries(errors).forEach(([field, msg]) => {
    const input = form.querySelector(`[name="${field}"]`);
    if (input) {
      input.classList.add("!border-red-500");
    }
    const fieldErrorEl = form.querySelector(`[data-field-error="${field}"]`);
    if (fieldErrorEl && msg) {
      fieldErrorEl.textContent = msg;
      fieldErrorEl.classList.remove("hidden");
    }
  });
}
window.applyFormFieldErrors = applyFormFieldErrors;

function parseJsonAttr(el, attr, fallback = null) {
  const raw = el?.getAttribute?.(attr);
  if (!raw) return fallback;
  try {
    return JSON.parse(raw);
  } catch (_) {
    return fallback;
  }
}
window.parseJsonAttr = parseJsonAttr;

function resetFormState(form, errorEl = null) {
  if (!form) return;
  form.reset();
  if (errorEl) {
    errorEl.textContent = "";
    errorEl.classList.add("hidden");
  }
  clearFormFieldErrors(form);
}
window.resetFormState = resetFormState;

function bindFormErrorClear(form) {
  if (!form) return;
  const clearElError = (e) => {
    const el = e.target;
    if (!el || !el.name) return;
    el.classList.remove("!border-red-500");
    const fieldName = el.name.endsWith("[]") ? el.name.slice(0, -2) : el.name;
    const fieldError = form.querySelector(`[data-field-error="${fieldName}"]`);
    if (fieldError) {
      fieldError.textContent = "";
      fieldError.classList.add("hidden");
    }
  };
  form.addEventListener("input", clearElError);
  form.addEventListener("change", clearElError);
}
window.bindFormErrorClear = bindFormErrorClear;

async function submitAjaxForm({
  form,
  url,
  method = "POST",
  body = null,
  submitBtn = null,
  errorEl = null,
  modalId = null,
  loadingText = "Menyimpan...",
  errorMessageFallback = "Terjadi kesalahan saat memproses data.",
  onSuccess = null,
}) {
  if (!form) return false;

  submitBtn = submitBtn || form.querySelector('button[type="submit"]');
  errorEl =
    errorEl ||
    form.querySelector('[id$="-error"]') ||
    form.querySelector(".form-error");

  const originalBtnText = submitBtn ? submitBtn.textContent : "Simpan";
  if (submitBtn) {
    submitBtn.disabled = true;
    submitBtn.textContent = loadingText;
  }
  if (errorEl) {
    errorEl.textContent = "";
    errorEl.classList.add("hidden");
  }
  clearFormFieldErrors(form);

  try {
    const fetchOptions = { method };

    if (body) {
      fetchOptions.body = body;
    } else if (method.toUpperCase() === "PATCH") {
      const formData = new FormData(form);
      fetchOptions.headers = {
        "Content-Type": "application/x-www-form-urlencoded",
      };
      fetchOptions.body = new URLSearchParams(formData).toString();
    } else {
      fetchOptions.body = new FormData(form);
    }

    const res = await fetch(url, fetchOptions);

    if (!res.ok) {
      const contentType = res.headers.get("Content-Type") || "";
      const rawText = await res.text();
      let handledJson = false;

      if (contentType.includes("application/json")) {
        try {
          const data = JSON.parse(rawText);
          handledJson = true;
          if (data.message && errorEl) {
            errorEl.textContent = data.message;
            errorEl.classList.remove("hidden");
          }
          if (data.errors && typeof data.errors === "object") {
            applyFormFieldErrors(form, data.errors);
          }
        } catch (_) {}
      }

      if (!handledJson && errorEl) {
        errorEl.textContent = rawText || errorMessageFallback;
        errorEl.classList.remove("hidden");
      }
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = originalBtnText;
      }
      return false;
    }

    if (modalId) {
      closeModal(modalId);
    }

    if (typeof onSuccess === "function") {
      onSuccess(res);
    } else {
      window.location.reload();
    }
    return true;
  } catch (err) {
    if (errorEl) {
      errorEl.textContent = "Gagal menghubungi server. Periksa koneksi Anda.";
      errorEl.classList.remove("hidden");
    }
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.textContent = originalBtnText;
    }
    return false;
  }
}
window.submitAjaxForm = submitAjaxForm;

function showConfirmModal({
  title = "Hapus data?",
  message = "Apakah Anda yakin ingin menghapus data ini?",
  confirmText = "Ya, Hapus",
  onConfirm,
}) {
  const modal = document.getElementById("confirm-modal");
  if (!modal) {
    if (confirm(message)) {
      if (typeof onConfirm === "function") onConfirm();
    }
    return;
  }

  const titleEl = modal.querySelector("[data-confirm-title]");
  const messageEl = modal.querySelector("[data-confirm-message]");
  const submitBtn = modal.querySelector("[data-confirm-submit]");
  const cancelBtn = modal.querySelector("[data-confirm-cancel]");

  if (titleEl) titleEl.textContent = title;
  if (messageEl) messageEl.textContent = message;

  if (submitBtn) {
    submitBtn.textContent = confirmText;
    submitBtn.onclick = (e) => {
      e.preventDefault();
      if (typeof onConfirm === "function") onConfirm();
      closeModal("confirm-modal");
    };
  }

  if (cancelBtn) {
    cancelBtn.onclick = () => closeModal("confirm-modal");
  }

  openModal("confirm-modal");
}
window.showConfirmModal = showConfirmModal;

function confirmTwoStepDelete({
  url,
  title,
  message,
  cascadeTitle,
  buildCascadeMessage,
  fallbackError = "Gagal menghapus data.",
}) {
  const executeDelete = async (force = false) => {
    try {
      const targetUrl = force
        ? `${url}${url.includes("?") ? "&" : "?"}force=1`
        : url;
      const res = await fetch(targetUrl, { method: "DELETE" });

      if (res.status === 409 && !force) {
        const ct = res.headers.get("Content-Type") || "";
        if (ct.includes("application/json")) {
          const payload = await res.json();
          if (payload?.requires_confirm && payload?.counts) {
            showConfirmModal({
              title: cascadeTitle,
              message: buildCascadeMessage(payload.counts),
              confirmText: "Ya, Tetap Hapus",
              onConfirm: () => executeDelete(true),
            });
            return;
          }
        }
      }

      if (!res.ok) {
        const errorText = await res.text();
        showToast(errorText || fallbackError, "error");
        return;
      }

      window.location.reload();
    } catch (err) {
      showToast("Terjadi kesalahan koneksi ke server.", "error");
    }
  };

  showConfirmModal({
    title,
    message,
    confirmText: "Ya, Hapus",
    onConfirm: () => executeDelete(false),
  });
}
window.confirmTwoStepDelete = confirmTwoStepDelete;

function showToast(message, type = "success", duration = 3500) {
  let container = document.getElementById("toast-container");
  if (!container) {
    container = document.createElement("div");
    container.id = "toast-container";
    container.className =
      "fixed top-5 right-5 z-[9999] flex flex-col gap-2.5 pointer-events-none max-w-sm w-full px-4 sm:px-0";
    container.setAttribute("aria-live", "polite");
    document.body.appendChild(container);
  }

  const toast = document.createElement("div");
  toast.className =
    "pointer-events-auto flex items-center gap-3 w-full rounded-2xl bg-white p-3.5 shadow-[0_12px_30px_rgba(0,0,0,0.1)] border border-[#e5e9e6] transition-all duration-300 transform translate-y-2 opacity-0 select-none";

  let iconHtml = "";
  let badgeClass = "";

  if (type === "success") {
    badgeClass = "bg-[#eaf5ee] text-[#176b3a]";
    iconHtml = typeof icon === "function" ? icon("check", "h-4 w-4") : "✓";
  } else if (type === "error") {
    badgeClass = "bg-[#fdeeed] text-[#d93025]";
    iconHtml = typeof icon === "function" ? icon("x", "h-4 w-4") : "✕";
  } else if (type === "warning") {
    badgeClass = "bg-[#fef7e0] text-[#b06000]";
    iconHtml = typeof icon === "function" ? icon("bell", "h-4 w-4") : "!";
  } else {
    badgeClass = "bg-[#eaf1f6] text-[#46708f]";
    iconHtml = typeof icon === "function" ? icon("bell", "h-4 w-4") : "i";
  }

  toast.innerHTML = `
        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl ${badgeClass}">
            ${iconHtml}
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-[#17211b] leading-snug break-words">${escapeHtml(message)}</p>
        </div>
        <button type="button" class="shrink-0 p-1 text-[#8c948e] hover:text-[#17211b] transition-colors rounded-lg hover:bg-[#f2f4f2]" aria-label="Tutup notifikasi">
            ${typeof icon === "function" ? icon("x", "h-3.5 w-3.5") : "×"}
        </button>
    `;

  const closeBtn = toast.querySelector("button");
  let timer = null;
  const dismiss = () => {
    if (timer) clearTimeout(timer);
    toast.classList.add("opacity-0", "translate-x-4");
    setTimeout(() => toast.remove(), 300);
  };

  if (closeBtn) closeBtn.addEventListener("click", dismiss);

  timer = setTimeout(dismiss, duration);
  toast.addEventListener("mouseenter", () => clearTimeout(timer));
  toast.addEventListener("mouseleave", () => {
    timer = setTimeout(dismiss, 1500);
  });

  container.appendChild(toast);

  requestAnimationFrame(() => {
    toast.classList.remove("opacity-0", "translate-y-2");
    toast.classList.add("opacity-100", "translate-y-0");
  });
}
window.showToast = showToast;

function initGlobalLayout() {
  const sidebar = document.getElementById("sidebar");
  const sidebarBackdrop = document.getElementById("sidebar-backdrop");
  const openSidebarBtn = document.getElementById("open-sidebar");

  if (openSidebarBtn && sidebar && sidebarBackdrop) {
    openSidebarBtn.addEventListener("click", () => {
      sidebar.classList.remove("-translate-x-full");
      sidebarBackdrop.classList.remove("hidden");
    });

    sidebarBackdrop.addEventListener("click", () => {
      sidebar.classList.add("-translate-x-full");
      sidebarBackdrop.classList.add("hidden");
    });
  }

  const logoutBtn = document.getElementById("logout-button");
  const cancelLogoutBtn = document.getElementById("cancel-logout");
  if (logoutBtn) {
    logoutBtn.addEventListener("click", (e) => {
      e.preventDefault();
      openModal("logout-modal");
    });
  }
  if (cancelLogoutBtn) {
    cancelLogoutBtn.addEventListener("click", () => closeModal("logout-modal"));
  }

  const notifBtn = document.getElementById("notification-button");
  const notifPanel = document.getElementById("notification-panel");
  if (notifBtn && notifPanel) {
    notifBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      notifPanel.classList.toggle("hidden");
    });

    document.addEventListener("click", (e) => {
      if (!notifPanel.contains(e.target) && !notifBtn.contains(e.target)) {
        notifPanel.classList.add("hidden");
      }
    });
  }

  document.addEventListener("click", (event) => {
    const target = event.target.closest(
      "button, [data-modal], [data-close-modal]",
    );
    if (!target) return;

    if (target.hasAttribute("data-modal") && target === event.target) {
      closeModal(target.id);
    } else if (target.hasAttribute("data-close-modal")) {
      const modalTarget =
        target.getAttribute("data-close-modal") ||
        target.closest("[data-modal]");
      if (modalTarget) {
        closeModal(modalTarget);
      }
    } else if (target.hasAttribute("data-close-product")) {
      closeModal("product-modal");
    } else if (target.hasAttribute("data-close-employee")) {
      closeModal("employee-modal");
    } else if (target.hasAttribute("data-close-supplier")) {
      closeModal("supplier-modal");
    } else if (target.hasAttribute("data-close-stock")) {
      closeModal("stock-modal");
    } else if (target.hasAttribute("data-close-category")) {
      closeModal("category-modal");
    } else if (target.hasAttribute("data-confirm-cancel")) {
      closeModal("confirm-modal");
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      document
        .querySelectorAll("[data-modal]:not(.hidden)")
        .forEach((modal) => {
          closeModal(modal.id);
        });
    }
  });
}
window.initGlobalLayout = initGlobalLayout;

function syncProductDropdown(container) {
  if (!container) return;
  const activeClasses = ["bg-brand-soft", "text-brand", "font-semibold"];
  const inactiveClasses = ["text-ink-secondary", "hover:bg-surface-subtle"];
  const label = container.querySelector("[data-pd-label]");
  const defaultLabel = container.dataset.pdDefaultLabel || "Pilih Produk";
  const isMultiple = container.dataset.pdMultiple === "1";

  if (isMultiple) {
    const items = container.querySelectorAll("[data-pd-item]");
    const selectedNames = [];

    items.forEach((item) => {
      const cb = item.querySelector("[data-pd-checkbox]");
      const checked = !!(cb && cb.checked);
      if (checked) {
        selectedNames.push(item.dataset.name || cb.dataset.name || "");
      }
      item.classList.remove(...activeClasses, ...inactiveClasses);
      item.classList.add(...(checked ? activeClasses : inactiveClasses));
    });

    if (label) {
      if (selectedNames.length === 0) {
        label.textContent = defaultLabel;
      } else if (selectedNames.length === 1) {
        label.textContent = selectedNames[0];
      } else {
        label.textContent = `${selectedNames.length} produk dipilih`;
      }
    }
    return;
  }

  const input = container.querySelector("[data-pd-input]");
  const currentValue = input ? input.value : "";
  const items = container.querySelectorAll("[data-pd-item]");
  let matchedName = defaultLabel;

  items.forEach((item) => {
    const isSelected = (item.dataset.value ?? "") === currentValue;
    if (isSelected) matchedName = item.dataset.name || defaultLabel;
    item.classList.remove(...activeClasses, ...inactiveClasses);
    item.classList.add(...(isSelected ? activeClasses : inactiveClasses));
  });

  if (label) label.textContent = matchedName;
}
window.syncProductDropdown = syncProductDropdown;

function initProductDropdowns(root = document) {
  const containers = root.querySelectorAll("[data-product-dropdown]");
  if (!containers.length) return;

  const activeClasses = ["bg-brand-soft", "text-brand", "font-semibold"];
  const inactiveClasses = ["text-ink-secondary", "hover:bg-surface-subtle"];
  const closeAll = (except = null) => {
    document.querySelectorAll("[data-product-dropdown]").forEach((el) => {
      if (el === except) return;
      const m = el.querySelector("[data-pd-menu]");
      const a = el.querySelector("[data-pd-arrow]");
      if (m) m.classList.add("hidden");
      if (a) a.classList.remove("rotate-180");
    });
  };

  containers.forEach((container) => {
    if (container.dataset.pdBound === "1") return;
    container.dataset.pdBound = "1";

    const isMultiple = container.dataset.pdMultiple === "1";
    const btn = container.querySelector("[data-pd-btn]");
    const menu = container.querySelector("[data-pd-menu]");
    const arrow = container.querySelector("[data-pd-arrow]");
    const label = container.querySelector("[data-pd-label]");
    const input = container.querySelector("[data-pd-input]");
    const search = container.querySelector("[data-pd-search]");
    const clearBtn = container.querySelector("[data-pd-clear]");
    const emptyState = container.querySelector("[data-pd-empty]");
    const items = container.querySelectorAll("[data-pd-item]");

    const filterItems = (query) => {
      const q = (query || "").toLowerCase().trim();
      let visible = 0;

      items.forEach((item) => {
        const isAll = item.dataset.alwaysShow === "1";
        const name = (item.dataset.name || "").toLowerCase();
        const code = (item.dataset.code || "").toLowerCase();
        const match = isAll ? !q : !q || name.includes(q) || code.includes(q);
        item.classList.toggle("hidden", !match);
        if (match) visible++;
      });

      if (emptyState) emptyState.classList.toggle("hidden", visible > 0);
      if (clearBtn) clearBtn.classList.toggle("hidden", !q);
    };

    const open = () => {
      closeAll(container);
      if (!menu) return;
      menu.classList.remove("hidden");
      if (arrow) arrow.classList.add("rotate-180");
      if (search) {
        search.value = "";
        filterItems("");
        setTimeout(() => search.focus(), 50);
      }
    };

    const close = () => {
      if (!menu) return;
      menu.classList.add("hidden");
      if (arrow) arrow.classList.remove("rotate-180");
    };

    if (btn) {
      btn.addEventListener("click", (e) => {
        e.stopPropagation();
        menu && menu.classList.contains("hidden") ? open() : close();
      });
    }

    if (search) {
      search.addEventListener("input", (e) => filterItems(e.target.value));
      search.addEventListener("click", (e) => e.stopPropagation());
    }

    if (clearBtn) {
      clearBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        if (search) {
          search.value = "";
          search.focus();
          filterItems("");
        }
      });
    }

    if (isMultiple) {
      container.querySelectorAll("[data-pd-checkbox]").forEach((cb) => {
        cb.addEventListener("change", () => syncProductDropdown(container));
      });
      return;
    }

    items.forEach((item) => {
      item.addEventListener("click", (e) => {
        e.stopPropagation();
        const value = item.dataset.value ?? "";
        const name = item.dataset.name || "";

        if (label) label.textContent = name;
        if (input) {
          input.value = value;
          input.dispatchEvent(new Event("change", { bubbles: true }));
        }

        items.forEach((other) => {
          const isSelected = other === item;
          other.classList.remove(...activeClasses, ...inactiveClasses);
          other.classList.add(...(isSelected ? activeClasses : inactiveClasses));
        });

        close();
      });
    });
  });

  if (!window.__pdGlobalBound) {
    window.__pdGlobalBound = true;
    document.addEventListener("click", (e) => {
      if (!e.target.closest("[data-product-dropdown]")) {
        closeAll();
      }
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") closeAll();
    });
  }
}
window.initProductDropdowns = initProductDropdowns;

document.addEventListener("DOMContentLoaded", () => {
  renderIcons();
  renderRequiredAsterisks();
  initGlobalLayout();
  initProductDropdowns();
});
