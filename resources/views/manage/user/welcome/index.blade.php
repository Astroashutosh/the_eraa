<head>
    <title>WELCOME LETTER</title>
    <link rel="stylesheet" type="text/css" href="https://stage.cmachine.co.uk/public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<style>

.test{
  background-image:url("<?=$bg?>");
  height:900px !important;
  width:100% !important;
  background-repeat:no-repeat;
  -webkit-background-size:cover;
  -moz-background-size:cover;
  -o-background-size:cover;
  background-size:100% 100%;
}
  .content{
    padding: 2% 7%;
  }
</style>
</head>
<body class="test">
  <div class="container">
      <div class="row">
        <div class="content">
          <center><img src="{{asset('public/uploads/logo/'.$logo)}}" style="width: 100px; margin-top: 150px"></center>
          <?php
          $template = $general->welcome_template;
          $template = str_replace("{name}",$name,$template);
          $template = str_replace("{user_name}",$user_name,$template);
          $template = str_replace("{mobile}",$mobile,$template);
          $template = str_replace("{email}",$email,$template);
          // $message = str_replace("{joined_date}",$url,$template1);
          ?>
          <?=$template?>
        </div>
      </div>
  </div>
</div>
</body>

