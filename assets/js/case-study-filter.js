jQuery(document).ready(function($) {

    // ── Dropdown open/close ──────────────────────────────────────────

    $(document).on('click', '.filter-wrapper .custom-select-box', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $wrapper = $(this).closest('.custom-select-wrapper');
        $('.filter-wrapper .custom-select-wrapper').not($wrapper).removeClass('active');
        $wrapper.toggleClass('active');
    });

    // ── Filter option selected → AJAX ────────────────────────────────

    $(document).on('click', '.filter-wrapper .custom-options li', function() {
        var $li = $(this);
        var $wrapper = $li.closest('.custom-select-wrapper');
        var filterName = $wrapper.data('filter');
        var value = $li.data('value');

        $wrapper.data('selected', value);
        $wrapper.find('.custom-options li').removeClass('selected');
        $li.addClass('selected');
        $wrapper.removeClass('active');
        setFilterUI(filterName, value);

        triggerFilter(1);
    });

    // ── Close dropdowns on outside click ─────────────────────────────

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.filter-wrapper .custom-select-wrapper').length) {
            $('.filter-wrapper .custom-select-wrapper').removeClass('active');
        }
    });

    // ── Theme URI for pagination icons ───────────────────────────────

    var themeUri = typeof matrixMediaData !== 'undefined' ? matrixMediaData.theme_uri : '';

    // ── Request tracker ──────────────────────────────────────────────

    var currentFilterRequest = null;

    // ── AJAX filter trigger ──────────────────────────────────────────

    function triggerFilter(page) {
        page = page || 1;

        var $filterWrapper = $('.filter-wrapper');
        var nonce = $filterWrapper.data('nonce');
        var ajaxUrl = $filterWrapper.data('ajax-url');
        var perPage = $filterWrapper.data('per-page');

        var category = $('[data-filter="category"]').data('selected') || '';
        var industry = $('[data-filter="industry"]').data('selected') || '';
        var stage = $('[data-filter="stage"]').data('selected') || '';

        if (currentFilterRequest) {
            currentFilterRequest.abort();
        }

        var $grid = $('#case-study-grid');
        var $pagination = $('#case-study-pagination');
        var startTime = Date.now();
        $grid.addClass('loading');

        currentFilterRequest = $.ajax({
            url: ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'filter_case_studies',
                nonce: nonce,
                category: category,
                industry: industry,
                stage: stage,
                page: page,
                per_page: perPage
            },
            success: function(response) {
                var elapsed = Date.now() - startTime;
                var delay = Math.max(0, 1500 - elapsed);
                setTimeout(function() {
                    if (response.success) {
                        $grid.html(response.data.html);
                        renderPagination(response.data.current_page, response.data.total_pages);
                        updateURL(category, industry, stage, page);
                    } else {
                        $grid.html('<div class="no-results"><p>Something went wrong. Please try again.</p></div>');
                        $pagination.empty();
                    }
                    $grid.removeClass('loading');
                }, delay);
            },
            error: function(xhr) {
                var elapsed = Date.now() - startTime;
                var delay = Math.max(0, 1500 - elapsed);
                setTimeout(function() {
                    if (xhr.statusText !== 'abort') {
                        $grid.html('<div class="no-results"><p>Something went wrong. Please try again.</p></div>');
                        $pagination.empty();
                    }
                    $grid.removeClass('loading');
                }, delay);
            },
            complete: function() {
                currentFilterRequest = null;
            }
        });
    }

    // ── Update browser URL with /page/N/ + query params ──────────────

    function updateURL(category, industry, stage, page) {
        var path = window.location.pathname;
        path = path.replace(/\/page\/\d+\/?$/, '');
        path = path.replace(/\/$/, '');
        var newPath = page > 1 ? path + '/page/' + page + '/' : path + '/';
        var params = new URLSearchParams();
        if (category) params.set('category', category);
        if (industry) params.set('industry', industry);
        if (stage) params.set('stage', stage);
        var qs = params.toString();
        var newURL = newPath + (qs ? '?' + qs : '');
        window.history.pushState({
            category: category, industry: industry, stage: stage, page: page
        }, '', newURL);
    }

    // ── Build a page URL with current filters ────────────────────────

    function pageUrl(page) {
        var category = $('[data-filter="category"]').data('selected') || '';
        var industry = $('[data-filter="industry"]').data('selected') || '';
        var stage = $('[data-filter="stage"]').data('selected') || '';
        var path = window.location.pathname.replace(/\/page\/\d+\/?$/, '').replace(/\/$/, '');
        var newPath = page > 1 ? path + '/page/' + page + '/' : path + '/';
        var params = new URLSearchParams();
        if (category) params.set('category', category);
        if (industry) params.set('industry', industry);
        if (stage) params.set('stage', stage);
        var qs = params.toString();
        return newPath + (qs ? '?' + qs : '');
    }

    // ── Render pagination HTML client-side ───────────────────────────

    function renderPagination(currentPage, totalPages) {
        var $pagination = $('#case-study-pagination');
        if (totalPages <= 1) { $pagination.empty(); return; }

        var html = '<nav class="pagination">';

        if (currentPage > 1) {
            html += '<a class="page-btn" href="' + pageUrl(currentPage - 1) + '">';
            html += '<img src="' + themeUri + '/assets/icons/pel-arrow.svg" alt="Previous">';
            html += '</a>';
        }

        var pages = [];
        var range = 1;
        for (var i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - range && i <= currentPage + range)) {
                pages.push(i);
            } else if (pages[pages.length - 1] !== '...') {
                pages.push('...');
            }
        }

        for (var j = 0; j < pages.length; j++) {
            var p = pages[j];
            if (p === '...') {
                html += '<div class="page-btn">...</div>';
            } else {
                var active = p === currentPage ? ' active' : '';
                html += '<a class="page-btn' + active + '" href="' + pageUrl(p) + '">' + p + '</a>';
            }
        }

        if (currentPage < totalPages) {
            html += '<a class="page-btn" href="' + pageUrl(currentPage + 1) + '">';
            html += '<img src="' + themeUri + '/assets/icons/per-arrow.svg" alt="Next">';
            html += '</a>';
        }

        html += '</nav>';
        $pagination.html(html);
    }

    // ── Set filter UI to match a value ───────────────────────────────

    function setFilterUI(filterName, value) {
        var $wrapper = $('[data-filter="' + filterName + '"]');
        $wrapper.data('selected', value);

        if (value) {
            var $option = $wrapper.find('.custom-options li[data-value="' + value + '"]');
            if ($option.length) {
                $wrapper.find('.selected-text').text($option.text());
            }
        } else {
            var defaults = {
                'category': 'Filter by Category',
                'industry': 'Filter by Industry',
                'stage': 'Choose Your Business Stage'
            };
            $wrapper.find('.selected-text').text(defaults[filterName]);
        }
    }

    // ── Pagination click handler ─────────────────────────────────────

    $(document).on('click', '#case-study-pagination a', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        var page = 1;
        var match = href.match(/\/page\/(\d+)/);
        if (match) page = parseInt(match[1], 10);
        triggerFilter(page);
        $('html, body').animate({
            scrollTop: $('#case-study-grid').offset().top - 100
        }, 400);
    });

    // ── Browser back/forward ─────────────────────────────────────────

    $(window).on('popstate', function(e) {
        var state = e.originalEvent.state;
        if (state) {
            setFilterUI('category', state.category || '');
            setFilterUI('industry', state.industry || '');
            setFilterUI('stage', state.stage || '');
            triggerFilter(state.page || 1);
        }
    });

    // ── Initialize from URL on page load ─────────────────────────────

    var urlParams = new URLSearchParams(window.location.search);
    var initCategory = urlParams.get('category') || '';
    var initIndustry = urlParams.get('industry') || '';
    var initStage = urlParams.get('stage') || '';

    var pathMatch = window.location.pathname.match(/\/page\/(\d+)/);
    var initPage = pathMatch ? parseInt(pathMatch[1], 10) : 1;

    if (initCategory || initIndustry || initStage || initPage > 1) {
        if (initCategory) setFilterUI('category', initCategory);
        if (initIndustry) setFilterUI('industry', initIndustry);
        if (initStage) setFilterUI('stage', initStage);

        setTimeout(function() {
            triggerFilter(initPage);
        }, 100);
    }

    // ── Mark selected options on initial load ────────────────────────

    $('.custom-select-wrapper').each(function() {
        var selected = $(this).data('selected');
        if (selected) {
            $(this).find('.custom-options li[data-value="' + selected + '"]').addClass('selected');
        }
    });

});
