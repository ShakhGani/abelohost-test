jQuery(document).ready(function($) {
    var searchInput = $('#city-search-input');
    var searchResults = $('#city-search-results');
    var searchForm = $('#city-search-form');
    
    // AJAX поиск при вводе
    searchInput.on('input', function() {
        var searchTerm = $(this).val().trim();
        
        if (searchTerm.length < 2) {
            searchResults.empty().hide();
            return;
        }
        
        $.ajax({
            url: citySearchAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'city_search',
                search_term: searchTerm,
                security: citySearchAjax.nonce
            },
            beforeSend: function() {
                searchResults.html('<li>Searching...</li>').show();
            },
            success: function(response) {
                if (response.success && response.data.length > 0) {
                    var resultsHtml = '';
                    
                    $.each(response.data, function(index, city) {
                        resultsHtml += '<li><a href="#" data-city="' + city.title + '">' + city.title + '</a></li>';
                    });
                    
                    searchResults.html('<ul>' + resultsHtml + '</ul>').show();
                } else {
                    searchResults.html('<li>No results found</li>').show();
                }
            },
            error: function() {
                searchResults.html('<li>Error occurred</li>').show();
            }
        });
    });
    
    // Скрываем результаты при клике вне формы
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#city-search-form').length) {
            searchResults.hide();
        }
    });
    
    // Обработка выбора результата
    searchResults.on('click', 'a', function(e) {
        e.preventDefault();
        var cityTitle = $(this).data('city');
        searchInput.val(cityTitle);
        searchResults.hide();
        
        // Обновляем URL без перезагрузки страницы
        var currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('city_search', cityTitle);
        history.pushState(null, '', currentUrl.toString());
        
        // Имитируем отправку формы для обновления таблицы
        searchForm.submit();
    });
    
    // Обработка отправки формы
    searchForm.on('submit', function(e) {
        e.preventDefault();
        
        // Получаем текущий URL
        var currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('city_search', searchInput.val().trim());
        
        // Перенаправляем на тот же URL с параметром поиска
        window.location.href = currentUrl.toString();
    });
});