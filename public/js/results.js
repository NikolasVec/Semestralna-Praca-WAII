
document.addEventListener('DOMContentLoaded', () => {
    const tables = document.querySelectorAll('.results-table');

    tables.forEach(table => {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        // Zoradenie bezcov podla casu
        rows.sort((a, b) => {
            const timeA = a.dataset.time;
            const timeB = b.dataset.time;

            if (!timeA && !timeB) return 0;
            if (!timeA) return 1;
            if (!timeB) return -1;

            return timeA.localeCompare(timeB);
        });

        // Aktualizacia poradia a riadkov tabulky
        let position = 1;

        rows.forEach(row => {
            const positionCell = row.querySelector('.runner-position');

            if (row.dataset.time) {
                positionCell.textContent = position + '.';
                position++;
            } else {
                positionCell.textContent = '—';
            }

            tbody.appendChild(row);
        });
    });

// Ziskame tlacidla a jednotlive rocniky
    const tabs = document.querySelectorAll('.results-tab');
    const yearSections = document.querySelectorAll('.results-year');

// Funkcia na zobrazenie vybraneho rocnika
    function showYear(selectedYear) {

        yearSections.forEach(section => {
            const year = section.dataset.year;

            if (year === selectedYear) {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        });

        tabs.forEach(tab => {
            const year = tab.dataset.year;

            if (year === selectedYear) {
                tab.classList.add('active');
                tab.setAttribute('aria-pressed', 'true');
            } else {
                tab.classList.remove('active');
                tab.setAttribute('aria-pressed', 'false');
            }
        });
    }

// Spracovanie kliknutia na rocnik
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            showYear(tab.dataset.year);

            // Po zmene rocnika opat vyfiltrujeme bezcov
            filterRunners();
        });

    });

// Pri otvoreni stranky zobrazime najnovsi rocnik
    if (tabs.length > 0) {
        showYear(tabs[0].dataset.year);
    }

// Vyhladavanie bezcov podla mena a priezviska
    const searchInput = document.getElementById('runner-search');
    const noMatchMessage = document.getElementById('results-no-match');

// Tlacidla na filtrovanie kategorii
    const categoryButtons = document.querySelectorAll('.results-filter');

// Aktualne vybrana kategoria
    let selectedCategory = 'all';

// Reakcia na kliknutie na kategoriu
    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {

            selectedCategory = button.dataset.category;

            // Oznacime aktivne tlacidlo
            categoryButtons.forEach(btn => {
                const isActive = btn === button;

                btn.classList.toggle('active', isActive);
                btn.setAttribute('aria-pressed', String(isActive));
            });

            // Znovu vyfiltrujeme bezcov
            filterRunners();
        });
    });

// Upravi text pre porovnavanie bez ohladu na velke pismena a diakritiku
    function normalizeText(text) {
        return text
            .toLocaleLowerCase('sk')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }


    function filterRunners() {
        if (!searchInput) {
            return;
        }

        const searchText = normalizeText(searchInput.value.trim());

        // Zistime aktualne zobrazeny rocnik
        const activeYear = Array.from(
            document.querySelectorAll('.results-year')
        ).find(section => section.style.display !== 'none');

        if (!activeYear) {
            if (noMatchMessage) {
                noMatchMessage.hidden = true;
            }
            return;
        }

        const rows = activeYear.querySelectorAll('.results-table tbody tr');

        let visibleCount = 0;

        let position = 1;

        rows.forEach(row => {
            // Meno a priezvisko z druheho stlpca
            const name = normalizeText(row.cells[1].textContent);

            // Kategoria ulozena v HTML data atribute
            const category = row.dataset.category;

            // Kontrola mena
            const matchesSearch = name.includes(searchText);

            // Kontrola kategorie
            const matchesCategory =
                selectedCategory === 'all' ||
                category === selectedCategory;

            // Bezec sa zobrazi iba pri splneni oboch podmienok
            const isVisible = matchesSearch && matchesCategory;

            row.hidden = !isVisible;
            row.style.display = isVisible ? '' : 'none';


            if (isVisible) {
                visibleCount++;

                const positionCell = row.querySelector('.runner-position');

                if (row.dataset.time) {
                    positionCell.textContent = position + '.';
                    position++;
                } else {
                    positionCell.textContent = '—';
                }
            }

        });

        // Sprava, ak filter nenasiel ziadneho bezca
        if (noMatchMessage) {
            noMatchMessage.hidden = visibleCount > 0;
        }
    }


// Vyhladavanie pocas pisania
    if (searchInput) {
        searchInput.addEventListener('input', filterRunners);
    }

    filterRunners();

});
