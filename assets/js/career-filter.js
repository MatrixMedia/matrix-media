jQuery(document).ready(function($) {

    $(document).on('click', '.filter-wrapper .custom-select-box', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $wrapper = $(this).closest('.custom-select-wrapper');
        $('.filter-wrapper .custom-select-wrapper').not($wrapper).removeClass('active');
        $wrapper.toggleClass('active');
    });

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

    $(document).on('click', function(e) {
        if (!$(e.target).closest('.filter-wrapper .custom-select-wrapper').length) {
            $('.filter-wrapper .custom-select-wrapper').removeClass('active');
        }
    });

    var themeUri = typeof matrixMediaData !== 'undefined' ? matrixMediaData.theme_uri : '';

    var currentFilterRequest = null;

    function triggerFilter(page) {
        page = page || 1;

        var $filterWrapper = $('.filter-wrapper');
        var nonce = $filterWrapper.data('nonce');
        var ajaxUrl = $filterWrapper.data('ajax-url');
        var perPage = $filterWrapper.data('per-page');

        var jobType = $('[data-filter="job_type"]').data('selected') || '';
        var department = $('[data-filter="department"]').data('selected') || '';
        var location = $('[data-filter="location"]').data('selected') || '';

        if (currentFilterRequest) {
            currentFilterRequest.abort();
        }

        var $grid = $('#career-grid');
        var $pagination = $('#career-pagination');
        var startTime = Date.now();
        $grid.addClass('loading');

        currentFilterRequest = $.ajax({
            url: ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'filter_jobs',
                nonce: nonce,
                job_type: jobType,
                department: department,
                location: location,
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
                        updateURL(jobType, department, location, page);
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

    function updateURL(jobType, department, location, page) {
        var path = window.location.pathname;
        path = path.replace(/\/page\/\d+\/?$/, '');
        path = path.replace(/\/$/, '');
        var newPath = page > 1 ? path + '/page/' + page + '/' : path + '/';
        var params = new URLSearchParams();
        if (jobType) params.set('job_type', jobType);
        if (department) params.set('department', department);
        if (location) params.set('location', location);
        var qs = params.toString();
        var newURL = newPath + (qs ? '?' + qs : '');
        window.history.pushState({
            job_type: jobType, department: department, location: location, page: page
        }, '', newURL);
    }

    function pageUrl(page) {
        var jobType = $('[data-filter="job_type"]').data('selected') || '';
        var department = $('[data-filter="department"]').data('selected') || '';
        var location = $('[data-filter="location"]').data('selected') || '';
        var path = window.location.pathname.replace(/\/page\/\d+\/?$/, '').replace(/\/$/, '');
        var newPath = page > 1 ? path + '/page/' + page + '/' : path + '/';
        var params = new URLSearchParams();
        if (jobType) params.set('job_type', jobType);
        if (department) params.set('department', department);
        if (location) params.set('location', location);
        var qs = params.toString();
        return newPath + (qs ? '?' + qs : '');
    }

    function renderPagination(currentPage, totalPages) {
        var $pagination = $('#career-pagination');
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
                'job_type': 'Job Type',
                'department': 'Department',
                'location': 'Location'
            };
            $wrapper.find('.selected-text').text(defaults[filterName]);
        }
    }

    $(document).on('click', '#career-pagination a', function(e) {
        e.preventDefault();
        var href = $(this).attr('href');
        var page = 1;
        var match = href.match(/\/page\/(\d+)/);
        if (match) page = parseInt(match[1], 10);
        triggerFilter(page);
        $('html, body').animate({
            scrollTop: $('#career-grid').offset().top - 100
        }, 400);
    });

    $(window).on('popstate', function(e) {
        var state = e.originalEvent.state;
        if (state) {
            setFilterUI('job_type', state.job_type || '');
            setFilterUI('department', state.department || '');
            setFilterUI('location', state.location || '');
            triggerFilter(state.page || 1);
        }
    });

    var urlParams = new URLSearchParams(window.location.search);
    var initJobType = urlParams.get('job_type') || '';
    var initDepartment = urlParams.get('department') || '';
    var initLocation = urlParams.get('location') || '';

    var pathMatch = window.location.pathname.match(/\/page\/(\d+)/);
    var initPage = pathMatch ? parseInt(pathMatch[1], 10) : 1;

    if (initJobType || initDepartment || initLocation || initPage > 1) {
        if (initJobType) setFilterUI('job_type', initJobType);
        if (initDepartment) setFilterUI('department', initDepartment);
        if (initLocation) setFilterUI('location', initLocation);

        setTimeout(function() {
            triggerFilter(initPage);
        }, 100);
    }

    $('.custom-select-wrapper').each(function() {
        var selected = $(this).data('selected');
        if (selected) {
            $(this).find('.custom-options li[data-value="' + selected + '"]').addClass('selected');
        }
    });

});
