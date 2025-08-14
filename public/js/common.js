$(document).on('input', '.integer', function () {
    let value = $(this).val();
    value = value.replace(/\D/g, '');
    $(this).val(value);
});
