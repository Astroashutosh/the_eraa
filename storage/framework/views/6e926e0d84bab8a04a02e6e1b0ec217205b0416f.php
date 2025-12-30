<script>

	$("#check_all").change(function () {
    $("input:checkbox").prop('checked', $(this).prop("checked"));
});
	


$(document).on('click', '.delete', function(e)
{
     e.preventDefault();
     
      swal({
        title: 'Would you like to proceed?',
        text: "Once deleted could not be restore ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
           

        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
        var list=$(this).attr('data-list');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"<?php echo e(route('admin.delete')); ?>",
            data:{id:id,list:list,_token:_token},
            success:function(data)
            {
                
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {  
                          
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
             
            }
            else
            {
                notify(data.msg, "info");
                return false;
                    
            }
            }
        });
     
            return false;
        }
    })
    
});






















</script><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/scripts.blade.php ENDPATH**/ ?>