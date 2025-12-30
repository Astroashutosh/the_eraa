(function ($) {
    'use strict';
    $(function () {
        $('.js-basic-example').DataTable();

        //Exportable table
        $('.js-exportable').DataTable({
             "lengthMenu": [[50, 100, 150,200, -1], [50, 100, 150,200, "All"]],
            "pageLength": 50,
             "ordering": false,
            responsive: true,
            dom: '<"html5buttons"B>lTfgtip',
           // buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            buttons: ['excel', 'pdf']
        });

        //Init switch buttons
        var $switchButtons = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
        $switchButtons.forEach(function (e) {
            var size = $(e).data('size');
            var options = {};
            options['color'] = '#009688';
            if (size !== undefined) options['size'] = size;

            var switchery = new Switchery(e, options);
        });
    });
}(jQuery))
