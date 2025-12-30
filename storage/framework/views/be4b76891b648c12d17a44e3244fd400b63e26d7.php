<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>The Eraa – Sign Up</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('public/login_css/css/bootstrap.min.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
  
  
      .form-check {
      margin-top: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #bbb;
      font-size: 13px;
    }
  
  
body {
  margin: 0;
  min-height: 100vh;
  font-family: 'Roboto', sans-serif;
  color: #00e3e8;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
      background: url('https://media.licdn.com/dms/image/v2/C4E1BAQE4_BgkTuufUA/company-background_10000/company-background_10000/0/1603353263470/cpu_24_7_gmbh_cover?e=2147483647&v=beta&t=NrtiyFxVRJV3SAyjOFb2RfPDExX6EWwq45YBXoRrtZ8');
     /*  background: radial-gradient(circle at top right, #02121b, #030b13 60%, #000 100%); */

  background-size: cover;
  background-color: #010a0c;
}


    body::before {
      content: "";
   /*   position: absolute;
      width: 100%;
      height: 100%;
      background: url('https://media.licdn.com/dms/image/v2/C4E1BAQE4_BgkTuufUA/company-background_10000/company-background_10000/0/1603353263470/cpu_24_7_gmbh_cover?e=2147483647&v=beta&t=NrtiyFxVRJV3SAyjOFb2RfPDExX6EWwq45YBXoRrtZ8');
      background-size: cover; */
      opacity: 0.5;
      z-index: 0;
    }

 .welcome-text {
      text-align: center;
         padding-top: 30px;

      margin-bottom: 25px;
      position: relative;
      z-index: 2;
    }

    .welcome-text h2 {
      font-weight: 600;
      font-size: 28px;
      color: #fff;
      margin-bottom: 8px;
    }

    .welcome-text h2 span {
      color: #00e3e8;
    }

    .welcome-text p {
      color: #cdd7e1;
      font-size: 14px;
      margin: 0;
    }


/* Container */

 /* .container {
  position: relative;
  width: 400px;
  max-width: 90%;
  padding: 2.5rem 2.2rem;
  border-radius: 14px;
  background: linear-gradient(145deg, rgba(0, 20, 25, 0.98), rgba(0, 40, 50, 0.9));
  box-shadow:
    0 0 25px rgba(0, 227, 232, 0.15),
    inset 0 0 18px rgba(0, 227, 232, 0.05);
  border: 1px solid rgba(0, 227, 232, 0.25);
  
  z-index: 2;
  backdrop-filter: blur(10px);
  transition: all 0.3s ease-in-out;
}*/

  
  .container {
  position: relative;
  width: 400px;
  max-width: 90%;
  padding: 2.5rem 2.2rem;
  border-radius: 14px;
  
  /* translucent glass effect */
  background: rgba(0, 20, 25, 0.35); /* translucent base */
  backdrop-filter: blur(18px) saturate(180%);
  -webkit-backdrop-filter: blur(18px) saturate(180%);

  border: 1px solid rgba(0, 227, 232, 0.25);
  box-shadow:
    0 0 25px rgba(0, 227, 232, 0.15),
    inset 0 0 18px rgba(0, 227, 232, 0.05);

  transition: all 0.3s ease-in-out;
  z-index: 2;
}


/* Logo */
.logo {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 25px;
}

.logo img {
  width: 130px;
  filter: drop-shadow(0 0 10px rgba(0,227,232,0.6));
}

/* Floating input */
.floating-input {
  position: relative;
  margin-bottom: 1.5rem;
}

.floating-input input {
  width: 100%;
  padding: 14px 12px 10px;
  font-size: 15px;
  color: #00e3e8;
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 6px;
  outline: none;
  transition: 0.3s ease;
}

.floating-input label {
  position: absolute;
  top: 13px;
  left: 12px;
  color: #9bbcc0;
  font-size: 14px;
  pointer-events: none;
  transition: all 0.3s ease;
}

.floating-input input:focus,
.floating-input input:valid {
  border-color: #00e3e8;
  box-shadow: 0 0 10px #00e3e8;
}

.floating-input input:focus + label,
.floating-input input:valid + label {
  top: -9px;
  left: 10px;
  background: #000f12;
  padding: 0 5px;
  color: #00e3e8;
  font-size: 12px;
}

/* Radio buttons */
.position-group {
  display: flex;
  justify-content: space-between;
  margin-bottom: 1.8rem;
}

.position-group label {
  color: #00e3e8;
  font-size: 14px;
}

/* Button */
/* .btn-primary {
  background: linear-gradient(90deg, #00e3e8 0%, #007d83 100%);
  border: none;
  color: #000;
  font-weight: 500;
  letter-spacing: 0.5px;
  border-radius: 6px;
  padding: 12px 0;
  transition: all 0.3s ease;
  box-shadow: 0 0 15px rgba(0, 227, 232, 0.4);
} */



   .btn-primary {
      background: #00e3e8;
      border: none;
      color: #000;
      font-weight: 600;
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      margin-top: 15px;
      transition: 0.3s;
    }

.btn-primary:hover {
  box-shadow: 0 0 25px rgba(0, 227, 232, 0.7);
  transform: translateY(-1px);
}

/* Disabled */
.disabled {
  opacity: 0.6 !important;
  pointer-events: none !important;
}

/* Login link */
a.login-link {
  display: block;
  text-align: center;
  color: #00e3e8;
  margin-top: 20px;
  text-decoration: none;
  transition: 0.3s;
}

a.login-link:hover {
  color: #00faff;
}

/* Connected Wallet text */
.subtitle {
  color: #00e3e8;
  text-align: center;
  margin-bottom: 25px;
  font-size: 15px;
}
</style>
</head>

<body>

  <!-- <div class="page-title">Welcome to The Eraa</div> -->
    <div class="welcome-text">
    <h2>Welcome to <span>The Eraa</span></h2>
    <!-- <p>Log in and continue your journey<br>to financial freedom</p> -->
  </div>

  <div class="container">
    <div class="logo">
      <img src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" alt="The Eraa Logo">
    </div>

  
    <form id="login" method="post" class="login form-group mb-0">
      <?php echo csrf_field(); ?>

     

      <div class="floating-input">
        <input type="text" name="username" id="username" autocomplete="off" required>
        <label for="name">Username</label>
      </div>

      <div class="floating-input">
        <input type="password" name="password" id="password" autocomplete="off" required>
        <label for="email">Password</label>
      </div>

     

      <input id='bnb_amount' hidden name='bnb_amount'>

      <button class="btn btn-primary btn-block bigbtn btn4" style="background:linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); color:white;" type="submit" value="1" name="register" id="formvalidate" data-form="register">
        Login
      </button>
      
      
      
       <div class="form-check">
        <div>
          <input type="checkbox" id="remember" class="form-check-input" checked>
          <label for="remember" class="form-check-label">Remember this Device</label>
        </div>
        <a href="<?php echo e(route('login')); ?>" style="color:#00e3e8;">Wallet Login</a>
      </div>
      
    </form>

    <a href="<?php echo e(route('register')); ?>" class="login-link">Don't have an account? Register</a>
  </div>







  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <!-- <script src="<?php echo e(asset('public/login_css/js/jquery-3.3.1.min.js')); ?>"></script> -->
    <script src="<?php echo e(asset('public/login_css/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/login_css/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/login_css/js/main.js')); ?>"></script>

 
 
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  

 



<script>
 
 
 


   $("#login").submit(async function(e) {
   e.preventDefault();
     $elm = $(".btn4");
         $elm.hide();
         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
 

               $form = $(this);
               var formData = new FormData(this);
               $.ajax({
                  method: 'POST',
                  url: "<?php echo e(route('login')); ?>",
                  data: formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(resp) {
                      
                  
                  // resp = JSON.parse(resp);
                       console.log(resp.msg);
                     $(".submit-loading").remove();
                     $elm.show();
                     if (resp.status == 200) {

                        toastr.success(resp.msg);
                        window.location.href = resp.url;

                     } else if (resp.valid == 2) {

                        redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                     } else {

                        toastr.error(resp.msg);
                        //$('#error').html(resp.msg);
                     }

                     return false;
                  },
                  error: function(xhr) {
                     $(".submit-loading").remove();
                     $elm.show();
                     
                     $.each(xhr.responseJSON.errors, function(key, value) {

                        toastr.error(value);
                       
                     });
                  },
               });

        


   });






    



   </script>

 
 



</body>
</html>
<?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/auth/login_manual.blade.php ENDPATH**/ ?>