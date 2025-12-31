let selectedChallanYear = null;

$(document).on('click', '.challan-drilldown', function () {

    selectedChallanYear = $(this).data('year');

    $('#modalYear').text(selectedChallanYear);
    $('#challanBackBtn').hide();
    $('#challanModal').modal('show');

    $('#challanModalBody').html(
        '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
    );

    $.ajax({
        url: base_url + "Challan/get_challan_month_wise",
        type: "POST",
        data: { year: selectedChallanYear },
        success: function (response) {
            $('#challanModalBody').html(response);
        }
    });
});

$(document).on('click', '.openChallanMonth', function () {

    let month = $(this).data('month');

    $('#challanBackBtn').show();
    $('#challanModalBody').html(
        '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
    );

    $.ajax({
        url: base_url + "Challan/get_challan_details_by_month",
        type: "POST",
        data: {
            year: selectedChallanYear,
            month: month
        },
        success: function (response) {
            $('#challanModalBody').html(response);

            if ($.fn.DataTable.isDataTable('#challan_list_table')) {
                $('#challan_list_table').DataTable().destroy();
            }
            $('#challan_list_table').DataTable();
        }
    });
});


$('#challanBackBtn').on('click', function () {

    if (!selectedChallanYear) return;

    $(this).hide();
    $('#challanModalBody').html(
        '<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
    );

    $.ajax({
        url: base_url + "Challan/get_challan_month_wise",
        type: "POST",
        data: { year: selectedChallanYear },
        success: function (response) {
            $('#challanModalBody').html(response);
        }
    });
});
