document.addEventListener("DOMContentLoaded", function () {
  // Auto-hide alerts after 5 seconds
  var alerts = document.querySelectorAll(".alert");
  alerts.forEach(function (a) {
    setTimeout(function () {
      if (a && a.parentNode) {
        a.style.transition = "opacity 0.4s ease";
        a.style.opacity = "0";
        setTimeout(function () {
          try {
            a.parentNode.removeChild(a);
          } catch (e) {}
        }, 400);
      }
    }, 5000);
  });

  // Table search/filter
  function normalizeText(s) {
    return (s || "").toString().toLowerCase();
  }

  var searches = document.querySelectorAll(".table-search");
  searches.forEach(function (input) {
    var table = input.closest("div").querySelector("table");
    if (!table) return;
    var tbody = table.querySelector("tbody");
    var rows = Array.from(tbody.querySelectorAll("tr"));

    var lastTimeout = null;
    input.addEventListener("input", function (e) {
      var q = normalizeText(e.target.value);
      clearTimeout(lastTimeout);
      lastTimeout = setTimeout(function () {
        rows.forEach(function (r) {
          var text = normalizeText(r.textContent);
          r.style.display = text.indexOf(q) !== -1 ? "" : "none";
        });
      }, 150);
    });
  });

  // Modal dialog for delete confirmation (and toast)
  var activeFormToDelete = null;
  function createModal() {
    var backdrop = document.createElement("div");
    backdrop.className = "modal-backdrop";
    backdrop.style.display = "none";

    var modal = document.createElement("div");
    modal.className = "modal";
    modal.innerHTML =
      "<h3>Konfirmasi Hapus</h3>" +
      "<p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.</p>" +
      '<div class="modal-actions">' +
      '<button class="btn btn-ghost" id="modal-cancel">Batal</button>' +
      '<button class="btn btn-danger" id="modal-confirm">Hapus</button>' +
      "</div>";

    backdrop.appendChild(modal);
    document.body.appendChild(backdrop);

    var cancel = modal.querySelector("#modal-cancel");
    cancel.addEventListener("click", function () {
      backdrop.style.display = "none";
      activeFormToDelete = null;
    });

    var confirm = modal.querySelector("#modal-confirm");
    confirm.addEventListener("click", function () {
      if (activeFormToDelete) {
        activeFormToDelete.submit();
        activeFormToDelete = null;
      }
      backdrop.style.display = "none";
    });
    return backdrop;
  }

  var modalEl = createModal();

  // Intercept forms with delete buttons and show modal instead
  var forms = document.querySelectorAll("form");
  forms.forEach(function (f) {
    var delBtn = f.querySelector("button.btn-danger");
    if (delBtn) {
      f.addEventListener("submit", function (e) {
        var submitter = e.submitter || document.activeElement;
        if (
          submitter &&
          submitter.classList &&
          submitter.classList.contains("btn-danger")
        ) {
          e.preventDefault();
          activeFormToDelete = f;
          modalEl.style.display = "flex";
        }
      });
    }
  });

  // Toast helper
  function showToast(message, type) {
    var toastRoot = document.querySelector(".toast");
    if (!toastRoot) {
      toastRoot = document.createElement("div");
      toastRoot.className = "toast";
      document.body.appendChild(toastRoot);
    }
    var item = document.createElement("div");
    item.className = "item";
    item.innerHTML =
      '<div style="font-weight:700">' +
      (type ? type.toUpperCase() + ": " : "") +
      '</div><div style="margin-top:6px">' +
      message +
      "</div>";
    toastRoot.appendChild(item);
    setTimeout(function () {
      item.style.transition = "opacity 0.4s";
      item.style.opacity = "0";
      setTimeout(function () {
        try {
          toastRoot.removeChild(item);
        } catch (e) {}
      }, 400);
    }, 3500);
  }

  // Row hover highlight
  var tables = document.querySelectorAll("table");
  tables.forEach(function (t) {
    t.addEventListener("mouseover", function (e) {
      var tr = e.target.closest("tr");
      if (tr && tr.parentNode.tagName.toLowerCase() === "tbody") {
        tr.style.backgroundColor = "#f7fbff";
      }
    });
    t.addEventListener("mouseout", function (e) {
      var tr = e.target.closest("tr");
      if (tr && tr.parentNode.tagName.toLowerCase() === "tbody") {
        tr.style.backgroundColor = "";
      }
    });
    // Column sorting when click header
    var thead = t.querySelector("thead");
    if (thead) {
      Array.from(thead.querySelectorAll("th")).forEach(function (th, idx) {
        th.addEventListener("click", function () {
          var tbody = t.querySelector("tbody");
          var rows = Array.from(tbody.querySelectorAll("tr")).filter(
            (r) => r.style.display !== "none"
          );
          var asc = th.dataset.sortOrder !== "asc";
          rows.sort(function (a, b) {
            var aText = a.children[idx].innerText.trim();
            var bText = b.children[idx].innerText.trim();
            var aNum = parseFloat(aText.replace(/[^0-9\-\.]/g, ""));
            var bNum = parseFloat(bText.replace(/[^0-9\-\.]/g, ""));
            if (!isNaN(aNum) && !isNaN(bNum)) {
              return asc ? aNum - bNum : bNum - aNum;
            }
            // try date
            var aDate = Date.parse(aText);
            var bDate = Date.parse(bText);
            if (!isNaN(aDate) && !isNaN(bDate)) {
              return asc ? aDate - bDate : bDate - aDate;
            }
            return asc
              ? aText.localeCompare(bText)
              : bText.localeCompare(aText);
          });
          // append sorted
          rows.forEach(function (r) {
            tbody.appendChild(r);
          });
          th.dataset.sortOrder = asc ? "asc" : "desc";
        });
        th.style.cursor = "pointer";
      });
    }
  });

  // Simple client-side form validation: mark required fields
  var formsToValidate = document.querySelectorAll("form");
  formsToValidate.forEach(function (f) {
    f.addEventListener("submit", function (e) {
      var invalid = false;
      var requireds = f.querySelectorAll("[required]");
      requireds.forEach(function (el) {
        if (!el.value || el.value.trim() === "") {
          el.style.boxShadow = "0 6px 18px rgba(239,68,68,0.12)";
          invalid = true;
        } else {
          el.style.boxShadow = "";
        }
      });
      if (invalid) {
        e.preventDefault();
        showToast("Periksa field yang wajib diisi.", "Peringatan");
      }
    });
  });
});
