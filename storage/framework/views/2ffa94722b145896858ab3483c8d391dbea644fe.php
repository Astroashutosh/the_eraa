
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h4 class="page-title"><?php echo e($page_title); ?></h4>
      <div class="d-inline-block align-items-center">
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
            <!--     <li class="breadcrumb-item" aria-current="page">Tables</li> -->
            <li class="breadcrumb-item active" aria-current="page">Profile</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!-- Main content -->
<section class="content">
  <div class="row">

    <div class="col-12 col-lg-7 col-xl-7">

      <section class="invoice printableArea">
        <div class="row">

          <div class="col-12">
            <div class="page-header">
              <h2 class="d-inline"><span class="fs-20">User Profile</span></h2>
              <div class="pull-right text-end">
                <h3 class="fs-20"><?php echo e(dateFormat($user->created_at)); ?></h3>
              </div>
            </div>
          </div>
          <!-- /.col -->
        </div>


        <form method="post" id="manageprofileform" enctype="multipart/form-data">
          <?php echo csrf_field(); ?>

          <div class="row">

            <div class="col-sm-12 invoice-col mb-15">
              <div class="invoice-details row no-margin">

              



        
     <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Phone</label>
                    <input type="text" name="phone_no" title="Phone required" class="form-control " placeholder="Phone" value="<?php echo e($user?$user->phone_no:''); ?>" />
                    <?php if($errors->has('phone_no')): ?>
                    <div class="invalid-feedback" style="display:block"><?php echo e($errors->first('phone_no')); ?></div>
                    <?php endif; ?>
                  </div>
                </div>

<!-- email  -->

 <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Email</label>
                    <input type="email" name="email" title="Email required" class="form-control " placeholder="Email" value="<?php echo e($user?$user->email:''); ?>" />
                    <?php if($errors->has('email')): ?>
                    <div class="invalid-feedback" style="display:block"><?php echo e($errors->first('email')); ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                   <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Wallet Address</label>
                    <input type="text" name="wallet_address" title="Wallet Address required" class="form-control " placeholder="Wallet Address" value="<?php echo e($user?$user->wallet_address:''); ?>" />
                    <?php if($errors->has('wallet_address')): ?>
                    <div class="invalid-feedback" style="display:block"><?php echo e($errors->first('wallet_address')); ?></div>
                    <?php endif; ?>
                  </div>
                </div>

                 <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Remark</label>
                    <textarea name="remark" class="form-control" ></textarea>
                  </div>
                </div>


                 <div class="col-md-4 col-lg-4 mb-15">

                  <input type="hidden" name="id" value="<?php echo e($user->id); ?>">
                  <input type="hidden" name="type" value="profile">


                  <button type="submit" class="btn btn-success btn4" id="formvalidate" data-form="manageprofileform">Update</button>
                </div>


              </div>
            </div>

          </div>
        </form>


     <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Email  </th>
                                <th>Phone</th>
                              
                                <th>Wallet Address </th>
                                <th>Created At </th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php $__currentLoopData = $profile_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <tr>
                            <td><?php echo e($history->email); ?></td>
                            <td><?php echo e($history->phone_no); ?></td>
                            <td><?php echo e($history->wallet_address); ?></td>
                            <td><?php echo e($history->created_at); ?></td>

                          </tr>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>          
                    </table>
                    </div>


      </section>


    </div>

    <div class="col-12 col-lg-5 col-xl-5">
      <div class="box box-widget widget-user">
        <!-- Add the bg color to the header using any of the bg-* classes  <?php echo e(userPic($user->id)); ?> -->
        <div class="widget-user-header bg-img bbsr-0 bber-0" style="background: url('../images/gallery/full/10.jpg') center center;" data-overlay="5">
          <h3 class="widget-user-username text-white"><?php echo e($user->first_name.' '.$user->last_name); ?></h3>
          <h6 class="widget-user-desc text-white"><?php echo e($user->username); ?></h6>
        </div>
        <div class="widget-user-image">
          <img class="rounded-circle" src="<?php echo e(asset('public/uploads/user/'.$user->image)); ?>" alt="User Avatar">
        </div>
        <div class="box-footer">
          <div class="row">
            <div class="col-sm-12">
              <div class="description-block">
                <h5 class="description-header"><?php echo e($referrals->count()); ?></h5>
                <!-- <span class="description-text">DIRECT REFERRALS</span> -->
              </div>
              <!-- /.description-block -->
            </div>
            <!-- /.row -->
          </div>
        </div>
        <div class="box">
          <div class="box-body box-profile">
            <div class="row">
              <div class="col-12">
                <div>
                  <p>User Id :<span class="text-gray ps-10"><?php echo e($user->username); ?></span> </p>
               <p>Email :<span class="text-gray ps-10"><?php echo e($user->email); ?></span> </p> 
               <p>Wallet Address :<span class="text-gray ps-10"><?php echo e($user->wallet_address); ?></span> </p> 
                    
            <p>Phone No. :<span class="text-gray ps-10"><?php echo e($user->phone_no); ?></span></p> 

                </div>
              </div>

              <div class="col-12">
              </div>
            </div>
          </div>
          <!-- /.box-body -->
        </div>


      </div>

       


    </div>






  </div>
</section>
<!-- /.content -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
  $("#manageprofileform").submit(function(e) {
    e.preventDefault();
    $elm = $(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form = $(this);
    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "<?php echo e(route('admin.profile.update')); ?>",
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

        $.each(xhr.responseJSON.errors, function(key, value) {
          if (key == 'message') {
            $('#merror').after("<span class='error text-danger'>" + value + "</span>");
          } else if (key == 'to') {
            $('select[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
          } else {
            $('input[name=' + key + ']').next('.error').remove(); 
            $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
          }
        });
      },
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




  $(document).on('click', '.updateU', function(e) {
    e.preventDefault();
    var status = $(this).attr('data-status');
    var title = $(this).attr('data-title');
    swal({
      title: 'Would you like to ' + title + ' ?',
      text: " ",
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
    }).then((result) => {
      if (result.value) {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        $elm = $(this);
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $.ajax({
          method: "POST",
          url: "<?php echo e(route('admin.pan.status')); ?>",
          data: {
            id: id,
            status: status,
            type: type,
            _token: _token
          },
          success: function(data) {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if (data.valid == 1) {
              redirect_notify(data.msg, 'Please wait while we redirect', window.location.reload(), "success");
            } else {
              notify(data.msg, "info");
              return false;
            }
          }
        });
      }
    })
  });


  $(document).ready(function() {
    $('#country-dropdown').on('change', function() {
      var idCountry = this.value;
      $("#state-dropdown").html('');
      $.ajax({
        url: "<?php echo e(url('fetch-state')); ?>",
        type: "POST",
        data: {
          country_id: idCountry,
          _token: '<?php echo e(csrf_token()); ?>'
        },
        dataType: 'json',
        success: function(res) {
          $('#state-dropdown').html('<option value="">-- Select State --</option>');
          $.each(res.state, function(key, value) {
            $("#state-dropdown").append('<option value="' + value
              .id + '">' + value.name + '</option>');
          });
        }
      });
    });

  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/qpt05qhmbnic/public_html/backend/resources/views/manage/admin/users/update_profile.blade.php ENDPATH**/ ?>