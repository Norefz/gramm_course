
const searchInput = document.querySelector(".search-box");
const tagButtons = document.querySelectorAll(".tag-badge");
const cards = document.querySelectorAll(".card");

let activeTags = []; // MULTI-SELECT TAGS


// 2. APPLY FILTER (SEARCH + TAG)
function applyFilter() {
  const searchText = searchInput.value.toLowerCase().trim();

  cards.forEach(card => {
    const title = card.querySelector(".subtitle").textContent.toLowerCase();
    const description = card.querySelector(".description").textContent.toLowerCase();

    // Ambil semua tags di card
    const cardTags = Array.from(card.querySelectorAll(".tech-badge"))
      .map(t => t.classList[1]); // ambil class kedua (html, css, js, dll)

    let matchSearch =
      title.includes(searchText) ||
      description.includes(searchText) ||
      cardTags.some(tag => tag.includes(searchText));

    let matchTag =
      activeTags.length === 0 ||
      activeTags.every(tag => cardTags.includes(tag));

    if (matchSearch && matchTag) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}


// 3. UPDATE URL PARAMETER
function updateURL() {
  const params = new URLSearchParams();

  if (searchInput.value.trim() !== "") {
    params.set("search", searchInput.value.trim());
  }

  if (activeTags.length > 0) {
    params.set("tags", activeTags.join(","));
  }

  const newURL = window.location.pathname + "?" + params.toString();
  window.history.replaceState({}, "", newURL);
}


// 4. HANDLE SEARCH INPUT
searchInput.addEventListener("input", () => {
  updateURL();
  applyFilter();
});


// 5. HANDLE TAG BUTTON CLICK
tagButtons.forEach(btn => {
  btn.addEventListener("click", () => {
    const tag = btn.dataset.tag; // misal "html" atau "react"

    if (activeTags.includes(tag)) {
      activeTags = activeTags.filter(t => t !== tag);
      btn.classList.remove("active");
    } else {
      activeTags.push(tag);
      btn.classList.add("active");
    }

    updateURL();
    applyFilter();
  });
});


// 6. LOAD FILTERS FROM URL
function loadURLFilters() {
  const params = new URLSearchParams(window.location.search);

  const search = params.get("search");
  const tags = params.get("tags");

  // Load search
  if (search) {
    searchInput.value = search;
  }

  // Load tags
  if (tags) {
    activeTags = tags.split(",");

    activeTags.forEach(tag => {
      const btn = document.querySelector(`.tag-badge[data-tag="${tag}"]`);
      if (btn) btn.classList.add("active");
    });
  }

  applyFilter();
}

loadURLFilters();
