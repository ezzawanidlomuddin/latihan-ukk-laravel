function initMyDataTable(options) {
  const tableId = options.tableId || "table1";
  const tableEl = document.getElementById(tableId);
  if (!tableEl) return;

  // Hitung jumlah kolom untuk menonaktifkan sorting pada kolom terakhir (Aksi)
  const columnCount = tableEl.querySelector("thead tr").children.length;
  const lastColumnIndex = columnCount - 1;

  let dataTable = new simpleDatatables.DataTable(tableEl, {
    searchable: true,
    fixedHeight: true,
    perPage: 10,
    columns: [{ select: lastColumnIndex, sortable: false }],
  });

  function adaptPageDropdown() {
    const selector = dataTable.wrapper.querySelector(".dataTable-selector");
    if (selector) {
      selector.parentNode.parentNode.insertBefore(
        selector,
        selector.parentNode,
      );
      selector.classList.add("form-select");

      const isFirefox = typeof InstallTrigger !== "undefined";
      if (isFirefox) {
        createCustomDropdown(selector);
      } else {
        selector.style.backgroundColor = "#1b1b29";
        selector.style.color = "#ffffff";
        selector.style.borderColor = "#2b2b40";
      }
    }
  }

  function createCustomDropdown(originalSelect) {
    originalSelect.style.display = "none";
    const currentValue = originalSelect.value;
    const currentText =
      originalSelect.options[originalSelect.selectedIndex].text;
    const customDropdown = document.createElement("div");
    customDropdown.className = "custom-datatable-dropdown";
    customDropdown.style.cssText =
      "position: relative; display: inline-block; width: auto; min-width: 80px;";

    const button = document.createElement("button");
    button.type = "button";
    button.className = "form-select custom-dropdown-btn";
    button.textContent = currentText;
    button.style.cssText =
      "background-color: #1b1b29 !important; color: #ffffff !important; border: 1px solid #2b2b40 !important; padding: 0.375rem 2.25rem 0.375rem 0.75rem; border-radius: 0.375rem; cursor: pointer; width: 100%; text-align: left; position: relative; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 0.5rem center; background-size: 16px 12px;";

    const menu = document.createElement("div");
    menu.className = "custom-dropdown-menu";
    menu.style.cssText =
      "display: none; position: absolute; top: 100%; left: 0; right: 0; background-color: #1b1b29; border: 1px solid #2b2b40; border-radius: 0.375rem; margin-top: 0.25rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3); z-index: 1000; max-height: 200px; overflow-y: auto;";

    Array.from(originalSelect.options).forEach((option) => {
      const item = document.createElement("div");
      item.className = "custom-dropdown-item";
      item.textContent = option.text;
      item.dataset.value = option.value;
      item.style.cssText =
        "padding: 0.5rem 0.75rem; cursor: pointer; color: #ffffff; background-color: #1b1b29; transition: background-color 0.15s;";
      if (option.value === currentValue) {
        item.style.backgroundColor = "#2a2a40";
        item.style.fontWeight = "600";
      }
      item.addEventListener("mouseenter", function () {
        this.style.backgroundColor = "#3a3a50";
      });
      item.addEventListener("mouseleave", function () {
        this.style.backgroundColor =
          this.dataset.value !== originalSelect.value ? "#1b1b29" : "#2a2a40";
      });
      item.addEventListener("click", function () {
        originalSelect.value = this.dataset.value;
        originalSelect.dispatchEvent(new Event("change"));
        button.textContent = this.textContent;
        menu.querySelectorAll(".custom-dropdown-item").forEach((i) => {
          i.style.fontWeight = "normal";
          i.style.backgroundColor = "#1b1b29";
        });
        this.style.fontWeight = "600";
        this.style.backgroundColor = "#2a2a40";
        menu.style.display = "none";
      });
      menu.appendChild(item);
    });

    button.addEventListener("click", (e) => {
      e.stopPropagation();
      menu.style.display = menu.style.display === "block" ? "none" : "block";
    });
    document.addEventListener("click", (e) => {
      if (!customDropdown.contains(e.target)) menu.style.display = "none";
    });

    customDropdown.appendChild(button);
    customDropdown.appendChild(menu);
    originalSelect.parentNode.insertBefore(
      customDropdown,
      originalSelect.nextSibling,
    );
  }

  function adaptPagination() {
    const paginations = dataTable.wrapper.querySelectorAll(
      "ul.dataTable-pagination-list",
    );
    paginations.forEach((p) =>
      p.classList.add("pagination", "pagination-primary"),
    );
    dataTable.wrapper
      .querySelectorAll("ul.dataTable-pagination-list li")
      .forEach((li) => li.classList.add("page-item"));
    dataTable.wrapper
      .querySelectorAll("ul.dataTable-pagination-list li a")
      .forEach((a) => a.classList.add("page-link"));
  }

  dataTable.on("datatable.init", function () {
    adaptPageDropdown();
    adaptPagination();

    const topWrapper = dataTable.wrapper.querySelector(".dataTable-top");
    const searchWrapper = dataTable.wrapper.querySelector(".dataTable-search");

    if (topWrapper) {
      topWrapper.style.display = "flex";
      topWrapper.style.justifyContent = "space-between";
      topWrapper.style.alignItems = "center";
    }

    // Jika opsi filter diberikan (untuk Data Barang)
    if (options.filterId && searchWrapper && topWrapper) {
      const filterSelect = document.getElementById(options.filterId);
      if (filterSelect) {
        const rightContainer = document.createElement("div");
        rightContainer.style.display = "flex";
        rightContainer.style.gap = "10px";
        rightContainer.style.alignItems = "center";
        filterSelect.classList.remove("d-none");
        rightContainer.appendChild(filterSelect);
        rightContainer.appendChild(searchWrapper);
        topWrapper.appendChild(rightContainer);
      }
    }
  });

  dataTable.on("datatable.update", adaptPagination);
  dataTable.on("datatable.page", adaptPagination);

  // Filter Logic Event
  if (options.filterId && options.filterColIndex !== undefined) {
    document
      .getElementById(options.filterId)
      .addEventListener("change", function () {
        const filterValue = this.value.toLowerCase();
        const rows = document.querySelectorAll(`#${tableId} tbody tr`);
        rows.forEach((row) => {
          const cell = row.cells[options.filterColIndex];
          if (cell) {
            const text = cell.textContent.toLowerCase();
            row.style.display =
              filterValue === "" || text.includes(filterValue) ? "" : "none";
          }
        });
      });
  }

  // Export PDF Logic Event
  if (options.pdfBtnId) {
    document
      .getElementById(options.pdfBtnId)
      .addEventListener("click", function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        doc.setFontSize(16);
        doc.text(options.pdfTitle, 14, 15);
        doc.setFontSize(10);
        doc.text("Tanggal: " + new Date().toLocaleDateString("id-ID"), 14, 22);

        const table = document.getElementById(tableId);
        const headers = Array.from(table.querySelectorAll("thead th"))
          .slice(0, -1)
          .map((c) => c.textContent.trim());
        const data = [];

        table.querySelectorAll("tbody tr").forEach((row) => {
          if (row.style.display !== "none") {
            const rowData = Array.from(row.querySelectorAll("td"))
              .slice(0, -1)
              .map((c) => c.textContent.trim());
            if (rowData.length > 0) data.push(rowData);
          }
        });

        doc.autoTable({
          head: [headers],
          body: data,
          startY: 28,
          styles: { fontSize: 9 },
          headStyles: { fillColor: [50, 69, 209] },
        });
        doc.save(options.pdfFilename);
      });
  }

  return dataTable;
}
