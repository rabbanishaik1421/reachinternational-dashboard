<style>
    .modal-header .close{
        color:#fff;
        opacity: unset;
        margin-top:-24px!important;
    }
</style>
<!-- Challan Drilldown Modal -->
<div class="modal fade" id="challanModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button"
                        class="btn btn-xs btn-info mr-2"
                        id="challanBackBtn"
                        style="display:none; margin-bottom:5px;">
                    Back
                </button>
                <h5 class="modal-title">Challan Details - <span id="modalYear"></span></h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div id="challanModalBody">
                    <div class="text-center">
                        <i class="fa fa-spinner fa-spin"></i> Loading...
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
