document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const searchInput = document.getElementById('table-search-productos');
    const estadoFilter = document.getElementById('filter-estado');
    const marcaFilter = document.getElementById('filter-marca');
    const tipoFilter = document.getElementById('filter-tipo');
    const clearFiltersBtn = document.getElementById('clear-filters');
    const tableRows = document.querySelectorAll('tbody tr');

    // Función para aplicar filtros
    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedEstado = estadoFilter.value;
        const selectedMarca = marcaFilter.value;
        const selectedTipo = tipoFilter.value;

        tableRows.forEach(row => {
            const searchData = row.getAttribute('data-search') || '';
            const estado = row.getAttribute('data-estado') || '';
            const marca = row.getAttribute('data-marca') || '';
            const tipo = row.getAttribute('data-tipo') || '';

            // Verificar si la fila cumple con todos los filtros
            const matchesSearch = searchData.includes(searchTerm);
            const matchesEstado = !selectedEstado || estado === selectedEstado;
            const matchesMarca = !selectedMarca || marca === selectedMarca;
            const matchesTipo = !selectedTipo || tipo === selectedTipo;

            // Mostrar u ocultar la fila
            if (matchesSearch && matchesEstado && matchesMarca && matchesTipo) {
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
                    <td colspan="16" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47-.881-6.08-2.33"></path>
                            </svg>
                            <p class="text-lg font-medium">No se encontraron productos</p>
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
        estadoFilter.value = '';
        marcaFilter.value = '';
        tipoFilter.value = '';
        applyFilters();
    }

    // Event listeners
    searchInput.addEventListener('input', applyFilters);
    estadoFilter.addEventListener('change', applyFilters);
    marcaFilter.addEventListener('change', applyFilters);
    tipoFilter.addEventListener('change', applyFilters);
    clearFiltersBtn.addEventListener('click', clearAllFilters);

    // Aplicar filtros iniciales (por si hay valores en los filtros al cargar la página)
    applyFilters();
}); 