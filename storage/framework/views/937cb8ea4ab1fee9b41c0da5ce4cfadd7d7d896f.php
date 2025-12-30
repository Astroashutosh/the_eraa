<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>The Eraa</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: radial-gradient(circle at top right, #02121b, #030b13 60%, #000 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: #fff;
      overflow: hidden;
      background-attachment: fixed;
    }

    /* glowing grid pattern background */
    body::before {
      content: "";
      position: absolute;
      width: 100%;
      height: 100%;
      background: url(<?php echo e(asset('public/uploads/banner/loginbg.jpg')); ?>);
      background-size: cover;
      opacity: 0.5;
      z-index: 0;
    }

    .welcome-text {
      text-align: center;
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

    
    
    .login-card {
    position: relative;
    width: 400px;
    max-width: 90%;
    padding: 2.5rem 2.2rem;
    border-radius: 14px;
    background: rgba(0, 20, 25, 0.35);
    box-shadow: 0 0 25px rgba(0, 227, 232, 0.15),
    inset 0 0 18px rgba(0, 227, 232, 0.05);
    border: 1px solid rgba(0, 227, 232, 0.25);
    text-align: center;
    z-index: 2;
    backdrop-filter: blur(18px) saturate(180%);
    transition: all 0.3s ease-in-out;
}

 


.login-card::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 14px;
  padding: 1px;
  background: linear-gradient(135deg, #00e3e8 0%, transparent 100%);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  pointer-events: none;
  z-index: 3;
  opacity: 0.35;
}


    .login-card .era-logo {
      font-size: 26px;
      font-weight: 600;
      color: #00e3e8;
      margin-bottom: 25px;
    }

    .login-card input.form-control {
      background: transparent;
      border: 1px solid rgba(255, 255, 255, 0.2);
      color: #00e3e8;
      border-radius: 6px;
      height: 42px;
      text-align: center;
    }

    .login-card input.form-control:focus {
      border-color: #00e3e8;
      box-shadow: 0 0 10px #00e3e8;
      outline: none;
      color: #00e3e8;
    }

    .btn-connect {
      background: #1458e4;
      border: none;
      color: #fff;
      font-weight: 500;
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      margin-top: 15px;
      transition: 0.3s;
    }

    .btn-connect:hover {
      background: #1e63f0;
      box-shadow: 0 0 12px #1458e4;
    }

    .btn-login {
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

    .btn-login:hover {
      background: #04f2f7;
      box-shadow: 0 0 15px #00e3e8;
    }

    .bottom-links {
      margin-top: 15px;
      font-size: 13px;
      color: #aaa;
    }

    .bottom-links a {
      color: #00e3e8;
      text-decoration: none;
    }

    .bottom-links a:hover {
      text-decoration: underline;
    }

    .form-check {
      margin-top: 10px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #bbb;
      font-size: 13px;
    }

    @media (max-width: 480px) {
      .login-card {
        width: 90%;
        padding: 1.5rem;
      }
      .welcome-text h2 {
        font-size: 22px;
      }
    }



  </style>
</head>

<body>
  <div class="welcome-text">
    <h2>Welcome to <span>The Eraa</span></h2>
    <p>Log in and continue your journey<br>to financial freedom</p>
  </div>

  <div class="login-card">
    <div class="era-logo"> <img alt="image" src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" class="header-logo"  height="130px" /> </div>

    <form method="post" id="loginByWeb3">
      <?php echo csrf_field(); ?>
      <div class="form-group mb-3">
        <input type="text" class="form-control" readonly value="Connected Wallet: Not Connected..." id="wallet_status">
      </div>

      <button type="button" id='connect_wallet_btn' class="btn btn-connect" style="background:linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); color:white;"  onclick="getAccount()">Connect Wallet</button>
      <button type="submit" class="btn btn-login btn4" style="background:linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); color:white;" >Login</button>

      <div class="form-check">
        <div>
          <input type="checkbox" id="remember" class="form-check-input" checked>
          <label for="remember" class="form-check-label">Remember this Device</label>
        </div>
        <a href="<?php echo e(route('loginmanual')); ?>" style="color:#00e3e8;">Manual Login</a>
      </div>

      <div class="bottom-links">
        Don't have an account? <a href="<?php echo e(route('register')); ?>">Sign Up</a>
      </div>
    </form>
  </div>

  <!-- JS & Web3 -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/web3/1.5.2/web3.min.js"></script>

  <script>
    const web3 = new Web3(window.ethereum);

    async function getAccount() {
      if (web3) {
        try {
          const chainId = await ethereum.request({ method: 'eth_chainId' });
          const numericChainID = Web3.utils.hexToNumber(chainId);
          if (numericChainID) {
            const accounts = await ethereum.request({ method: 'eth_requestAccounts' });
            const account = accounts[0];
            $("#wallet_status").val("Connected Wallet: " + account.substring(0, 5) + "..." + account.substring(35));
               $('#connect_wallet_btn').text('Wallet Connected');
            $(".header_wallet_address").html(account.substring(0, 5) + "..." + account.substring(35));
            return account;
          } else {
            toastr.error("Please select Binance Mainnet network on Wallet.");
          }
        } catch (err) {
          toastr.error("Wallet not connected");
        }
      } else {
        alert("Wallet Not Detected.");
      }
    }

    window.addEventListener('load', getAccount);

    $(document).ready(function() {
      $("#loginByWeb3").submit(async function(e) {
        e.preventDefault();
        var elm = $(".btn4");
        elm.hide();
        elm.after('<span style="color:#00e3e8; display:block; text-align:center; padding-top:10px;" class="submit-loading">Loading...</span>');
        account = await getAccount();
        const inputField = `<input hidden type="text" name="wallet_address" value="${account}">`;
        $('#loginByWeb3').append(inputField);
        var formData = new FormData(this);
        $.ajax({
          method: 'post',
          url: "<?php echo e(route('loginByWeb3')); ?>",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          success: function(resp) {
            if (resp.status == 200) window.location.href = resp.url;
            else toastr.error(resp.msg);
            $(".submit-loading").remove();
            elm.show();
          },
          error: function(xhr) {
            $(".submit-loading").remove();
            elm.show();
            $.each(xhr.responseJSON.errors, function(key, value) {
              toastr.error(value[0]);
            });
          },
        });
      });
    });
  </script>
</body>
</html>
<?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/auth/login.blade.php ENDPATH**/ ?>