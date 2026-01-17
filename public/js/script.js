document.addEventListener('DOMContentLoaded', () => {
    // Add Modal Logic
    const addModal = document.getElementById("addModal");
    const addBtn = document.getElementById("addBtn");
    const closeAdd = document.querySelector(".close");

    if (addBtn) {
        addBtn.onclick = function () {
            addModal.style.display = "block";
        }
        closeAdd.onclick = function () {
            addModal.style.display = "none";
        }
    }

    // Edit Modal Logic
    const editModal = document.getElementById("editModal");
    const closeEdit = document.querySelector(".close-edit");
    const editBtns = document.querySelectorAll(".edit-btn");

    editBtns.forEach(btn => {
        btn.onclick = function () {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_sku').value = this.dataset.sku;
            document.getElementById('edit_stock').value = this.dataset.stock;
            document.getElementById('edit_buy').value = this.dataset.buy;
            document.getElementById('edit_sell').value = this.dataset.sell;
            document.getElementById('edit_expiry').value = this.dataset.expiry;

            editModal.style.display = "block";
        }
    });

    if (closeEdit) {
        closeEdit.onclick = function () {
            editModal.style.display = "none";
        }
    }

    window.onclick = function (event) {
        if (event.target == addModal) {
            addModal.style.display = "none";
        }
        if (event.target == editModal) {
            editModal.style.display = "none";
        }
    }
});
