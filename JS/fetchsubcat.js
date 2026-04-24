async function fetchSubcategories(categoryId) {
    const response = await fetch(`fetch_subcategories.php?category_id=${categoryId}`);
    const subcategories = await response.json();

    const subcategoryDropdown = document.getElementById('subcategory_id');
    subcategoryDropdown.innerHTML = '<option value="">Select Subcategory (Optional)</option>';

    if (subcategories.length > 0) {
        subcategories.forEach(subcat => {
            const option = document.createElement('option');
            option.value = subcat.subcategory_id;
            option.textContent = subcat.subcategory_name;
            subcategoryDropdown.appendChild(option);
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');
    
    if (categorySelect.value) {
        fetchSubcategories(categorySelect.value);
    }

    categorySelect.addEventListener('change', function () {
        fetchSubcategories(categorySelect.value);
    });

    subcategorySelect.required = false;
});
