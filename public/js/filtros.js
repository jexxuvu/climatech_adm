// Filtrado de tablas para todos los listar.blade.php

document.addEventListener('DOMContentLoaded', function () {
    const filtros = [
        'table-search-users',
        'table-search-admins',
        'table-search-pedidos',
        'table-search-marcas',
        'table-search-tipos',
        'table-search-subtipos',
        'table-search-presentaciones',
        'table-search-productos',
    ];

    filtros.forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            // Buscar el contenedor principal y la tabla dentro de él
            let container = input.closest('.relative.overflow-x-auto');
            if (!container) container = input.closest('.relative');
            if (!container) container = document; // fallback
            const table = container.querySelector('table');
            if (!table) return;
            input.addEventListener('keyup', function () {
                const value = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                rows.forEach(row => {
                    let text = row.textContent.toLowerCase();
                    row.style.display = text.includes(value) ? '' : 'none';
                });
            });
        }
    });
});
