
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css">
  .invalid-feedback {
    display: block;
  }
</style>
<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">Profile</h4>
    </li>
  </ul>
  <div class="section-body">
    <div class="row mt-sm-4">
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card author-box">
          <div class="card-body">
            <div class="author-box-center">
              <?php if(!empty($user)): ?>
              <img class="rounded-circle author-box-picture" src="<?php echo e(asset('public/uploads/user/'.$user->image)); ?>" alt="image">
              <?php endif; ?>
              <div class="clearfix"></div>
              <div class="author-box-name">
                <a href="#"><?php echo e($user->first_name.' '.$user->last_name); ?></a>
              </div>
              <div class="author-box-job">Member </div>
            </div>
            <div class="text-center">
              <div class="author-box-description">
                <p>
                </p>
              </div>
              
              <div class="w-100 d-sm-none"></div>
            </div>
          </div>
        </div>


<?php
    $user = Auth::user();
    $borderStyle = '';

    if ($user) {
        switch ($user->package_id) {
            case 1:
                $borderStyle = 'border: 2px solid blue !important;';
                break;
            case 2:
                $borderStyle = 'border: 2px solid green !important;';
                break;
            case 3:
                $borderStyle = 'border: 2px solid #f7832a !important;';
                break;
            case 4:
                $borderStyle = 'border: 2px solid gold !important;';
                break;
                case 5:
                $borderStyle = 'border: 2px solid gray !important;';
                break;
        }
    }
?>

        <div class="card" style="<?php echo e($borderStyle); ?>">

<div class="card-header" style="<?php echo e($borderStyle); ?>">
    <h4>Personal Details</h4>
</div>



          
          <div class="card-body">
            <div class="py-4">
              <p class="clearfix">
                <span class="float-left">
                  User Id
                </span>
                <span class="float-right text-muted">
                  <?php echo e($user->username); ?>

                </span>
              </p>




<p class="clearfix">
                <span class="float-left">
                 Sponsor ID
                </span>
                <span class="float-right text-muted">
                  <?php echo e($sponsor_id); ?>

                </span>
              </p>



              
<p class="clearfix">
                <span class="float-left">
                Email Address
                </span>
                <span class="float-right text-muted">
                  <?php echo e(Auth::user()->email); ?>

                </span>
              </p>

              <p class="clearfix">
                <span class="float-left">
                Registration Date
                </span>
                <span class="float-right text-muted">
                  <?php echo e(Auth::user()->created_at); ?>

                </span>
              </p>


              
           <p class="clearfix">
                        <span class="float-left">
                          Wallet Address
                        </span>
                         <span class="float-right text-muted">
                          <b><?php echo e(substr($user->wallet_address,0,10)); ?>........ &nbsp;<a href="javascript:void(0)" class="copyclipboard0" onclick="getClipboard('copyclipboard0')" data-bs-toggle="tooltip" data-placement="top" title="Copy wallet address" data-clipboard-text="<?php echo e(Auth::user()->wallet_address ?? '...'); ?>" style="display: inherit;font-size: 10px">
                            <?php if( Auth::user()->wallet_address): ?>
                <i data-feather="copy"></i></a></b>
                            <?php else: ?>
                            <?php endif; ?>
              </span>
              </p>
   
              
              <p class="clearfix">
                <span class="float-left">
                  Account Status
                </span>
                <span class="float-right text-muted">
                  <?php if(Auth::user()->status==1): ?>
                  <span class="badge badge-pill badge-success">Active</span>
                  <?php elseif(Auth::user()->is_block=='yes'): ?>
                  <span class="badge badge-pill badge-danger">Blocked</span>
                  <?php elseif(Auth::user()->is_suspend=='yes'): ?>
                  <span class="badge badge-pill btn-warning">Suspended</span>
                  <?php else: ?>
                  <span class="badge badge-pill badge-danger">Inactive</span>
                  <?php endif; ?>
                </span>
              </p>
              
            </div>
          </div>
        </div>
      </div>
   
    </div>
  
    </form>
  </div>

   
  </div>
  </div>
  </div>
  </div>
  </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
  // $(document).on('click', '.btn2,.btn1,.btn3', function(e)
  // {
  //      e.preventDefault();
  //      $elm=$(this);
  //           $elm.hide();
  //           $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');  
  // });
  $(".datepicker1").daterangepicker({
    locale: {
      format: "YYYY-MM-DD"
    },
    singleDatePicker: true,
    maxDate: new Date()
  });

  function getFlag(flag) {
    var flg = flag.toLowerCase();
    $(".flag").html('<i class="login__icon flag-icon flag-icon-' + flg + '" title="' + flg + '" id="' + flg + '"></i>')
  }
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
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/profile/update_profile.blade.php ENDPATH**/ ?>