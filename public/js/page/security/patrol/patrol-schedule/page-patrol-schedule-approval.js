$(document).ready(function() {
    const form = $("#approve-reject-form");

    $('#approve').on('click', function(e) {
        e.preventDefault();
        $('#is_approved').val('true');
        form.submit();
    });
    
    $('#reject').on('click', function(e) {
        e.preventDefault();
        $('#is_approved').val('false');
        form.submit();
    });

    // Download functionality placeholders
    $('#download-pdf').on('click', function(e) {
        e.preventDefault();
        alert('PDF download functionality will be implemented here.');
    });

    $('#download-excel').on('click', function(e) {
        e.preventDefault();
        alert('Excel download functionality will be implemented here.');
    });
});
