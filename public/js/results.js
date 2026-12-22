
document.addEventListener('DOMContentLoaded', () => {

    const tabs = document.querySelectorAll('.results-tab');
    const yearSections = document.querySelectorAll('.results-year');

    const searchInput = document.getElementById('runner-search');
    const noMatchMessage = document.getElementById('results-no-match');
    const categoryButtons = document.querySelectorAll('.results-filter');

    if (!searchInput || tabs.length === 0) {
        return;
    }

    let selectedYear = tabs[0].dataset.year;
    let selectedCategory = 'all';

    let searchTimeout = null;
    let currentRequest = null;

    // Vytvorenie URL pre AJAX
    function getSearchUrl() {
        const url = new URL(
            searchInput.dataset.endpoint,
            window.location.href
        );

        url.searchParams.set('year', selectedYear);
        url.searchParams.set('search', searchInput.value.trim());
        url.searchParams.set('category', selectedCategory);

        return url.toString();
    }

    // Zobrazenie vybraneho rocnika
    function showYear(year) {
        selectedYear = year;

        yearSections.forEach(section => {
            section.style.display =
                section.dataset.year === year ? 'block' : 'none';
        });

        tabs.forEach(tab => {
            const active = tab.dataset.year === year;

            tab.classList.toggle('active', active);
            tab.setAttribute('aria-pressed', String(active));
        });
    }

    // Oznacenie vybranej kategorie
    function showCategory(category) {
        selectedCategory = category;

        categoryButtons.forEach(button => {
            const active = button.dataset.category === category;

            button.classList.toggle('active', active);
            button.setAttribute('aria-pressed', String(active));
        });
    }

    // Zobrazenie vysledkov z JSON odpovede
    function renderResults(results) {

        const activeSection = Array.from(yearSections)
            .find(section => section.dataset.year === selectedYear);

        if (!activeSection) {
            return;
        }

        const tbody = activeSection.querySelector(
            '.results-table tbody'
        );

        if (!tbody) {
            return;
        }

        // Odstranime predchadzajuce riadky
        tbody.replaceChildren();


        results.forEach(runner => {

            const row = document.createElement('tr');

            const positionCell = document.createElement('td');
            positionCell.className = 'runner-position';

            const nameCell = document.createElement('td');
            const timeCell = document.createElement('td');


            // Zobrazime povodne celkove poradie zo servera
            if (runner.position != null) {
                positionCell.textContent = runner.position + '.';
            } else {
                positionCell.textContent = '—';
            }


            nameCell.textContent = runner.name || '';
            timeCell.textContent = runner.time || 'Bez času';

            row.dataset.time = runner.time || '';
            row.dataset.category = runner.category || '';

            row.appendChild(positionCell);
            row.appendChild(nameCell);
            row.appendChild(timeCell);

            tbody.appendChild(row);
        });

        if (noMatchMessage) {
            noMatchMessage.hidden = results.length > 0;
        }
    }

    // AJAX nacitanie vysledkov zo servera
    async function loadResults() {

        // Zrusime starsiu poziadavku
        if (currentRequest) {
            currentRequest.abort();
        }

        const controller = new AbortController();
        currentRequest = controller;

        const requestYear = selectedYear;
        const url = getSearchUrl();

        try {
            const response = await fetch(url, {
                method: 'GET',
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(
                    'Server vratil chybu: ' + response.status
                );
            }

            const data = await response.json();

            // Overime, ci je odpoved stale aktualna
            if (
                currentRequest !== controller ||
                String(data.year) !== requestYear ||
                !Array.isArray(data.results)
            ) {
                return;
            }

            renderResults(data.results);

        } catch (error) {

            // Zrusena poziadavka nie je chyba
            if (error.name === 'AbortError') {
                return;
            }

            console.error('Chyba nacitania vysledkov:', error);

            if (noMatchMessage) {
                noMatchMessage.textContent =
                    'Nepodarilo sa načítať výsledky. Skúste to znova.';
                noMatchMessage.hidden = false;
            }

        } finally {
            if (currentRequest === controller) {
                currentRequest = null;
            }
        }
    }

    // Nacitanie s kratkym oneskorenim pri pisani
    function scheduleSearch() {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            loadResults();
        }, 300);
    }

    // Prepnutie rocnika
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            clearTimeout(searchTimeout);
            showYear(tab.dataset.year);
            loadResults();
        });
    });

    // Prepnutie kategorie
    categoryButtons.forEach(button => {
        button.addEventListener('click', () => {
            clearTimeout(searchTimeout);
            showCategory(button.dataset.category);
            loadResults();
        });
    });

    // Vyhladavanie pocas pisania
    searchInput.addEventListener('input', scheduleSearch);

    // Pociatocne nastavenie
    showYear(selectedYear);
    showCategory(selectedCategory);
    loadResults();
});
