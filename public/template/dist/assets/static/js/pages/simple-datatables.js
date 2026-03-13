let dataTable = new simpleDatatables.DataTable(
  document.getElementById("table1"),
);
function adaptPageDropdown() {
  const selector = dataTable.wrapper.querySelector(".dataTable-selector");
  if (selector) {
    selector.parentNode.parentNode.insertBefore(selector, selector.parentNode);
    // Tambahkan class form-select dan class text putih bawaan Bootstrap
    selector.classList.add("form-select", "text-white");

    // Paksa CSS inline dengan !important
    selector.style.setProperty("background-color", "#1b1b29", "important");
    selector.style.setProperty("color", "#ffffff", "important");
    selector.style.setProperty("color-scheme", "dark", "important");

    // Hajar semua elemen <option> di dalamnya
    const options = selector.querySelectorAll("option");
    options.forEach((opt) => {
      opt.classList.add("text-white"); // Class Bootstrap
      opt.style.setProperty("background-color", "#1b1b29", "important");
      opt.style.setProperty("color", "#ffffff", "important");
    });
  }
}

// Add bs5 classes to pagination elements
function adaptPagination() {
  const paginations = dataTable.wrapper.querySelectorAll(
    "ul.dataTable-pagination-list",
  );

  for (const pagination of paginations) {
    pagination.classList.add(...["pagination", "pagination-primary"]);
  }

  const paginationLis = dataTable.wrapper.querySelectorAll(
    "ul.dataTable-pagination-list li",
  );

  for (const paginationLi of paginationLis) {
    paginationLi.classList.add("page-item");
  }

  const paginationLinks = dataTable.wrapper.querySelectorAll(
    "ul.dataTable-pagination-list li a",
  );

  for (const paginationLink of paginationLinks) {
    paginationLink.classList.add("page-link");
  }
}

const refreshPagination = () => {
  adaptPagination();
};

// Patch "per page dropdown" and pagination after table rendered
dataTable.on("datatable.init", () => {
  adaptPageDropdown();
  refreshPagination();
});
dataTable.on("datatable.update", refreshPagination);
dataTable.on("datatable.sort", refreshPagination);

// Re-patch pagination after the page was changed
dataTable.on("datatable.page", adaptPagination);
