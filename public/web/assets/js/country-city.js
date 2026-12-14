(function () {
    const countriesUrl = 'https://countriesnow.space/api/v0.1/countries/positions';
    const citiesUrl = 'https://countriesnow.space/api/v0.1/countries/cities';
    let countriesRequest = null;

    function loadCountries() {
        if (!countriesRequest) {
            countriesRequest = fetch(countriesUrl)
                .then(function (response) {
                    return response.json();
                })
                .then(function (body) {
                    return (body.data || []).slice().sort(function (a, b) {
                        return a.name.localeCompare(b.name);
                    });
                });
        }
        return countriesRequest;
    }

    function findCitySelect(countrySelect) {
        const form = countrySelect.closest('form');
        if (form) {
            const city = form.querySelector('select.city-select');
            if (city) {
                return city;
            }
        }
        const row = countrySelect.closest('.row');
        return row ? row.querySelector('select.city-select') : null;
    }

    function placeholderOption(text) {
        const option = document.createElement('option');
        option.value = '';
        option.textContent = text;
        return option;
    }

    function fillSelect(select, names, placeholder, selected) {
        select.innerHTML = '';
        select.appendChild(placeholderOption(placeholder));
        names.forEach(function (name) {
            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            select.appendChild(option);
        });
        if (selected && names.indexOf(selected) === -1) {
            const extra = document.createElement('option');
            extra.value = selected;
            extra.textContent = selected;
            select.appendChild(extra);
        }
        const match = selected && Array.prototype.some.call(select.options, function (option) {
            return option.value === selected;
        });
        select.value = match ? selected : '';
    }

    function resetCity(citySelect) {
        citySelect.innerHTML = '';
        citySelect.appendChild(placeholderOption('Select city'));
        citySelect.value = '';
        citySelect.disabled = true;
    }

    function loadCities(country, citySelect, selectedCity) {
        resetCity(citySelect);
        if (!country) {
            return;
        }
        fetch(citiesUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ country: country })
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (body) {
                if (citySelect.dataset.country !== country) {
                    return;
                }
                const cities = (body.data || []).slice().sort(function (a, b) {
                    return a.localeCompare(b);
                });
                fillSelect(citySelect, cities, 'Select city', selectedCity || '');
                citySelect.disabled = false;
            })
            .catch(function () {
                if (citySelect.dataset.country === country) {
                    citySelect.disabled = false;
                }
            });
    }

    function bindPair(countrySelect) {
        const citySelect = findCitySelect(countrySelect);
        if (!citySelect || countrySelect.dataset.bound === '1') {
            return;
        }
        countrySelect.dataset.bound = '1';
        const savedCountry = countrySelect.getAttribute('data-selected') || '';
        const savedCity = citySelect.getAttribute('data-selected') || '';

        countrySelect.innerHTML = '';
        countrySelect.appendChild(placeholderOption('Loading countries...'));
        countrySelect.disabled = true;
        resetCity(citySelect);

        countrySelect.addEventListener('change', function () {
            citySelect.dataset.country = countrySelect.value;
            citySelect.setAttribute('data-selected', '');
            loadCities(countrySelect.value, citySelect, '');
        });

        loadCountries().then(function (countries) {
            fillSelect(countrySelect, countries.map(function (country) {
                return country.name;
            }), 'Select country', savedCountry);
            countrySelect.disabled = false;
            if (countrySelect.value) {
                citySelect.dataset.country = countrySelect.value;
                loadCities(countrySelect.value, citySelect, savedCity);
            }
        }).catch(function () {
            countrySelect.innerHTML = '';
            countrySelect.appendChild(placeholderOption('Could not load countries'));
            countrySelect.disabled = false;
        });
    }

    function start() {
        document.querySelectorAll('select.country-select').forEach(bindPair);
    }

    window.refreshCountryCity = function (root) {
        const scope = root && root.jquery ? root[0] : (root || document);
        if (!scope || !scope.querySelectorAll) {
            return;
        }
        scope.querySelectorAll('select.country-select').forEach(function (countrySelect) {
            if (countrySelect.dataset.bound !== '1') {
                bindPair(countrySelect);
                return;
            }
            const citySelect = findCitySelect(countrySelect);
            const countryReady = !countrySelect.disabled && countrySelect.options.length > 1;
            if (citySelect && countryReady && countrySelect.value && (citySelect.disabled || citySelect.options.length <= 1)) {
                citySelect.dataset.country = countrySelect.value;
                loadCities(countrySelect.value, citySelect, citySelect.getAttribute('data-selected') || '');
            }
        });
    };

    window.resetCountryCity = function (root) {
        const scopes = [];
        if (root && root.jquery) {
            root.each(function () {
                scopes.push(this);
            });
        } else {
            scopes.push(root || document);
        }
        scopes.forEach(function (scope) {
            scope.querySelectorAll('select.country-select').forEach(function (countrySelect) {
                countrySelect.value = '';
                const citySelect = findCitySelect(countrySelect);
                if (citySelect) {
                    citySelect.dataset.country = '';
                    resetCity(citySelect);
                }
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
