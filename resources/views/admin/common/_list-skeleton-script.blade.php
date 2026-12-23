var listRequest;
var listLastContent = '';

function loadList(url, scrollTop) {
    if (listRequest) listRequest.abort();
    const container = $('#ajax-data-load');
    container.attr('aria-busy', 'true').html($('#list-skeleton-template').html());
    listRequest = $.ajax({
        type: 'POST',
        url: url,
        data: $.extend({}, filterData, { _token: $('meta[name=csrf-token]').attr('content') }),
        success: function(response) {
            if (response.status == 200) {
                listLastContent = response.view;
                container.html(response.view);
                if (scrollTop) window.scrollTo(0, 0);
            } else {
                container.html(listLastContent || '<p class="text-center text-muted py-4">Unable to load the list.</p>');
                showErrorAlert('Error!', response.message || response.msg || 'Unable to load the list.');
            }
        },
        error: function(xhr, status) {
            if (status === 'abort') return;
            container.html(listLastContent || '<p class="text-center text-muted py-4">Unable to load the list.</p>');
            showErrorAlert('Error!', 'Unable to load the list. Please try again.');
        },
        complete: function() { container.attr('aria-busy', 'false'); listRequest = null; }
    });
}
