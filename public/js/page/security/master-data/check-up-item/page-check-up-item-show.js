$(function () {
    'use strict';
    
    // Get UUID from URL (when model is implemented)
    const urlParts = window.location.pathname.split('/');
    const uuid = urlParts[urlParts.length - 1];
    
    // Update edit button href with actual UUID
    $('a[href*=":uuid"]').each(function() {
        const href = $(this).attr('href').replace(':uuid', uuid);
        $(this).attr('href', href);
    });

    // Function to load item checking data (will be implemented when model exists)
    const loadItemCheckingData = () => {
        // This will be implemented when database model is created
        // For now, show placeholder data
        console.log('Loading item checking data for UUID:', uuid);
        
        // Example of how data will be populated:
        /*
        $.ajax({
            url: '/item-checking/' + uuid + '/data',
            method: 'GET',
            success: function(response) {
                const data = response.data;
                
                $('#site-name').text(data.site ? data.site.name : '-');
                $('#asset-name').text(data.asset ? data.asset.name : '-');
                $('#checker-name').text(data.checker_name || '-');
                $('#checking-date').text(formatDateTime(data.checking_date) || '-');
                
                // Status badge
                const statusBadge = $('#status-badge');
                statusBadge.removeClass('badge-warning badge-info badge-success badge-secondary');
                if (data.status === 'pending') {
                    statusBadge.addClass('badge-warning').text('Pending');
                } else if (data.status === 'in_progress') {
                    statusBadge.addClass('badge-info').text('In Progress');
                } else if (data.status === 'completed') {
                    statusBadge.addClass('badge-success').text('Completed');
                } else {
                    statusBadge.addClass('badge-secondary').text('-');
                }
                
                // Priority badge
                const priorityBadge = $('#priority-badge');
                priorityBadge.removeClass('badge-danger badge-warning badge-success badge-secondary');
                if (data.priority === 'high') {
                    priorityBadge.addClass('badge-danger').text('Tinggi');
                } else if (data.priority === 'medium') {
                    priorityBadge.addClass('badge-warning').text('Sedang');
                } else if (data.priority === 'low') {
                    priorityBadge.addClass('badge-success').text('Rendah');
                } else {
                    priorityBadge.addClass('badge-secondary').text('-');
                }
                
                $('#items-to-check').html(data.items_to_check ? data.items_to_check.replace(/\n/g, '<br>') : '-');
                $('#findings').html(data.findings ? data.findings.replace(/\n/g, '<br>') : '-');
                $('#recommendations').html(data.recommendations ? data.recommendations.replace(/\n/g, '<br>') : '-');
                $('#notes').html(data.notes ? data.notes.replace(/\n/g, '<br>') : '-');
            },
            error: function(xhr, status, error) {
                console.error('Error loading item checking data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal memuat data item pengecekan'
                });
            }
        });
        */
    };
    
    // Helper function to format datetime
    const formatDateTime = (dateTimeString) => {
        if (!dateTimeString) return null;
        
        const date = new Date(dateTimeString);
        const options = {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            timeZone: 'Asia/Jakarta'
        };
        
        return date.toLocaleDateString('id-ID', options);
    };
    
    // Load data on page ready
    loadItemCheckingData();
    
});

