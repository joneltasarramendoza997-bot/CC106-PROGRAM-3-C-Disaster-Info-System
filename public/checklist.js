document.querySelectorAll("[data-checklist-key]").forEach((checkbox) => {
    const key = checkbox.dataset.checklistKey;

    try {
        checkbox.checked = localStorage.getItem(key) === "checked";
    } catch {
        return;
    }

    checkbox.addEventListener("change", () => {
        try {
            if (checkbox.checked) {
                localStorage.setItem(key, "checked");
            } else {
                localStorage.removeItem(key);
            }
        } catch {
            // The checkbox still works if browser storage is unavailable.
        }
    });
});
