$(function () {
    'use strict';
    const urlParts = window.location.pathname.split('/');
    const uuid = urlParts[urlParts.length - 1];

    $('a[href*=":uuid"]').each(function() {
        const href = $(this).attr('href').replace(':uuid', uuid);
        $(this).attr('href', href);
    });
});


