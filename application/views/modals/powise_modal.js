let selectedYear = null;

$(document).on('click', '.openPoModal', function () {

    selectedYear = $(this).data('year');
    $('#backToMonth').hide();
    $('#selectedYear').text(selectedYear);
    $('#poWiseModalBody').html('Loading...');
    $('#poWiseModal').modal('show');

    $.ajax({
        url: base_url + "Purchase/get_po_month_wise",
        type: "POST",
        data: { year: selectedYear },
        success: function (response) {
            $('#poWiseModalBody').html(response);
        }
    });
});

$(document).on('click', '.openPoMonth', function () {

    selectedYear = $(this).data('year');
    let month = $(this).data('month');

    $('#backToMonth').show();
    $('#poWiseModalBody').html('Loading...');

    $.ajax({
        url: base_url + "Purchase/get_po_wise_parts_by_month",
        type: "POST",
        data: { year: selectedYear, month: month },
        success: function (response) {
            $('#poWiseModalBody').html(response);

            if ($.fn.DataTable.isDataTable('#powise_list_table')) {
                $('#powise_list_table').DataTable().destroy();
            }

            $('#powise_list_table').DataTable();
        }
    });
});

$('#backToMonth').on('click', function () {

    if (!selectedYear) return;

    $(this).hide();
    $('#poWiseModalBody').html('Loading...');

    $.ajax({
        url: base_url + "Purchase/get_po_month_wise",
        type: "POST",
        data: { year: selectedYear },
        success: function (response) {
            $('#poWiseModalBody').html(response);
        }
    });
});
