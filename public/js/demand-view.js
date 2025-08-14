

function generateBatchOptions() {
    let options;
    generateBatches.forEach(unit => {

        options += `<option value="${unit.id}" >B${unit.id}</option>`;
    });
    return options;
}

function generateBlockOptions() {
    let options;
    demandBlock.forEach(unit => {

        options += `<option value="${unit?.block?.id}" >${unit?.block?.block_name}</option>`;
    });
    return options;
}

function lotOptions() {
    let options;
    lot_no.forEach(unit => {

        options += `<option value="${unit?.id}" >L${unit?.id}</option>`;
    });
    return options;
}

function awcOptions() {
    let options;
    awc.forEach(unit => {

        options += `<option value="${unit?.awc?.id}" >${unit?.awc?.center_name}</option>`;
    });
    return options;
}

//<----------------------------------------------------- Add new dispatch supplier row---------------------------------------------------->
let dispatchIndex = 1;
$('#addRowDispatch').on('click', function () {
    $("#disptach_submit").removeClass("hidden");
    const newRow = `
        <tr>
            <td>-</td>
            <td>
                <select name="batch_no[]" class="form-select select2">
                  ${generateBatchOptions()}
                </select>
            </td>
            <td>
                <select name="block_id[]" class="form-select select2">
                    ${generateBlockOptions()}
                </select>
            </td>
            <td><input type="text" name="hcm_no_of_pkt[]" class="form-control integer" placeholder="e.g. 10"></td>
            <td><input type="text" name="thr_no_of_pkt[]" class="form-control integer" placeholder="e.g. 5"></td>
            <td><textarea class="form-control" name="remark[]" rows="3" placeholder="Remark"></textarea></td>
            <td>
                <button type="button" class="btn btn-danger btn-sm removeDispatch">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

    $('form#dispatch tbody').append(newRow);
    dispatchIndex++;
    $('.select2').select2();
});

// Remove dispatch row
$(document).on('click', '.removeDispatch', function () {
    const totalRows = $('form#dispatch tbody tr').length;

    if (totalRows > 1) {
        $(this).closest('tr').remove();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Action Denied!',
            text: 'At least one row is required. You cannot remove the last row.'
        });
    }
});
//<---------------------------------close suplier dispatch-------------------------------------------------------------------->

//<----------------------------------------------------- Add new dispatch cdpo row---------------------------------------------------->

let dispatchawcIndex = 1;
$('#addRowDispatchawc').on('click', function () {

    $("#disptach_submit").removeClass("hidden");
    const newRow = `
        <tr>
            <td>-</td>
            <td>
                <select name="lot_no[]" class="form-select lotChange">
                  ${lotOptions()}
                </select>
            </td>
            <td>
                <select name="batch_no[]" class="form-select batchSelect">

                </select>
            </td>
            <td>
                <select name="block_id[]" class="form-select blockSelect">

                </select>
            </td>
            <td>
                <select name="awc_ids[]" class="form-select awcSelect">

                </select>
            </td>
            <td><input type="text" name="hcm_numbers[]" class="form-control integer" placeholder="HCM"></td>
            <td><input type="text" name="thr_numbers[]" class="form-control integer" placeholder="THR"></td>
            <td><textarea class="form-control" name="remark[]" rows="3" placeholder="Remark"></textarea></td>
            <td>
                <button type="button" class="btn btn-danger btn-sm removeDispatch">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

    $('form#awcDispatch tbody').append(newRow);
    dispatchawcIndex++;
    $('.select2').select2();
    $('.lotChange').trigger('change');
});

$(document).on('click', '.removeDispatchAwc', function () {
    const totalRows = $('form#awcDispatch tbody tr').length;

    if (totalRows > 1) {
        $(this).closest('tr').remove();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Action Denied!',
            text: 'At least one row is required. You cannot remove the last row.'
        });
    }
});

//lab report

$(document).on('click', '#addlabRowBtn', function () {
    let newRow = `
    <tr>
        <td>
            <select name="type[]" class="form-select">
                <option value="hcm">Hot Cooked Meal</option>
                <option value="thr">Take Home Ration</option>
            </select>
        </td>
        <td><input type="text" name="quantity[]" class="form-control integer"></td>
        <td><input type="text" name="lab_name[]" class="form-control"></td>
        <td><input type="date" name="test_report_date[]" class="form-control"></td>
        <td>
            <label class="btn btn-outline-primary btn-sm upload-icon">
                <i class="fas fa-upload" title="report"></i>
                <input type="file" name="report[]" accept="image/*,.pdf" class="d-none file-upload">
            </label>
        </td>
        <td>
            <select name="status[]" class="form-select">
                <option value="pass">Passed</option>
                <option value="fail">Failed</option>
            </select>
        </td>
        <td><textarea class="form-control" name="remarks[]" rows="2"></textarea></td>
        <td><div class="qrcode"></div></td>
    </tr>`;
    $('form#uploadForm tbody').append(newRow);

});


//endlap report
