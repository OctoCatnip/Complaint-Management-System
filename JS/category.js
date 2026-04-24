console.log("category.js is loaded!");

$(document).ready(function () {
    $(document).on("click", ".updateCategoryBtn", function () {
        let categoryId = $(this).data("catid");
        let categoryName = $("input[name='category_name_" + categoryId + "']").val().trim();

        if (categoryName === "") {
            alert("Category name cannot be blank.");
            return;
        }

        $.ajax({
            url: "edit_category.php",
            type: "POST",
            data: { category_id: categoryId, category_name: categoryName },
            success: function (response) {
                alert(response);
                location.reload();
            }
        });
    });

    $(document).on("click", ".updateSubcategoryBtn", function () {
        let subcategoryId = $(this).data("subcatid");
        let subcategoryName = $("input[name='subcat_name_" + subcategoryId + "']").val().trim();
        let categoryId = $(this).data("catid");

        if (subcategoryName === "") {
            alert("Subcategory name cannot be blank.");
            return;
        }

        $.ajax({
            url: "edit_subcategory.php",
            type: "POST",
            data: { subcategory_id: subcategoryId, subcategory_name: subcategoryName, category_id: categoryId },
            success: function (response) {
                alert(response);
                location.reload();
            }
        });
    });

    $(document).on("click", ".deleteCategoryBtn", function () {
        let categoryId = $(this).data("catid");

        if (confirm("Are you sure you want to delete this category?")) {
            $.ajax({
                url: "delete_category.php",
                type: "POST",
                data: { category_id: categoryId },
                success: function (response) {
                    alert(response);
                    location.reload();
                }
            });
        }
    });

    $(document).on("click", ".deleteSubcategoryBtn", function () {
        let subcategoryId = $(this).data("subcatid");

        if (confirm("Are you sure you want to delete this subcategory?")) {
            $.ajax({
                url: "delete_subcategory.php",
                type: "POST",
                data: { subcategory_id: subcategoryId },
                success: function (response) {
                    alert(response);
                    location.reload();
                }
            });
        }
    });
});
