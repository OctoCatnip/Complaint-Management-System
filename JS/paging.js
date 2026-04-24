document.addEventListener('DOMContentLoaded', function () {
    const rowsPerPage = 3;
    const table = document.getElementById('posts');
    const pagination = document.getElementById('pagination');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    const totalPages = Math.ceil(rows.length / rowsPerPage);

    function displayRows(page) {
        const start = (page - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        for (let i = 0; i < rows.length; i++) {
            rows[i].style.display = i >= start && i < end ? '' : 'none';
        }
    }

    function setupPagination() {
        pagination.innerHTML = '';
        for (let i = 1; i <= totalPages; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.classList.add('page-button');
            if (i === 1) button.classList.add('active');
            button.addEventListener('click', function () {
                document.querySelector('.page-button.active').classList.remove('active');
                button.classList.add('active');
                displayRows(i);
            });
            pagination.appendChild(button);
        }
    }

    displayRows(1);
    setupPagination();
});