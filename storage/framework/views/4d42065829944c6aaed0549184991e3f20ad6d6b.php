
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css" media="screen">
  .dnone {
    display: none
  }
</style>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h4 class="page-title"><?php echo e($page_title); ?></h4>
      <div class="d-inline-block align-items-center">
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
            <li class="breadcrumb-item active" aria-current="page">Package</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-lg-12 col-12">
      <div class="box">
        <div class="box-header with-border">
          <h4 class="box-title">Package</h4>
        </div>
        <!-- /.box-header -->
        <form method="post" id="managepackageform" enctype="multipart/form-data" class="form">
          <?php echo csrf_field(); ?>
          <div class="box-body">
            <div class="row">
              <div class="alert alert-danger error-msg alert-dismissible" style="display: none">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <ul></ul>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label class="form-label">Package Name <span class="text-danger">*</span></label>
                  <input type="text" name="title" title="Product name required" required="" class="form-control " placeholder="Package Name" value="<?php echo e($pack?$pack->title:''); ?>" />
                </div>
              </div>

              <div class="col-sm-4">
                <div class="form-group">
                  <label class="form-label"> Price(<?php echo e(general()->symbol); ?>)<span class="text-danger">*</span></label>
                  <input type="text" name="price" class="form-control " placeholder="Price" value="<?php echo e($pack?$pack->price:'0'); ?>" />
                </div>
              </div>


              <div class="col-sm-4">
                <div class="form-group">
                  <label class="form-label">Binary Capping(per day)<span class="text-danger">*</span></label>
                  <input type="text" name="capping" class="form-control " placeholder="Capping" value="<?php echo e($pack?$pack->capping:'0'); ?>" />
                </div>
              </div>

   <div class="col-sm-4">
                <div class="form-group">
                  <label class="form-label">Referral bonus<span class="text-danger">*</span></label>
                  <input type="text" name="referral_bonus" class="form-control " placeholder="Referral bonus" value="<?php echo e($pack?$pack->referral_bonus:'0'); ?>" />
                </div>
              </div>

                 <div class="col-sm-4">
                <div class="form-group">
                  <label class="form-label">Level bonus<span class="text-danger">*</span></label>
                  <input type="text" name="levelbonus" class="form-control " placeholder="Level bonus" value="<?php echo e($pack?$pack->level_bonus:'0'); ?>" />
                </div>
              </div>



            </div>

       


    


  <div class="row clearfix">

    <div class="col-sm-6">
      <label>Status<span class="text-danger"></span></label>
      <div class="form-group ichack-input">
        <label>
          <input type="radio" name="status" class="minimal-red" value="1" <?php echo e(!empty($pack) && $pack->status==1?'checked':'checked'); ?>>
          Enabled
        </label>
        <label>
          <input type="radio" name="status" class="minimal-red" value="0" <?php echo e(!empty($pack) && $pack->status==0?'checked':''); ?>>
          Disabled
        </label>
      </div>
    </div>
    <div class="col-sm-6">
      <label>Package Image</label>
      <input type="file" name="image" id="image" class="form-control " <?php echo e($pack?'':'required'); ?> title="Product image required" aept=".png, .jpg, .jpeg, .gif" />
      <i>(<b>Note: image dimension should be 350x250px</b>)</i>
      <br>
      <?php if(!empty($pack)): ?>
      <img id="imagePreview" class="img-thumbnail" src="<?php echo e(asset('public/uploads/package/'.$pack->image)); ?>" style="width: 100px;">
      <?php else: ?>
      <img id="imagePreview" src="" class="img-thumbnail" style="width: 100px;">
      <?php endif; ?>
    </div>

  </div>

  </div>
  <input type="hidden" name="id" value="<?php echo e($pack?$pack->id:''); ?>">
  <!-- /.box-body -->
  <div class="box-footer text-center">
    <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managepackageform">
      Save
    </button>
  </div>
  </form>
  </div>
  <!-- /.box -->
  </div>
  <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
  $("#managepackageform").submit(function(e) {
    e.preventDefault();
    $elm = $(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form = $(this);

    for (var i in CKEDITOR.instances) {
      CKEDITOR.instances[i].updateElement();
    }

    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "<?php echo e(route('package.save')); ?>",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp = JSON.parse(resp);
        if (resp.valid == 1) {
          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
        } else {
          notify(resp.msg, "error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
      error: function(xhr) {
        $(".submit-loading").remove();
        $elm.show();
        $('.error-msg').show();
        $('.error-msg ul').html('');
        $.each(xhr.responseJSON.errors, function(key, value) {
          $('.error-msg ul ').append('<li>' + value + '</li');
        });
      },
    });
  });


  var l = 1;
 

  $(document).on('click', '.remove_item', function() {
    $(this).closest(".removeItem").remove();
  });




  $(document).on('click', '.del-item', function(e) {
    e.preventDefault();
    var _token = $("meta[name='csrf-token']").attr("content");
    var pid = $(this).attr('data-pid');
    var index = $(this).attr('data-index');
    $elm = $(this);
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $.ajax({
      method: "POST",
      url: "<?php echo e(route('del.pack.feature')); ?>",
      data: {
        pid: pid,
        index: index,
        _token: _token
      },
      success: function(data) {
        $(".submit-loading").remove();
        $elm.show();
        var data = jQuery.parseJSON(data);
        if (data.valid == 1) {
          $(".item_list_" + index).remove();
        }
      }
    });
  });
  $("#image").on('change', function() {
    readURL(this);
  });

  function readURL(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#imagePreview').attr('src', e.target.result);
        $('#imagePreview').hide();
        $('#imagePreview').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }


  
  $(document).on('click', '.remove_level', function() {
    $(this).closest(".removeLevel").remove();
  });

  $(document).on('click', '.del-level', function(e) {
    e.preventDefault();
    var _token = $("meta[name='csrf-token']").attr("content");
    var pid = $(this).attr('data-pid');
    var index = $(this).attr('data-index');
    $elm = $(this);
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $.ajax({
      method: "POST",
      url: "<?php echo e(route('del.pack.level')); ?>",
      data: {
        pid: pid,
        index: index,
        _token: _token
      },
      success: function(data) {
        $(".submit-loading").remove();
        $elm.show();
        var data = jQuery.parseJSON(data);
        if (data.valid == 1) {
          $(".level_list_" + index).remove();
        }
      }
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/package/add.blade.php ENDPATH**/ ?>