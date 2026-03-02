jQuery(function ($) {

    $('#snapvalid-bulk-check').on('click', function () {

        let emails = $('#snapvalid-bulk-emails').val();

        $('#snapvalid-bulk-results').html('Checking...');

        $.post(snapvalid_ajax.ajax_url, {
            action: 'snapvalid_bulk_check',
            emails: emails,
            nonce: snapvalid_ajax.nonce
        }, function (response) {

            if (!response.success) {
                $('#snapvalid-bulk-results').html('Error occurred.');
                return;
            }

            let html = '<table class="widefat striped">';
            html += '<tr><th>Email</th><th>Status</th></tr>';

            response.data.forEach(function (row) {
                html += '<tr>';
                html += '<td>' + row.email + '</td>';
                html += '<td>' + (row.valid ? 'Valid' : 'Invalid') + '</td>';
                html += '</tr>';
            });

            html += '</table>';

            $('#snapvalid-bulk-results').html(html);
        });

    });

});