document.getElementById('accountType').addEventListener('change', function() {
    var departmentSelect = document.getElementById('departmentSelect');
    if (this.value === 'department') {
        departmentSelect.style.display = 'block';
    } else {
        departmentSelect.style.display = 'none';
    }
});