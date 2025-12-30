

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
                                <li class="breadcrumb-item active" aria-current="page">Welcome Template</li>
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
              <h4 class="box-title">Welcome Template</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post"  action="<?php echo e(route('update.welcome.template', $general->id)); ?>"  enctype="multipart/form-data">
                 <?php echo csrf_field(); ?>
                  <?php echo e(method_field('put')); ?>

              <div class="box-body">
              
            <div class="form-group">
                <div class="row clearfix">
                 <!-- <div class="col-sm-12">
                        <label>Welcome Template background <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control"><br>
                  </div> -->

                  <div class="col-sm-12">
                        <label>Testimonials & Success Stories<span class="text-danger">*</span></label>
                        <textarea rows="20" id="welcome_template" name="welcome_template" required="" class="form-control " placeholder="Email Content"  ><?php echo e($general?$general->welcome_template:''); ?></textarea>
                  </div>
              
                  
                 
                </div>
            </div>


 <div class="form-group">
                <div class="row clearfix">
             
                  <div class="col-sm-12">
                        <label>Website Sections Content<span class="text-danger">*</span></label>
                        <textarea rows="20" id="website_template" name="website_template" required="" class="form-control " placeholder="Email Content"  ><?php echo e($general?$general->website_template:''); ?></textarea>
                  </div>
      
                </div>
            </div>


 <div class="form-group">
                <div class="row clearfix">
             
                  <div class="col-sm-12">
                        <label>Legal Policy Content<span class="text-danger">*</span></label>
                        <textarea rows="20" id="legal_template" name="legal_template" required="" class="form-control " placeholder="Email Content"  ><?php echo e($general?$general->legal_template:''); ?></textarea>
                  </div>
      
                </div>
            </div>



           

               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  <i class="ti-save-alt"></i> Update
                </button>
              </div>  
            </form>



    <form action="<?php echo e(route('qna.store')); ?>" method="POST" class="p-6 bg-white rounded-xl shadow space-y-4">
        <?php echo csrf_field(); ?>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Question & Answer Form</h2>

        <div id="qna-wrapper" class="space-y-6">
            <?php if($qnas->count()): ?>
                <?php $__currentLoopData = $qnas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $qna): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="qna-group border p-5 rounded-lg shadow-sm bg-gray-50 w-full">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-700">Question <?php echo e($index + 1); ?></h3>
                            <?php if($index > 0): ?>
                                <button type="button" onclick="removeQna(this)" class="bg-danger hover:bg-danger text-white px-3 py-1 rounded">
                                    ❌ Remove
                                </button>
                            <?php endif; ?>
                        </div>
                        <div class="mb-4">
                            <label class="font-semibold text-gray-700">Question</label>
                            <input type="text" name="questions[]" value="<?php echo e($qna->question); ?>" class="form-control mt-1 w-full" required>
                        </div>
                        <div>
                            <label class="font-semibold text-gray-700">Answer</label>
                            <textarea name="answers[]" rows="3" class="form-control mt-1 w-full" required><?php echo e($qna->answer); ?></textarea>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <!-- No records, first will be added with JS -->
            <?php endif; ?>
        </div>

        <div class="flex justify-between items-center">
            <button type="button" onclick="addQna()" class="bg-success hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow">
                ➕ Add More Question
            </button>
            <button type="submit" class="bg-primary hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
                ✅ Submit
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
<script>
   $(function () {
    "use strict";

  // CKEDITOR.replace('welcome_template')
  // CKEDITOR.replace('website_template')
  // CKEDITOR.replace('legal_template')
 
  
  });

</script>

<script>
let questionCount = <?php echo e($qnas->count() ?: 0); ?>;

function addQna(question = '', answer = '') {
    questionCount++;
    const wrapper = document.getElementById('qna-wrapper');

    const qnaDiv = document.createElement('div');
    qnaDiv.className = "qna-group border p-5 rounded-lg shadow-sm bg-gray-50 w-full";
    qnaDiv.innerHTML = `
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700">Question ${questionCount}</h3>
            ${questionCount > 1 ? `
                <button type="button" onclick="removeQna(this)" class="bg-danger hover:bg-danger text-white px-3 py-1 rounded">
                    ❌ Remove
                </button>` : ``}
        </div>

        <div class="mb-4">
            <label class="font-semibold text-gray-700">Question</label>
            <input type="text" name="questions[]" value="${question}" class="form-control mt-1 w-full" required>
        </div>
        <div>
            <label class="font-semibold text-gray-700">Answer</label>
            <textarea name="answers[]" rows="3" class="form-control mt-1 w-full" required>${answer}</textarea>
        </div>
    `;
    wrapper.appendChild(qnaDiv);
}

function removeQna(button) {
    const qnaDiv = button.closest('.qna-group');
    qnaDiv.remove();
    reNumberQuestions();
}

function reNumberQuestions() {
    const qnaGroups = document.querySelectorAll('.qna-group');
    questionCount = 0;
    qnaGroups.forEach((group, index) => {
        questionCount++;
        group.querySelector('h3').textContent = `Question ${questionCount}`;
        const removeBtn = group.querySelector('button');
        if (removeBtn && questionCount === 1) {
            removeBtn.remove();
        }
    });
}

window.addEventListener('DOMContentLoaded', () => {
    if (questionCount === 0) addQna();
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/qpt05qhmbnic/public_html/backend/resources/views/manage/admin/general/welcome_template.blade.php ENDPATH**/ ?>