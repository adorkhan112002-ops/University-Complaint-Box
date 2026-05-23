// ===== SIDEBAR ACTIVE LINK =====
const links = document.querySelectorAll(".sidebar a");

links.forEach(link => {
    link.addEventListener("click", () => {
        links.forEach(l => l.classList.remove("active"));
        link.classList.add("active");
    });
});


// ===== CONFIRM DELETE =====
function confirmDelete() {
    return confirm("Are you sure you want to delete this complaint?");
}


// ===== TOAST NOTIFICATION =====
function showToast(message) {
    const toast = document.createElement("div");
    toast.innerText = message;

    toast.style.position = "fixed";
    toast.style.bottom = "20px";
    toast.style.right = "20px";
    toast.style.background = "#10b981";
    toast.style.color = "white";
    toast.style.padding = "10px 20px";
    toast.style.borderRadius = "8px";
    toast.style.boxShadow = "0 5px 15px rgba(0,0,0,0.2)";

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}


// ===== FORM VALIDATION =====
function validateForm() {
    let inputs = document.querySelectorAll("input, textarea");
    for (let input of inputs) {
        if (input.value.trim() === "") {
            alert("All fields are required!");
            return false;
        }
    }
    return true;
}


// ===== TABLE SEARCH =====
function searchTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("table tbody tr");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(input) ? "" : "none";
    });
}