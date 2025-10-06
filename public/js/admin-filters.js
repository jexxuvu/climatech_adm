document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const searchInput = document.getElementById('table-search-admins');
    const rolFilter = document.getElementById('filter-rol');
    const estadoFilter = document.getElementById('filter-estado');
    const clearFiltersBtn = document.getElementById('clear-filters');
    const tableRows = document.querySelectorAll('tbody tr');

    // Función para aplicar filtros
    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedRol = rolFilter.value;
        const selectedEstado = estadoFilter.value;

        tableRows.forEach(row => {
            const searchData = row.getAttribute('data-search') || '';
            const rol = row.getAttribute('data-rol') || '';
            const estado = row.getAttribute('data-estado') || '';

            // Verificar si la fila cumple con todos los filtros
            const matchesSearch = searchData.includes(searchTerm);
            const matchesRol = !selectedRol || rol === selectedRol;
            const matchesEstado = !selectedEstado || estado === selectedEstado;

            // Mostrar u ocultar la fila
            if (matchesSearch && matchesRol && matchesEstado) {
                row.style.display = '';
                row.classList.remove('hidden');
            } else {
                row.style.display = 'none';
                row.classList.add('hidden');
            }
        });

        // Mostrar mensaje si no hay resultados
        showNoResultsMessage();
    }

    // Función para mostrar mensaje cuando no hay resultados
    function showNoResultsMessage() {
        const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none');
        const tbody = document.querySelector('tbody');
        let noResultsRow = document.getElementById('no-results-row');

        if (visibleRows.length === 0) {
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.id = 'no-results-row';
                noResultsRow.innerHTML = `
                    <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47-.881-6.08-2.33"></path>
                            </svg>
                            <p class="text-lg font-medium">No se encontraron administradores</p>
                            <p class="text-sm">Intenta ajustar los filtros de búsqueda</p>
                        </div>
                    </td>
                `;
                tbody.appendChild(noResultsRow);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    // Función para limpiar todos los filtros
    function clearAllFilters() {
        searchInput.value = '';
        rolFilter.value = '';
        estadoFilter.value = '';
        applyFilters();
    }

    // Event listeners
    searchInput.addEventListener('input', applyFilters);
    rolFilter.addEventListener('change', applyFilters);
    estadoFilter.addEventListener('change', applyFilters);
    clearFiltersBtn.addEventListener('click', clearAllFilters);

    // Aplicar filtros iniciales (por si hay valores en los filtros al cargar la página)
    applyFilters();
}); 