<style>
    .modal-header .close{
        color:#fff;
        opacity: unset;
        margin-top:-24px!important;
    }
</style>
<div class="modal fade" id="poWiseModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button"
                        class="btn btn-sm btn-info mr-2"
                        id="backToMonth"
                        style="display:none; margin-bottom:5px">
                    Back
                </button>
                <h5 class="modal-title">
                    PO Wise Parts - <span id="selectedYear"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body" id="poWiseModalBody">
                Loading...
            </div>
        </div>
    </div>
</div>