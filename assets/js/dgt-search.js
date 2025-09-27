// Use a closure to avoid conflicts
(function($) {
    // Make sure the DOM is ready
    $(document).ready(function() {

        // Check if our localized object exists
        if (typeof dgtSearchParams === 'undefined') {
            console.error('Search Params object not found.');
            return;
        }

        // --- Autocomplete for Homepage Search ---
        var homeSearchInput = $('#dgt-home-search-term');
        if (homeSearchInput.length > 0 && typeof homeSearchInput.autocomplete === 'function') {
            homeSearchInput.autocomplete({
                source: function(request, response) {
                    $.ajax({
                        url: dgtSearchParams.ajax_url,
                        dataType: "json",
                        data: {
                            action: 'dgt_autocomplete_search',
                            term: request.term,
                            nonce: dgtSearchParams.nonce
                        },
                        success: function(data) {
                            response(data);
                        }
                    });
                },
                minLength: 2, // Start searching after 2 characters
                select: function(event, ui) {
                    // When an item is selected from the list, go directly to its URL
                    event.preventDefault(); // prevent the input field from being populated with the URL
                    window.location.href = ui.item.value;
                }
            });
        }

        // --- Homepage Search Form Submission (for pretty URLs) ---
        $('#dgt-home-search-form').on('submit', function(e) {
            e.preventDefault();
            var searchTerm = $('#dgt-home-search-term').val().trim();
            if (searchTerm) {
                var baseUrl = dgtSearchParams.home_url;
                window.location.href = baseUrl + 'buscar/' + encodeURIComponent(searchTerm) + '/';
            }
        });

        // Handle the taxonomy search form submission
        $('#taxonomy-combined-filter-form').on('submit', function(e) {
            e.preventDefault();

            var searchTerm = $('#taxonomy-search-term').val().trim();
            var dropdown = $('#taxonomy-filter-dropdown');
            var selectedTermSlug = dropdown.val();
            var currentTermSlug = $('#current-term-slug-js').val();
            var taxonomySlug = $('#current-taxonomy-slug-js').val();
            
            // Get URLs from our localized object
            var archiveLink = dgtSearchParams.archive_link;
            var baseUrl = dgtSearchParams.home_url;
            var newUrl = '';

            if (selectedTermSlug === '0') {
                newUrl = archiveLink;
                if (searchTerm) {
                    newUrl += '?s=' + encodeURIComponent(searchTerm) + '&post_type=telegram';
                }
                window.location.href = newUrl;
                return;
            }

            var targetTermSlug = (selectedTermSlug && selectedTermSlug !== '-1') ? selectedTermSlug : currentTermSlug;

            if (targetTermSlug) {
                newUrl = baseUrl + taxonomySlug + '/' + targetTermSlug + '/';
                if (searchTerm) {
                    newUrl += 'buscar/' + encodeURIComponent(searchTerm) + '/';
                }
            } else {
                newUrl = archiveLink;
                if (searchTerm) {
                    newUrl += '?s=' + encodeURIComponent(searchTerm) + '&post_type=telegram';
                }
            }
            
            if (newUrl) {
                window.location.href = newUrl;
            }
        });

        // Handle dropdown change for instant redirect
        $('#taxonomy-filter-dropdown').on('change', function() {
            var selectedTermSlug = $(this).val();
            if (selectedTermSlug === '-1') {
                return;
            }
            $('#taxonomy-combined-filter-form').submit();
        });

    }); // End document ready
})(jQuery); // End closure
