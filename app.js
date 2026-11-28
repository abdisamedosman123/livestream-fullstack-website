
const searchInput = document.getElementById("searchInput");
const cards = [...document.querySelectorAll(".channel-card")];
const filters = [...document.querySelectorAll("[data-category]")];
const count = document.getElementById("channelCount");
const emptyMessage = document.getElementById("emptyMessage");
const grid = document.getElementById("channelGrid");
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.querySelector(".sidebar");

let selectedCategory = "All";

function filterChannels() {
    const query = searchInput.value.trim().toLowerCase();
    let visible = 0;

    cards.forEach((card) => {
        const category = card.dataset.category;
        const name = card.dataset.name.toLowerCase();

        const matchesCategory =
            selectedCategory === "All" || category === selectedCategory;

        const matchesSearch =
            name.includes(query) || category.toLowerCase().includes(query);

        const show = matchesCategory && matchesSearch;
        card.hidden = !show;

        if (show) visible++;
    });

    count.textContent = `${visible} CHANNEL${visible === 1 ? "" : "S"}`;
    emptyMessage.hidden = visible !== 0;
    grid.hidden = visible === 0;
}

filters.forEach((button) => {
    button.addEventListener("click", () => {
        selectedCategory = button.dataset.category;

        document.querySelectorAll(".filter").forEach((item) => {
            item.classList.toggle("active", item.dataset.category === selectedCategory);
        });

        document.querySelectorAll(".category-btn").forEach((item) => {
            item.classList.toggle("active", item.dataset.category === selectedCategory);
        });

        filterChannels();
    });
});

searchInput.addEventListener("input", filterChannels);

menuToggle.addEventListener("click", () => {
    sidebar.classList.toggle("open");
});

filterChannels();
const followButton = document.getElementById("followButton");

if (followButton) {
    followButton.addEventListener("click", () => {
        const isFollowing = followButton.dataset.following === "true";

        if (isFollowing) {
            followButton.textContent = "Follow Channel";
            followButton.dataset.following = "false";
        } else {
            followButton.textContent = "Following ✓";
            followButton.dataset.following = "true";
        }
    });
}