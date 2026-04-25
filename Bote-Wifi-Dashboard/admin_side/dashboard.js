99% ng storage ang nagamit … Kung mauubusan ka, hindi mo magagawang gumawa, mag-edit, at mag-upload ng mga file. Kumuha ng 30 GB na storage sa halagang ₱49 ₱10/buwan sa loob ng 3 buwan.
let allUsers = []; // store all users for searching

function loadDashboard() {
    // ===== UPDATE CARDS =====
    fetch("dashboard.php")
        .then(res => res.json())
        .then(data => {
            document.getElementById("bottlesCollected").innerText = data.bottles_collected;
            document.getElementById("acceptedBottles").innerText = data.accepted_bottles;
            document.getElementById("rejectedBottles").innerText = data.rejected_bottles;
            document.getElementById("binStatus").innerText = data.bin_status;
        })
        .catch(err => console.error("Dashboard error:", err));

    // ===== UPDATE RECENT USERS TABLE =====
    fetch("recent_users.php")
        .then(res => res.json())
        .then(data => {
            allUsers = data; // save full list
            renderUsers(data); // render normally
        })
        .catch(err => console.error("Recent users error:", err));
}

// ===== RENDER USERS FUNCTION =====
function renderUsers(users) {
    const tbody = document.getElementById("recentUsersBody");
    tbody.innerHTML = "";

    if (users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align:center;">No matching users</td>
            </tr>
        `;
        return;
    }

    users.forEach(row => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${row.user_id}</td>
            <td>${row.detected_at}</td>
            <td>${row.bottle_result}</td>
            <td>${row.session_status}</td>
        `;
        tbody.appendChild(tr);
    });
}

// ===== SEARCH FUNCTION =====
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchInput");

    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.toLowerCase();

        const filteredUsers = allUsers.filter(row =>
            row.user_id.toLowerCase().includes(query) ||
            row.detected_at.toLowerCase().includes(query) ||
            row.bottle_result.toLowerCase().includes(query) ||
            row.session_status.toLowerCase().includes(query)
        );

        renderUsers(filteredUsers);
    });
});

// Load immediately and every 3 seconds
loadDashboard();
setInterval(loadDashboard, 3000);