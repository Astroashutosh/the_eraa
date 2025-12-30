 
 <?php $__env->startSection('title'); ?>
 | <?php echo e($page_title); ?>

 <?php $__env->stopSection(); ?>
 <?php $__env->startSection('content'); ?>



 <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
 <style>
   .mybtn {
     /* background: linear-gradient(135deg, #00191b 0%, #00393f 50%); */
     background: #ffa117;
     border-color: transparent !important;
     color: white;
   }


   #unlockRange::-webkit-slider-thumb {
     -webkit-appearance: none;
     appearance: none;
     background: #00e3e8;
   }

   #mines::-webkit-slider-thumb {
     -webkit-appearance: none;
     appearance: none;
     background: #00e3e8;
   }


   #deposit_wallet,
   #withdrawl_wallet {
     color: #ffffff;
     font-weight: 900;
   }

   #allBetsBtn:hover {
     background: none !important;
   }

   #myBetsBtn:hover {
     background: none !important;
   }


   .table:not(.table-sm) thead th {
     background: none !important;
     color: #00e3e8;
   }


   td,
   th {
     background-color: none !important;
     text-align: center;
     color: #00e3e8;
   }


   #dtable_1 td:first-child img,
   #dtable_1 td:first-child svg {
     width: 30px;
     height: 30px;
     object-fit: cover;
   }

   .slider-container {
     background-color: rgb(34, 35, 40);
     padding: 15px 20px;
     border-radius: 6px;
     width: 320px;
   }


   .range-wrapper {
     display: flex;
     align-items: center;
     justify-content: space-between;
   }

   input[type=range] {
     -webkit-appearance: none;
     width: 100%;
     height: 6px;
     border-radius: 5px;
     background: #ffa117;
     outline: none;
     transition: background 450ms ease-in;
     margin: 0 10px;
   }

   input[type=range]::-webkit-slider-thumb {
     -webkit-appearance: none;
     width: 11px;
     height: 18px;
     border-radius: 30%;
     background: #fff;
     box-shadow: rgb(59, 193, 23);
     cursor: pointer;
   }

   input[type=range]::-moz-range-thumb {
     width: 11px;
     height: 18px;
     border-radius: 30%;
     background: #fff;
     box-shadow: rgb(59, 193, 23);
     cursor: pointer;
   }




   .grid::after {
     background-image: url("<?php echo e(asset('public/img/main-block-2.png')); ?>");
     content: "";
     position: absolute;
     width: 11rem;
     height: 3.625rem;
     background-repeat: no-repeat;
     background-size: contain;
     background-position: center center;

     top: -2.0000rem;
     right: 0.125rem;
     display: block;
   }


   .grid-wrap::before {
     background-image: url("<?php echo e(asset('public/img/main-block-1.png')); ?>");
     content: "";
     position: absolute;
     width: 5.3125rem;
     height: 0.875rem;
     background-repeat: no-repeat;
     background-size: contain;
     background-position: center center;
     z-index: 1;
     top: -0.125rem;
     left: 0;
     display: block;
   }



   .modal {
     position: fixed;
     top: 0;
     left: 0;
     width: 100%;
     height: 100%;
     background: rgba(0, 0, 0, 0.6);
     display: none;
     justify-content: center;
     align-items: center;
     z-index: 10;
   }

   /* Small box inside modal */
   
   
   
   
    .modal-content {
    padding: 4rem 3rem;
    background: #1a2c38;
    border: 6px solid #00e701;
    box-shadow: 0 0 20px #00e701;
    border-radius: 30px;
    width: 150px;
    height: 140px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: #00ff80;
    text-align: center;
    position: relative;
}

   .modal-content h1 {
     color: #00e701;
     font-size: 1.8em;
     margin: 0;
   }
   
   
   
   .modal-content p {
    font-size: 1.25em;
    color: #00e701;
    margin-top: 2px;
    margin-bottom: 5px;
}

 
   /* Professional OK button */
   .ok-btn {
     padding: 8px 20px;
     border: none;
     border-radius: 8px;
     background: linear-gradient(90deg, #00e701, #00ff80);
     color: #0a0a0a;
     font-weight: 600;
     font-size: 0.95em;
     cursor: pointer;
     box-shadow: 0 0 10px #00e701;
     transition: all 0.2s ease-in-out;
   }

   .ok-btn:hover {
     transform: scale(1.05);
     box-shadow: 0 0 15px #00ff80;
   }



   .disabled {
     opacity: 0.4;
     pointer-events: none;
   }

   :root {
     --bg-2: #0b1720;
     --muted: #00e3e8;
     --accent: #00e3e8;
     --card: #0e1b22;
     --glass: rgba(255, 255, 255, 0.02);
   }

   * {
     box-sizing: border-box
   }

   html,
   body {
     height: 100%
   }


   /* container */
   .container {
     padding: 2rem;
     width: 1260px;
     max-width: 100%;
     display: flex;
     /* gap:18px;  */
     border-radius: 12px;
     overflow: hidden;
     align-items: stretch;
     background-color: #0f212e;
     box-shadow: 0 12px 40px rgba(0, 0, 0, 0.6);
   }

   /* left side */
   .side {
     width: 360px;
     /* background: linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); */
     /* background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.008)); */
     background-color: #213743;
     padding: 18px;
     border-radius: 0px;
     border: 1px solid rgba(255, 255, 255, 0.02);
     display: flex;
     flex-direction: column;
     gap: 12px;
     min-height: 650px;
   }

   /* header tabs (only buttons) */
   /* Tabs container full width */
   .tabs {
     display: flex;
     gap: 10px;
     width: 100%;
     /* full width of parent */
   }

   /* Each tab takes equal space */
   .tab {
     flex: 1;
     /* ensures equal width */
     padding: 10px 14px;
     border-radius: 22px;
     text-align: center;
     font-weight: 700;
     font-size: 14px;
     cursor: pointer;
     color: var(--muted);
     background: linear-gradient(180deg, rgba(0, 0, 0, 0.18), rgba(0, 0, 0, 0.1));
     border: 1px solid rgba(255, 255, 255, 0.02);
     box-sizing: border-box;
     /* ensures padding doesn't break width */
   }

   .tab.active {
     background: #2F4553;
     color: var(--accent);
     box-shadow: 0 8px 24px rgba(24, 210, 110, 0.04), inset 0 -1px 0 rgba(255, 255, 255, 0.02);
   }

   /* field card */
   /* .field{ background:var(--card); padding:10px; border-radius:10px; border:1px solid rgba(255,255,255,0.02); display:flex;flex-direction:column; gap:8px;margin-bottom: 20px;} */
   .field {
     padding: 10px;
     border-radius: 10px;
     display: flex;
     flex-direction: column;
     gap: 8px;
   }

   .label {
     font-size: 13px;
     color: var(--muted)
   }

   /* bet input layout: input left, 1/2 & 2x right */
   .bet-row {
     display: flex;
     gap: 10px;
     align-items: center;
   }

   .bet-input {
     flex: 1;
     display: flex;
     align-items: center;
     position: relative;
   }

   .input,
   select {
     width: 100%;
     padding: 10px 12px;
     border-radius: 8px;
     border: 1px solid rgba(255, 255, 255, 0.03);
     background: #0f212e;
     color: #00e3e8;
     font-weight: 700;
   }

   .side-actions {
     display: flex;
     flex-direction: row;
     gap: 8px;
     /* min-width: 92px; */
   }

   .small-btn {
     padding: 8px 10px;
     border-radius: 8px;
     border: none;
     background: rgba(0, 0, 0, 0.16);
     color: var(--muted);
     font-weight: 700;
     cursor: pointer;
   }

   /* full width buttons (each on its own row) */
   .btn-full {

     /*  width: 100%; */

     padding: 12px 14px;
     border-radius: 8px;
     border: none;
     cursor: pointer;
     font-weight: 800;
     font-size: 15px;
   }

   .btn-start {
     background: linear-gradient(90deg, var(--accent), #0bd27b);
     color: #02110a;
     box-shadow: 0 12px 36px rgba(24, 210, 110, 0.12);
   }

   /* small meta */
   .meta {
     font-size: 13px;
     color: var(--muted);
     margin-top: 10px;
   }

   /* auto specific */
   .auto-card {
     display: none;
     flex-direction: column;
     gap: 10px;
   }

   .row {
     display: flex;
     gap: 8px;
     align-items: center;
   }

   /* advanced toggle (right) */
   .advanced-row {
     display: flex;
     justify-content: space-between;
     align-items: center;
     gap: 10px;
   }

   .toggle {
     width: 48px;
     height: 26px;
     background: rgba(255, 255, 255, 0.06);
     border-radius: 20px;
     position: relative;
     cursor: pointer;
     border: 1px solid rgba(255, 255, 255, 0.03);
   }

   .knob {
     position: absolute;
     top: 3px;
     left: 3px;
     width: 20px;
     height: 20px;
     border-radius: 50%;
     background: #fff;
     transition: all .18s cubic-bezier(.2, .9, .2, 1);
     box-shadow: 0 6px 18px rgba(1, 10, 8, 0.2);
   }

   .toggle.on {
     background: linear-gradient(90deg, rgba(24, 210, 110, 0.14), rgba(24, 210, 110, 0.04));
   }

   .toggle.on .knob {
     left: 25px;
     background: #0b2a1a;
   }

   /* advanced fields shown only when toggle on */
   .advanced-fields {
     display: none;
     flex-direction: column;
     gap: 8px;
   }

   /* on win / on loss cards */
   .adv-row {
     display: flex;
     gap: 8px;
     align-items: center;
   }

   .adv-btn {
     padding: 8px 10px;
     border-radius: 8px;
     border: none;
     background: rgba(0, 0, 0, 0.18);
     color: var(--muted);
     font-weight: 700;
     cursor: pointer;
     min-width: 90px;
   }

   /* coin icon in inputs */
   .coin-inline {
     width: 36px;
     height: 36px;
     border-radius: 50%;
     display: flex;
     align-items: center;
     justify-content: center;
     background: linear-gradient(180deg, #f6a93b, #f59f2a);
     border: 2px solid rgba(255, 255, 255, 0.04);
   }

   /* right game area */
   .game {
     flex: 1;
     position: relative;
     background-image: url("<?php echo e(asset('public/img/bg.png')); ?>");
     background-size: cover;
     background-repeat: no-repeat;
     background-position: center center;
     align-items: center;
     justify-content: center;
     /* background:linear-gradient(180deg, rgba(7,20,24,0.6), rgba(8,18,20,0.5));  */
     padding: 5px;
     border-radius: 0px;
     border: 1px solid rgba(255, 255, 255, 0.02);
     display: flex;
     flex-direction: column;
     gap: 12px;
     min-height: 560px;
   }

   .hint {
     color: var(--muted);
     font-size: 14px;
   }

   /* grid */
   .grid-wrap {
     position: relative;
     background: rgb(17, 18, 20);
     display: flex;
     align-items: center;
     justify-content: center;
   }

   .grid {
     position: relative;
     width: 500px;
     max-width: 100%;
     display: grid;
     grid-template-columns: repeat(5, 1fr);
     gap: 12px;
     padding: 12px;
   }

   /* tile */
   .tile {

     background: #213743;
     /* background: linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); */
     /*background:url('<?php echo e(asset("public/img/mineEffect.gif")); ?>') center/cover no-repeat; */
     height: 92px;
     border-radius: 10px;
     display: flex;
     align-items: center;
     justify-content: center;
     position: relative;
     border: 1px solid rgba(255, 255, 255, 0.02);
     cursor: pointer;
     transition: transform .12s ease, box-shadow .12s ease, background .12s ease;
     /* box-shadow: 0 8px 18px rgba(0,0,0,0.6), inset 0 -6px 0 rgba(0,0,0,0.12); */
   }

   .tile:hover {
     transform: translateY(-6px);
   }

   .tile.revealed {
     background: linear-gradient(180deg, rgba(24, 210, 110, 0.07), rgba(24, 210, 110, 0.02));
     box-shadow: 0 18px 48px rgba(24, 210, 110, 0.06), inset 0 6px 18px rgba(24, 210, 110, 0.03);
     border: 1px solid rgba(24, 210, 110, 0.18)
   }

   .tile.mine {
     background: linear-gradient(180deg, rgba(255, 60, 60, 0.06), rgba(255, 20, 20, 0.02));
     border: 1px solid rgba(255, 80, 80, 0.18);
     box-shadow: 0 12px 36px rgba(255, 60, 60, 0.03)
   }

   /* overlay that initially shows text amount - hidden until click */
   .tile .initial-text {
     font-weight: 800;
     color: #cfe9e0;
     font-size: 14px;
     pointer-events: none;
     text-align: center;
     display: none;
     /* hide until clicked */
     align-items: center;
     justify-content: center;
     width: 100%;
     height: 100%;
   }

   .overlay {
     position: absolute;
     inset: 0;
     display: flex;
     align-items: center;
     justify-content: center;
     flex-direction: column;
     color: #02110a;
     font-weight: 800;
     pointer-events: none;
     border-radius: 10px;
   }

   .mult {
     background: linear-gradient(90deg, #ffffff, #ffffff);
     padding: 8px 12px;
     border-radius: 8px;
     font-size: 16px;
     color: #02110a;
   }

   .sub {
     font-size: 11px;
     color: rgba(2, 17, 10, 0.8);
     margin-top: 6px;
     font-weight: 700;
   }

   /* gem icon container */
   .gem {
     position: absolute;
     width: 54px;
     height: 54px;
     filter: drop-shadow(0 8px 26px rgba(24, 210, 110, 0.14));
     transform: translateY(3px);
   }

   /* mine dot */
   .mine-dot {
     width: 36px;
     height: 36px;
     border-radius: 50%;
     background: radial-gradient(circle at 30% 30%, #ff6b6b, #c92a2a);
     display: flex;
     align-items: center;
     justify-content: center;
     color: #00e3e8;
     font-weight: 900;
     font-size: 18px;
     box-shadow: 0 8px 20px rgba(201, 42, 42, 0.18);
   }

   /* MOBILE RESPONSIVE STYLES */
   @media (max-width: 917px) {
     body {
       padding: 12px;
       align-items: flex-start;
     }

     .container {
       width: 100%;
       flex-direction: column;
       max-width: 500px;
       margin: 0 auto;
     }

     .side {
       width: 100%;
       min-height: auto;
       padding: 16px;
     }

     .game {
       min-height: auto;
       padding: 16px;
       align-items: stretch;
     }

     .grid {
       width: 100%;
       grid-template-columns: repeat(5, 1fr);
       gap: 8px;
       padding: 8px;
     }

     .tile {
       height: 60px;
       font-size: 12px;
     }

     .gem {
       width: 36px;
       height: 36px;
     }

     .mine-dot {
       width: 24px;
       height: 24px;
       font-size: 14px;
     }

     .bet-row {
       flex-wrap: wrap;
     }

     .side-actions {
       flex-direction: row;
       /* width: 100%; */
       /* margin-top: 8px; */
     }

     .small-btn {
       flex: 1;
     }

     .adv-row {
       flex-wrap: wrap;
     }

     .adv-btn {
       flex: 1;
       min-width: auto;
     }

     .tabs {
       flex-direction: column;
     }

     .tab {
       margin-bottom: 8px;
     }
   }


   /* ====== Responsive adjustments ====== */

   /* Keep desktop layout for tablets (min-width:481px) */
   @media (max-width: 1050px) and (min-width: 917px) {
     body {
       padding: 16px;
       align-items: center;
       justify-content: center;
     }

     .container {
       width: 100%;
       flex-direction: row;
       /* keep side by side */
       max-width: 1000px;
       /* adjust for tablet */
       margin: 0 auto;
       gap: 12px;
     }

     .side {
       width: 360px;
       min-height: 560px;
       padding: 16px;
     }

     .game {
       flex: 1;
       min-height: 560px;
       padding: 18px;
       align-items: stretch;
     }

     .grid {
       width: 100%;
       grid-template-columns: repeat(5, 1fr);
       gap: 10px;
       padding: 10px;
     }

     .tile {
       height: 80px;
     }

     .gem {
       width: 44px;
       height: 44px;
     }

     .mine-dot {
       width: 28px;
       height: 28px;
       font-size: 16px;
     }

     .tabs {
       flex-direction: row;
       /* keep tabs horizontal */
     }
   }

   /* Mobile devices: stack vertically */
   @media (max-width: 480px) {
     body {
       padding: 12px;
       align-items: flex-start;
       justify-content: flex-start;
     }

     .container {
       padding: 0;
       flex-direction: column;
       width: 100%;
       max-width: 100%;
       margin: 0 auto;
     }

     .side,
     .game {
       width: 100%;
       padding: 12px;
       min-height: auto;
     }

     .grid {
       gap: 6px;
     }

     .tile {
       height: 50px;
     }

     .gem {
       width: 36px;
       height: 36px;
     }

     .mine-dot {
       width: 24px;
       height: 24px;
       font-size: 14px;
     }

     .tabs {
       flex-direction: column;
     }


     .game {
       align-items: stretch;
     }
   }




   /* Extra small screens */
   @media (max-width: 480px) {
     .container {
       max-width: 100%;
     }

     .grid {
       gap: 6px;
     }

     .tile {
       height: 50px;
     }

     .side,
     .game {
       padding: 12px;
     }

     .btn-full {
       padding: 10px 12px;
       font-size: 14px;
     }

     .input {
       padding: 8px 10px;
     }

     .field {
       padding: 8px;
     }

     .grid-wrap::before {
       width: 3.5rem;
       top: -0.225rem;
     }

     .grid::after {
       width: 5.5rem;
       top: -2.0000rem;
     }
   }


@media (max-width: 768px) {
  .container {
    flex-direction: column;  /* stack vertically */
  }

  .game {
    order: 1; /* show game area FIRST */
  }

  .side {
    order: 2; /* show left panel BELOW */
  }
}


 </style>
 <div class="d-flex flex-column flex-md-row justify-content-between mb-4">
   <!-- Deposit Wallet -->
   <div class="d-flex align-items-center text-white fw-semibold rounded-3 overflow-hidden mb-3 mb-md-0" style="background-color:#0f2232;">
     <div class="d-flex align-items-center px-3 fs-6 fw-semibold" style="letter-spacing:0.3px; color:#fff;">


       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
         width="20" height="20" viewBox="0 0 200 200" enable-background="new 0 0 200 200" xml:space="preserve">
         <path fill="#ffffff" opacity="1.000000" stroke="none"
           d="
M106.000000,1.000000 
	C107.388893,1.000000 108.777779,1.000000 110.799980,1.336992      
	C158.720627,8.347915 192.200012,40.752518 199.532730,86.926544 
	C199.961624,89.627258 200.508194,92.309280 201.000000,95.000000 
	C201.000000,99.024544 201.000000,103.049088 200.668396,107.776398 
	C200.236664,108.965485 200.090332,109.447350 200.042984,109.938751 
	C195.777725,154.197983 163.415680,190.097061 120.005524,198.678940 
	C115.686211,199.532852 111.335915,200.230057 107.000000,201.000000 
	C102.975456,201.000000 98.950912,201.000000 94.223114,200.667923 
	C93.198578,200.254303 92.881516,200.128876 92.555405,200.097443 
	C48.092587,195.811813 13.274719,165.266449 3.423173,121.913834 
	C2.669436,118.596954 1.810199,115.304047 1.000000,112.000000 
	C1.000000,104.979050 1.000000,97.958107 1.328665,90.244102 
	C1.791651,88.902435 1.961166,88.258873 2.055269,87.604477 
	C8.105419,45.531963 38.194958,12.894719 79.579811,3.505117 
	C83.063347,2.714754 86.527069,1.837100 90.000000,1.000000 
	C91.388893,1.000000 92.777779,1.000000 94.888123,1.266285 
	C99.073051,1.355047 102.536522,1.177524 106.000000,1.000000 
M48.821785,174.735641 
	C62.055634,184.061417 76.763008,189.547958 92.864113,190.843002 
	C151.490021,195.558365 197.960571,146.349152 190.164062,87.967346 
	C183.599152,38.807964 136.331070,3.584899 87.498589,11.463444 
	C50.889706,17.369854 21.713100,43.836788 13.135017,78.920761 
	C4.265286,115.197556 17.772545,151.889679 48.821785,174.735641 
z" />
         <path fill="#F0D486" opacity="1.000000" stroke="none"
           d="
M105.541931,1.000000 
	C102.536522,1.177524 99.073051,1.355047 95.304787,1.266285 
	C98.361290,1.000000 101.722572,1.000000 105.541931,1.000000 
z" />
         <path fill="#fff" opacity="1.000000" stroke="none"
           d="
M153.993103,61.095985 
	C159.304886,61.096012 164.118530,61.096012 170.088486,61.096012 
	C145.854309,100.945045 122.069168,140.055710 97.856819,179.868851 
	C93.912460,173.201859 90.276535,167.461899 87.160629,161.452316 
	C86.526146,160.228561 87.424789,157.729080 88.331749,156.258759 
	C103.017372,132.451050 117.821884,108.716698 132.586823,84.957870 
	C133.697037,83.171387 134.711441,81.325340 136.064804,79.001373 
	C113.168114,79.001373 90.939079,79.001373 67.590187,79.001373 
	C71.617271,84.238487 75.061890,89.021629 78.897591,93.467354 
	C79.731506,94.433884 81.963432,94.443077 83.556870,94.463104 
	C91.159355,94.558640 98.763702,94.505905 107.277748,94.505905 
	C97.070068,110.728828 87.436417,126.039467 77.357430,142.057861 
	C76.196518,140.223129 75.328552,138.927887 74.536438,137.587830 
	C65.471542,122.252357 56.482651,106.871307 47.302414,91.605301 
	C45.647652,88.853554 45.444965,86.737808 47.144650,83.907448 
	C50.827133,77.775276 54.303070,71.500679 57.497528,65.101654 
	C59.073845,61.944031 61.095966,61.008873 64.518921,61.023438 
	C94.177162,61.149647 123.836182,61.096039 153.993103,61.095985 
z" />
         <path fill="#EBC04A" opacity="1.000000" stroke="none"
           d="
M32.854469,62.414124 
	C38.645184,61.610767 44.510204,61.160404 51.607151,60.615440 
	C47.994701,67.058792 45.121754,72.183128 41.696171,78.293182 
	C38.491222,72.617584 35.709999,67.692352 32.854469,62.414124 
z" />
       </svg>
       &nbsp;
       <span id='deposit_wallet'><?php echo e($user_wallet->deposit_wallet); ?></span>
       &nbsp;

     </div>
     <button class="btn text-white fw-semibold border-0 rounded-0 px-4 py-2"
       style="color:#ffffff; background:#ffa117; width:100%; border-top-right-radius:0.5rem; border-bottom-right-radius:0.5rem;">
       Deposit Wallet
     </button>
   </div>

   
   
   
   <div class="d-flex align-items-center text-white fw-semibold rounded-3 overflow-hidden mb-3 mb-md-0" style="background-color:#0f2232;">
     <div class="d-flex align-items-center px-3 fs-6 fw-semibold" style="letter-spacing:0.3px; color:#fff;">


       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
         width="20" height="20" viewBox="0 0 200 200" enable-background="new 0 0 200 200" xml:space="preserve">
         <path fill="#ffffff" opacity="1.000000" stroke="none"
           d="
M106.000000,1.000000 
	C107.388893,1.000000 108.777779,1.000000 110.799980,1.336992      
	C158.720627,8.347915 192.200012,40.752518 199.532730,86.926544 
	C199.961624,89.627258 200.508194,92.309280 201.000000,95.000000 
	C201.000000,99.024544 201.000000,103.049088 200.668396,107.776398 
	C200.236664,108.965485 200.090332,109.447350 200.042984,109.938751 
	C195.777725,154.197983 163.415680,190.097061 120.005524,198.678940 
	C115.686211,199.532852 111.335915,200.230057 107.000000,201.000000 
	C102.975456,201.000000 98.950912,201.000000 94.223114,200.667923 
	C93.198578,200.254303 92.881516,200.128876 92.555405,200.097443 
	C48.092587,195.811813 13.274719,165.266449 3.423173,121.913834 
	C2.669436,118.596954 1.810199,115.304047 1.000000,112.000000 
	C1.000000,104.979050 1.000000,97.958107 1.328665,90.244102 
	C1.791651,88.902435 1.961166,88.258873 2.055269,87.604477 
	C8.105419,45.531963 38.194958,12.894719 79.579811,3.505117 
	C83.063347,2.714754 86.527069,1.837100 90.000000,1.000000 
	C91.388893,1.000000 92.777779,1.000000 94.888123,1.266285 
	C99.073051,1.355047 102.536522,1.177524 106.000000,1.000000 
M48.821785,174.735641 
	C62.055634,184.061417 76.763008,189.547958 92.864113,190.843002 
	C151.490021,195.558365 197.960571,146.349152 190.164062,87.967346 
	C183.599152,38.807964 136.331070,3.584899 87.498589,11.463444 
	C50.889706,17.369854 21.713100,43.836788 13.135017,78.920761 
	C4.265286,115.197556 17.772545,151.889679 48.821785,174.735641 
z" />
         <path fill="#F0D486" opacity="1.000000" stroke="none"
           d="
M105.541931,1.000000 
	C102.536522,1.177524 99.073051,1.355047 95.304787,1.266285 
	C98.361290,1.000000 101.722572,1.000000 105.541931,1.000000 
z" />
         <path fill="#fff" opacity="1.000000" stroke="none"
           d="
M153.993103,61.095985 
	C159.304886,61.096012 164.118530,61.096012 170.088486,61.096012 
	C145.854309,100.945045 122.069168,140.055710 97.856819,179.868851 
	C93.912460,173.201859 90.276535,167.461899 87.160629,161.452316 
	C86.526146,160.228561 87.424789,157.729080 88.331749,156.258759 
	C103.017372,132.451050 117.821884,108.716698 132.586823,84.957870 
	C133.697037,83.171387 134.711441,81.325340 136.064804,79.001373 
	C113.168114,79.001373 90.939079,79.001373 67.590187,79.001373 
	C71.617271,84.238487 75.061890,89.021629 78.897591,93.467354 
	C79.731506,94.433884 81.963432,94.443077 83.556870,94.463104 
	C91.159355,94.558640 98.763702,94.505905 107.277748,94.505905 
	C97.070068,110.728828 87.436417,126.039467 77.357430,142.057861 
	C76.196518,140.223129 75.328552,138.927887 74.536438,137.587830 
	C65.471542,122.252357 56.482651,106.871307 47.302414,91.605301 
	C45.647652,88.853554 45.444965,86.737808 47.144650,83.907448 
	C50.827133,77.775276 54.303070,71.500679 57.497528,65.101654 
	C59.073845,61.944031 61.095966,61.008873 64.518921,61.023438 
	C94.177162,61.149647 123.836182,61.096039 153.993103,61.095985 
z" />
         <path fill="#EBC04A" opacity="1.000000" stroke="none"
           d="
M32.854469,62.414124 
	C38.645184,61.610767 44.510204,61.160404 51.607151,60.615440 
	C47.994701,67.058792 45.121754,72.183128 41.696171,78.293182 
	C38.491222,72.617584 35.709999,67.692352 32.854469,62.414124 
z" />
       </svg>
       &nbsp;
       <span id='game_deposit_wallet'><?php echo e($user_wallet->game_deposit_wallet); ?></span>
       &nbsp;

     </div>
     <button class="btn text-white fw-semibold border-0 rounded-0 px-4 py-2"
       style="color:#ffffff; background:#ffa117; width:100%; border-top-right-radius:0.5rem; border-bottom-right-radius:0.5rem;">
       Free Token Wallet
     </button>
   </div>
   
   
   
   
   
   <!-- Withdrawal Wallet -->
   <div class="d-flex align-items-center text-white fw-semibold rounded-3 overflow-hidden" style="background-color:#0f2232;">
     <div class="d-flex align-items-center px-3 fs-6 fw-semibold" style="letter-spacing:0.3px; color:#00e3e8;">

       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
         width="20" height="20" viewBox="0 0 200 200" enable-background="new 0 0 200 200" xml:space="preserve">
         <path fill="#ffffff" opacity="1.000000" stroke="none"
           d="
M106.000000,1.000000 
	C107.388893,1.000000 108.777779,1.000000 110.799980,1.336992      
	C158.720627,8.347915 192.200012,40.752518 199.532730,86.926544 
	C199.961624,89.627258 200.508194,92.309280 201.000000,95.000000 
	C201.000000,99.024544 201.000000,103.049088 200.668396,107.776398 
	C200.236664,108.965485 200.090332,109.447350 200.042984,109.938751 
	C195.777725,154.197983 163.415680,190.097061 120.005524,198.678940 
	C115.686211,199.532852 111.335915,200.230057 107.000000,201.000000 
	C102.975456,201.000000 98.950912,201.000000 94.223114,200.667923 
	C93.198578,200.254303 92.881516,200.128876 92.555405,200.097443 
	C48.092587,195.811813 13.274719,165.266449 3.423173,121.913834 
	C2.669436,118.596954 1.810199,115.304047 1.000000,112.000000 
	C1.000000,104.979050 1.000000,97.958107 1.328665,90.244102 
	C1.791651,88.902435 1.961166,88.258873 2.055269,87.604477 
	C8.105419,45.531963 38.194958,12.894719 79.579811,3.505117 
	C83.063347,2.714754 86.527069,1.837100 90.000000,1.000000 
	C91.388893,1.000000 92.777779,1.000000 94.888123,1.266285 
	C99.073051,1.355047 102.536522,1.177524 106.000000,1.000000 
M48.821785,174.735641 
	C62.055634,184.061417 76.763008,189.547958 92.864113,190.843002 
	C151.490021,195.558365 197.960571,146.349152 190.164062,87.967346 
	C183.599152,38.807964 136.331070,3.584899 87.498589,11.463444 
	C50.889706,17.369854 21.713100,43.836788 13.135017,78.920761 
	C4.265286,115.197556 17.772545,151.889679 48.821785,174.735641 
z" />
         <path fill="#F0D486" opacity="1.000000" stroke="none"
           d="
M105.541931,1.000000 
	C102.536522,1.177524 99.073051,1.355047 95.304787,1.266285 
	C98.361290,1.000000 101.722572,1.000000 105.541931,1.000000 
z" />
         <path fill="#fff" opacity="1.000000" stroke="none"
           d="
M153.993103,61.095985 
	C159.304886,61.096012 164.118530,61.096012 170.088486,61.096012 
	C145.854309,100.945045 122.069168,140.055710 97.856819,179.868851 
	C93.912460,173.201859 90.276535,167.461899 87.160629,161.452316 
	C86.526146,160.228561 87.424789,157.729080 88.331749,156.258759 
	C103.017372,132.451050 117.821884,108.716698 132.586823,84.957870 
	C133.697037,83.171387 134.711441,81.325340 136.064804,79.001373 
	C113.168114,79.001373 90.939079,79.001373 67.590187,79.001373 
	C71.617271,84.238487 75.061890,89.021629 78.897591,93.467354 
	C79.731506,94.433884 81.963432,94.443077 83.556870,94.463104 
	C91.159355,94.558640 98.763702,94.505905 107.277748,94.505905 
	C97.070068,110.728828 87.436417,126.039467 77.357430,142.057861 
	C76.196518,140.223129 75.328552,138.927887 74.536438,137.587830 
	C65.471542,122.252357 56.482651,106.871307 47.302414,91.605301 
	C45.647652,88.853554 45.444965,86.737808 47.144650,83.907448 
	C50.827133,77.775276 54.303070,71.500679 57.497528,65.101654 
	C59.073845,61.944031 61.095966,61.008873 64.518921,61.023438 
	C94.177162,61.149647 123.836182,61.096039 153.993103,61.095985 
z" />
         <path fill="#EBC04A" opacity="1.000000" stroke="none"
           d="
M32.854469,62.414124 
	C38.645184,61.610767 44.510204,61.160404 51.607151,60.615440 
	C47.994701,67.058792 45.121754,72.183128 41.696171,78.293182 
	C38.491222,72.617584 35.709999,67.692352 32.854469,62.414124 
z" />
       </svg> &nbsp;
       <span id='withdrawl_wallet'><?php echo e($user_wallet->game_wallet); ?> </span>
       &nbsp;

     </div>
     <button class="btn text-white fw-semibold border-0 rounded-0 px-4 py-2"
       style="color:#ffffff; background:#ffa117; width:100%; border-top-right-radius:0.5rem; border-bottom-right-radius:0.5rem;">
       Game Wallet
     </button>
   </div>
 </div>


 <div class="container">
   <!-- LEFT SIDE -->
  <div class="side">

 


        <div style="display:flex;flex-direction:column;">
         <button id="betBtn" class="mybtn btn-full">Bet</button>
         <button id="randBtn" class="btn-full d-none" style="background:transparent;border:1px solid rgba(255,255,255,0.04);color:var(--muted);font-weight:800">Random Pick</button>

       </div>
     <!-- MANUAL: default visible fields -->



     <div class="field">
       <div class="label">Select Wallet</div>
       <div class="range-wrapper">
         <select id='wallet'>
           <option value='deposit_wallet' selected>Deposit Wallet</option>
           <option value='game_deposit_wallet'>Free Token Wallet</option>
           <option value='game_wallet'>Game Wallet</option>
         </select>

       </div>
     </div>

  <div>


       <div class="field">
         <div style="display:flex;justify-content:space-between;align-items:center">
           <div class="label">Bet Amount</div>

           


         </div>
         <div class="bet-row">
           <div class="bet-input">
             <input id="bet" class="input" min='1' ; type="number" step="0.001" value="1" />

           </div>
           <div class="side-actions">
             <button id="halfBtn" class="small-btn">1/2</button>
             <button id="doubleBtn" class="small-btn">2x</button>
           </div>
         </div>
       </div>

       <div class="field my-3">
         <div class="label">Mines</div>
         <div class="range-wrapper">
           <span id="minValue" class="text-white fw-bold">1</span>
           <input type="range" min="1" max="24" value="1" id="mines">
           <span id="maxValue" class="text-white fw-bold">24</span>
         </div>
       </div>
  
    <div class='my-4' style="display:flex;justify-content:space-between;align-items:center;">
       <div class="tabs">
         <div class="tab active">Active Users : <?php echo e(rand(500,5000)); ?>

         </div>
         <!-- <div id="tabManual" class="tab active">Place bet</div> -->
         <!-- <div id="tabAuto" class="tab">Auto</div> -->
       </div>
     </div>
  
     <!-- Bet (full width) -->
     <div id="manualArea">
    

       <div class="meta ">Total Profit (<span id='multiplier'>1.00x</span>) </div>
       <input id="profit" readonly class="input" type="text" value="0" />
     </div>


     <div class="field" style="margin-top:20px">
       <div class="label ">Unlock withdrawal</div>
       <div class="range-wrapper">
         <span id="minimum" class="text-white fw-bold"><?php echo e($total_bets>30?'30':$total_bets); ?></span>
         <input style='pointer-events:none;' readonly type="range" min="0" max="30" value="<?php echo e($total_bets); ?>" id="unlockRange">
         <span id="maximum" class="text-white fw-bold">30</span>
       </div>
     </div>


   </div>

   <!-- AUTO: appears on tab click -->
   <div id="autoArea" class="auto-card">
     <div class="field">
       <div class="label">Number of Bets</div>
       <input id="numBets" class="input" type="number" value="5" />
     </div>

     <div class="field">
       <div class="advanced-row">
         <div style="font-weight:700;color:#d6efe6">Advanced</div>
         <div id="advToggle" class="toggle" title="Toggle Advanced">
           <div class="knob"></div>
         </div>
       </div>
       <div class="advanced-fields" id="advancedFields">
         <div class="label">On Win</div>
         <div class="row adv-row">
           <button class="adv-btn">Reset</button>
           <button class="adv-btn">Increase by:</button>
           <input class="input" type="number" value="0" placeholder="%" style="flex:1; padding:8px;border-radius:8px" />
           <div style="text-align:center;color:var(--muted);font-weight:700">%</div>
         </div>

         <div class="label">On Loss</div>
         <div class="row adv-row">
           <button class="adv-btn">Reset</button>
           <button class="adv-btn">Increase by:</button>
           <input class="input" type="number" value="0" style="flex:1;padding:8px;border-radius:8px" />
           <div style="text-align:center;color:var(--muted);font-weight:700">%</div>
         </div>

         <div class="label">Stop on Profit</div>
         <div class="row">
           <input class="input" type="number" value="0.00000000" style="flex:1" />
           <div class="coin-inline" title="BTC">
             <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
               <circle cx="12" cy="12" r="10" fill="#f6a93b" />
               <path d="M10.8 7.6c.3-.9 1.3-1.6 2.3-1.6.1 0 .2 0 .3 0l-.3 1.1c-.5 0-1 .2-1.3.6-.3.5-.2 1.1.2 1.6.5.6 1.7.8 2.5.9l-.2 1.2c-.9 0-2.2-.2-3-.7-.9-.6-1.4-1.6-1.1-2.8z" fill="#fff" opacity="0.95" />
             </svg>
           </div>
         </div>

         <div class="label">Stop on Loss</div>
         <div class="row">
           <input class="input" type="number" value="0.00000000" style="flex:1" />
           <div class="coin-inline" title="BTC">
             <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
               <circle cx="12" cy="12" r="10" fill="#f6a93b" />
               <path d="M10.8 7.6c.3-.9 1.3-1.6 2.3-1.6.1 0 .2 0 .3 0l-.3 1.1c-.5 0-1 .2-1.3.6-.3.5-.2 1.1.2 1.6.5.6 1.7.8 2.5.9l-.2 1.2c-.9 0-2.2-.2-3-.7-.9-.6-1.4-1.6-1.1-2.8z" fill="#fff" opacity="0.95" />
             </svg>
           </div>
         </div>
       </div>

       <div style="margin-top:6px">
         <button class="btn-full btn-start" id="startAutoBtn">Start Autobet</button>
       </div>
     </div>
   </div>


 </div>

      <!-- RIGHT GAME AREA -->
            <div class="game">

              <div class="grid-wrap">
                <div id="grid" class="grid"></div>
              </div>


            </div>
 </div>


 <div class="modal" id="popupModal">
   <div class="modal-content">
     <h1 id='popup_multiplier'>0.00×</h1>
     <hr style="margin:0; border: 2px solid #2f4553; height: 2px; background-color: #2f4553; width: 100%;">
     <p id='popup_profit'>0.000000000</p>
     <button class="ok-btn" onclick="closeModal()">OK</button>
   </div>
 </div>



 <div class="row mt-5">
   <div class="col-12">
     <div class="card" style="background-color: #0f212e;">
       <div class="card-header d-flex justify-content-between align-items-center">

         <div>
           <button id="myBetsBtn" style='color:#00e3e8 !important; border:1px solid #00e3e8;' class="btn btn-primary btn-sm active">My Bets</button>
           <button id="allBetsBtn" style='color:#00e3e8 !important; border:1px solid #00e3e8;' class="btn btn-default bordered btn-sm">All Bets</button>
         </div>
       </div>

       <div class="card-body p-2">
         <div class="table-responsive">
           <table id="dtable_1" class="table text-white  display nowrap w-100">
             <thead>
               <tr>
                 <th>Game



                 </th>

                 <th>Date</th>
                 <th>Bet Amount</th>
                 <th>Multiplier</th>
                 <th>Payout</th>
               </tr>
             </thead>
           </table>
         </div>
       </div>
     </div>
   </div>
 </div>



 <?php $__env->stopSection(); ?>
 <?php $__env->startSection('scripts'); ?>
 <script>
   /* ---------- Grid (5x5) ---------- */
   const gridEl = document.getElementById('grid');
   const cols = 5,
     rows = 5,
     total = cols * rows;
   const tiles = [];
   const mineEffectImgPath = "<?php echo e(asset('public/img/mineEffect.gif')); ?>";
   let picks = [];
   let gameStarted = false;
   /* diamond SVG (assistant-provided) */
   function diamondSVG() {
     return `
     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 76.61 70"><defs><style>.cls-1{fill:#051d27;}.cls-2{fill:#06e403;}.cls-3{fill:#05a902;}.cls-4{fill:#01e501;}.cls-5{fill:#00d503;}.cls-6{fill:#09fd02;}.cls-7{fill:#019902;}.cls-8{fill:#01e300;}.cls-9{fill:#57fd7f;}.cls-10{fill:#03be02;}</style></defs><title>3Artboard 710</title><g id="Layer_1" data-name="Layer 1"><path class="cls-1" d="M38,70h0a2.75,2.75,0,0,1-2-.92L.7,29.62a2.76,2.76,0,0,1-.31-3.25L11,8.55a2.76,2.76,0,0,1,1.27-1.12L23.12,2.71a2.77,2.77,0,0,1,.62-.19L37.74,0a3.09,3.09,0,0,1,1,0L52.62,2.52a3.38,3.38,0,0,1,.62.18L64.42,7.58l.13,0h0a2.69,2.69,0,0,1,.65.45h0a3,3,0,0,1,.4.47h0l.09.14L76.23,26.6a2.73,2.73,0,0,1-.34,3.25L40.06,69.1A2.76,2.76,0,0,1,38,70Z"/><path class="cls-2" d="M22.13,18.75c-2.64,7-1.74,13.65,2.09,20,6.74-3.1,11.83-8.4,14.44-17C33,18.93,27.49,17.74,22.13,18.75Z"/><path class="cls-3" d="M73.86,28,63.33,10.1c-6.26,1.19-8.79,4.41-9,8.91C58.67,25.3,65.39,28,73.86,28Z"/><path class="cls-4" d="M38.49,21.94c.15,7.77,4.2,13.31,12.19,16.57l.07,0c4.5-5.59,5.9-12,3.62-19.47C48.26,16.08,42.9,16.72,38.49,21.94Z"/><path class="cls-5" d="M24.22,38.76q13.19,6.43,26.46-.25L38.49,21.94Z"/><path class="cls-6" d="M24.22,38.76c1,9.17,6.29,18.72,13.81,28.49,7.4-9,12.5-18.4,12.72-28.77Z"/><path class="cls-7" d="M50.75,38.48,38,67.25,73.86,28C64.47,28.32,56.19,30.75,50.75,38.48Z"/><path class="cls-8" d="M2.75,27.79,38,67.25,24.22,38.76C20.11,31,11.89,28.8,2.75,27.79Z"/><path class="cls-9" d="M13.39,10,2.75,27.79c9.33,1.22,16.19-1.21,19.54-8.88C24.57,13.79,21.22,11,13.39,10Z"/><polygon class="cls-6" points="2.75 27.79 24.22 38.76 22.29 18.91 2.75 27.79"/><polygon class="cls-6" points="52.14 5.23 38.22 2.75 24.22 5.23 13.39 9.96 22.29 18.91 38.49 21.94 54.37 19.01 63.33 10.1 52.14 5.23"/><polygon class="cls-10" points="50.74 38.48 73.86 27.99 54.37 19.01 50.74 38.48"/><polygon class="cls-9" points="13.89 10.83 24.37 5.43 38.22 2.75 24.22 5.23 13.39 9.96 13.89 10.83"/><polygon class="cls-9" points="22.29 18.91 24.22 38.76 21.1 19.05 22.29 18.91"/><polygon class="cls-9" points="22.29 18.91 38.49 21.94 38.03 22.48 22.29 18.91"/><polygon class="cls-9" points="63.33 10.1 53 19.28 54.37 19.01 63.33 10.1"/></g></svg>`;
   }

   function minebombSVG() {
     return `<svg  width="50"  height="50"  id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 70 70"><title>bomb</title><path d="M35,70a35.47,35.47,0,0,1-8.45-1A35,35,0,1,1,49.83,3.3c3.53-2.25,8.75-.54,12.39,4.16.15.19.3.39.44.59a11.89,11.89,0,0,1,3.61,2.31,10.6,10.6,0,0,1,3.27,7.91A9,9,0,0,1,68,23.44a32.32,32.32,0,0,1,1.14,4h0A35,35,0,0,1,35,70ZM35,6.47A28.57,28.57,0,1,0,62.85,28.84h0A27.53,27.53,0,0,0,61.34,24a3.17,3.17,0,0,1-.16-2,3.2,3.2,0,0,1-1.49-1.33c-.29-.5-.6-1-.92-1.48a3.23,3.23,0,0,1-.11-3.39.92.92,0,0,0,.06-.29,3.33,3.33,0,0,1,.77-1.79,3.16,3.16,0,0,1-1.73-1.4,11.43,11.43,0,0,0-.65-.95c-1.59-2-3.35-2.68-3.87-2.62A1.81,1.81,0,0,1,53,9l-1.37.79a3.22,3.22,0,0,1-3.14.06A28.47,28.47,0,0,0,35,6.47Z" style="fill:#051d27"/><path d="M66.76,35A31.62,31.62,0,0,0,66,28.14c-2.45-.61-13.43-3.53-16.07-3.53-17.55,0-28.75,14.48-28.75,32,0,2.35,5.65,7,6.14,9.19A31.8,31.8,0,0,0,66.76,35Z" style="fill:#d8003e"/><path d="M58.34,27.2a31.72,31.72,0,0,1,7.67.94A31.76,31.76,0,1,0,27.33,65.83a31.77,31.77,0,0,1,31-38.63Z" style="fill:#fd013e"/><path d="M51.33,6.19,45.71,9.44c-2.24,1.74-1.7,6.17,1.19,9.9S54,24.69,56.19,23l4.55-4.64Z" style="fill:#d8003e"/><ellipse cx="56.03" cy="12.26" rx="4.6" ry="7.67" transform="translate(4.24 36.9) rotate(-37.78)" style="fill:#fd013e"/><path d="M41.45,38.53a1.55,1.55,0,0,1-.37,0,1.84,1.84,0,0,1-1.44-2.17c2-9.64,10.07-12,16-13.71,4.86-1.41,7-2.24,7-4.34a3.76,3.76,0,0,0-1.11-2.89c-1.91-1.81-5.63-1.67-5.67-1.66a1.84,1.84,0,1,1-.2-3.68c.22,0,5.33-.25,8.41,2.67a7.43,7.43,0,0,1,2.26,5.56c0,5.08-4.9,6.5-9.65,7.88-5.85,1.69-11.9,3.45-13.41,10.9A1.85,1.85,0,0,1,41.45,38.53Z" style="fill:#2a2f3c"/><polygon points="32.81 53.29 33.53 54.59 30.13 56.91 30.49 53.72 32.81 53.29" style="fill:#fff"/><polygon points="20.47 56.89 20.73 57.24 19.67 57.76 19.72 56.95 20.47 56.89" style="fill:#fff"/><polygon points="32.15 47.91 32.26 48.82 33.05 48.66 32.87 47.59 32.15 47.91" style="fill:#fff"/><polygon points="35.28 46.02 34.89 47.73 36.14 47.94 36.82 46.87 36.39 45.91 35.28 46.02" style="fill:#fff"/><polygon points="38.02 48.47 37.97 49.28 39.03 48.76 38.77 48.41 38.02 48.47" style="fill:#fff"/><polygon points="41.13 49.33 42.21 48.85 42.71 50.93 41.48 51.1 41.13 49.33" style="fill:#fff"/><polygon points="32.64 39.9 33.07 40.85 32.39 41.92 31.14 41.71 31.54 40 32.64 39.9" style="fill:#fff"/><polygon points="44.43 45.41 44.62 46.48 43.83 46.65 43.71 45.74 44.43 45.41" style="fill:#fff"/><polygon points="47.56 43.79 46.62 45.17 49.51 46.55 49.95 45.02 47.56 43.79" style="fill:#fff"/><polygon points="52.47 47.67 52.42 48.48 53.48 47.96 53.22 47.61 52.47 47.67" style="fill:#fff"/><polygon points="51.74 51.27 51.31 52.23 52.6 53.19 54.63 51.91 51.74 51.27" style="fill:#fff"/><polygon points="51.63 58.46 50.91 58.78 51.02 59.69 51.82 59.53 51.63 58.46" style="fill:#fff"/><polygon points="46.62 39.13 46.86 36.72 48.76 36.45 49.38 37.45 46.62 39.13" style="fill:#fff"/><polygon points="61.89 33.9 61.84 34.71 62.9 34.19 62.64 33.84 61.89 33.9" style="fill:#fff"/><polygon points="47.15 33.15 47.73 33.71 47.01 34.52 46.57 33.86 47.15 33.15" style="fill:#fff"/><polygon points="36.75 33.83 35.69 34.34 35.73 33.53 36.48 33.47 36.75 33.83" style="fill:#fff"/><polygon points="35.78 37.44 35.05 37.77 35.17 38.67 35.96 38.51 35.78 37.44" style="fill:#fff"/><polygon points="33.78 34.62 33 35.77 31.73 35.41 31.25 33.9 32.46 32.87 33.78 34.62" style="fill:#fff"/><polygon points="28.58 24.4 28.76 25.46 27.97 25.63 27.85 24.72 28.58 24.4" style="fill:#fff"/><polygon points="47 26.82 43.8 40.43 34.23 26.82 41.68 41.48 31.04 38.34 37.42 42.53 19.33 47.76 39.55 44.62 36.36 55.09 42.74 47.76 47 51.95 47 46.72 61.89 49.86 48.06 43.57 55.51 38.34 47 41.48 47 26.82" style="fill:#fdcb02"/><polygon points="56.57 43.61 63.67 41.84 63.67 43.61 56.57 43.61" style="fill:#fdcb02"/><polygon points="32.63 33.01 26.43 22.4 25.54 25.05 32.63 33.01" style="fill:#fdcb02"/><polygon points="34.41 52.44 28.2 63.04 27.31 60.39 34.41 52.44" style="fill:#fdcb02"/><polygon points="46.93 44.58 52.19 51.23 44.6 47 42.26 52.44 41.09 48.21 33.1 50.41 38.17 44.58 32.92 42.16 38.17 40.35 36.42 37.94 41.09 38.54 39.92 29.47 43.43 38.54 44.6 37.94 44.6 39.75 49.85 37.33 46.93 42.16 53.36 42.77 46.93 44.58" style="fill:#fff"/></svg>`;

   }


   function eraSVG() {
     return `<svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
	 width="6%" viewBox="0 0 200 200" enable-background="new 0 0 200 200" xml:space="preserve">
<path fill="#EBBF47" opacity="1.000000" stroke="none" 
	d="
M106.000000,1.000000 
	C107.388893,1.000000 108.777779,1.000000 110.799980,1.336992      
	C158.720627,8.347915 192.200012,40.752518 199.532730,86.926544 
	C199.961624,89.627258 200.508194,92.309280 201.000000,95.000000 
	C201.000000,99.024544 201.000000,103.049088 200.668396,107.776398 
	C200.236664,108.965485 200.090332,109.447350 200.042984,109.938751 
	C195.777725,154.197983 163.415680,190.097061 120.005524,198.678940 
	C115.686211,199.532852 111.335915,200.230057 107.000000,201.000000 
	C102.975456,201.000000 98.950912,201.000000 94.223114,200.667923 
	C93.198578,200.254303 92.881516,200.128876 92.555405,200.097443 
	C48.092587,195.811813 13.274719,165.266449 3.423173,121.913834 
	C2.669436,118.596954 1.810199,115.304047 1.000000,112.000000 
	C1.000000,104.979050 1.000000,97.958107 1.328665,90.244102 
	C1.791651,88.902435 1.961166,88.258873 2.055269,87.604477 
	C8.105419,45.531963 38.194958,12.894719 79.579811,3.505117 
	C83.063347,2.714754 86.527069,1.837100 90.000000,1.000000 
	C91.388893,1.000000 92.777779,1.000000 94.888123,1.266285 
	C99.073051,1.355047 102.536522,1.177524 106.000000,1.000000 
M48.821785,174.735641 
	C62.055634,184.061417 76.763008,189.547958 92.864113,190.843002 
	C151.490021,195.558365 197.960571,146.349152 190.164062,87.967346 
	C183.599152,38.807964 136.331070,3.584899 87.498589,11.463444 
	C50.889706,17.369854 21.713100,43.836788 13.135017,78.920761 
	C4.265286,115.197556 17.772545,151.889679 48.821785,174.735641 
z"/>
<path fill="#F0D486" opacity="1.000000" stroke="none" 
	d="
M105.541931,1.000000 
	C102.536522,1.177524 99.073051,1.355047 95.304787,1.266285 
	C98.361290,1.000000 101.722572,1.000000 105.541931,1.000000 
z"/>
<path fill="#E8BD44" opacity="1.000000" stroke="none" 
	d="
M153.993103,61.095985 
	C159.304886,61.096012 164.118530,61.096012 170.088486,61.096012 
	C145.854309,100.945045 122.069168,140.055710 97.856819,179.868851 
	C93.912460,173.201859 90.276535,167.461899 87.160629,161.452316 
	C86.526146,160.228561 87.424789,157.729080 88.331749,156.258759 
	C103.017372,132.451050 117.821884,108.716698 132.586823,84.957870 
	C133.697037,83.171387 134.711441,81.325340 136.064804,79.001373 
	C113.168114,79.001373 90.939079,79.001373 67.590187,79.001373 
	C71.617271,84.238487 75.061890,89.021629 78.897591,93.467354 
	C79.731506,94.433884 81.963432,94.443077 83.556870,94.463104 
	C91.159355,94.558640 98.763702,94.505905 107.277748,94.505905 
	C97.070068,110.728828 87.436417,126.039467 77.357430,142.057861 
	C76.196518,140.223129 75.328552,138.927887 74.536438,137.587830 
	C65.471542,122.252357 56.482651,106.871307 47.302414,91.605301 
	C45.647652,88.853554 45.444965,86.737808 47.144650,83.907448 
	C50.827133,77.775276 54.303070,71.500679 57.497528,65.101654 
	C59.073845,61.944031 61.095966,61.008873 64.518921,61.023438 
	C94.177162,61.149647 123.836182,61.096039 153.993103,61.095985 
z"/>
<path fill="#EBC04A" opacity="1.000000" stroke="none" 
	d="
M32.854469,62.414124 
	C38.645184,61.610767 44.510204,61.160404 51.607151,60.615440 
	C47.994701,67.058792 45.121754,72.183128 41.696171,78.293182 
	C38.491222,72.617584 35.709999,67.692352 32.854469,62.414124 
z"/>
</svg>
`;
   }

   /* create tiles with initial text overlay (amount) */
   for (let i = 0; i < total; i++) {
     const t = document.createElement('div');
     t.className = 'tile';
     t.dataset.index = i;
     // t.dataset.isMine = '0';
     t.addEventListener('click', onTileClick);
     gridEl.appendChild(t);
     tiles.push(t);


   }

   /* helpers */
   const rand = () => Math.random();

   function removeOverlay(tile) {
     const ov = tile.querySelector('.overlay');
     if (ov) ov.remove();
     const g = tile.querySelector('.gem');
     if (g) g.remove();
     const it = tile.querySelector('.initial-text');
     if (it) it.style.display = ''; // show initial text unless revealed
   }

   function setOverlayGem(tile) {

     removeOverlay(tile);
     // hide initial text
     const it = tile.querySelector('.initial-text');
     if (it) it.style.display = 'none';
     const o = document.createElement('div');
     o.className = 'overlay';
     o.innerHTML = `<div class="gem">${diamondSVG()}</div>`;
     tile.appendChild(o);
   }

   function setOverlayMine(tile) {

     removeOverlay(tile);
     const it = tile.querySelector('.initial-text');
     if (it) it.style.display = 'none';
     const o = document.createElement('div');
     o.className = 'overlay';
     o.style.cssText = `background: url(${mineEffectImgPath}) center/cover no-repeat;`;
     o.innerHTML = `${minebombSVG()}</div>`;

     tile.appendChild(o);
   }

   /* place mines randomly according to selected mines */
   function placeMines() {

     tiles.forEach(t => {
       t.classList.remove('revealed', 'mine');
       t.dataset.isMine = '0';
       removeOverlay(t);
     });
     const mines = Math.max(1, Number(document.getElementById('mines').value) || 1);
   //  console.log(mines);
     picks = [];
     while (picks.length < mines) {
       const r = Math.floor(rand() * tiles.length);
       if (!picks.includes(r)) picks.push(r);
     }
    // console.log(picks, 'picks');
     // picks.forEach(i=> tiles[i].dataset.isMine='1');



   }

   /* ---------- Tile click behavior (initially empty card) ---------- */
   function onTileClick(e) {
     if (!gameStarted) {
       alert("You must place a bet first!");
       return;
     }
     const tile = e.currentTarget;


     if (tile.classList.contains('revealed')) return;

     tile.style.transform = 'scale(1.05)'; // lift effect

     const box_index = Number(tile.dataset.index);
     const box_status = picks.includes(box_index) ? 'mines' : 'gems';

     $.ajaxSetup({
       headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
     });

     $.ajax({
       url: "<?php echo e(route('open_box')); ?>",
       type: 'POST',
       data: {
         box_index: box_index,
         box_status: box_status
       },
       success: function(response) {
         if (response.status == 200) {

            // Administrator profit were violated, lose the user
                if(response.admin_profit_voilation){
                  picks.pop();
                  picks.push(box_index);
                }
               // Administrator profit were violated, lose the user


           setTimeout(() => {
             tile.classList.add('revealed');
             tile.style.transform = 'scale(1)'; // reset transform
             if (picks.includes(box_index)) {
               tile.classList.add('mine');
               setOverlayMine(tile);
               $('#cashoutBtn').addClass('disabled');
               $('.modal-content').css({
                 'border': '6px solid #f1525fff',
                 'box-shadow': '0 0 20px #f1525fff'
               });

               $('.ok-btn').css({
                 'background': 'linear-gradient(90deg, #ee828bff, #ee828bff)',
                 'color': '#0a0a0a',
                 'box-shadow': '0 0 10px #ff1e1e'
               });

               $('#popup_multiplier').css({
                 'color': '#ee828bff'
               });

               $('#popup_multiplier').text('0.00x')
               $('#popup_profit').html(`<span  style="font-size:0.8rem; color:#ee828bff;">Lose...</span>`)
               const modal = document.getElementById('popupModal');
               modal.style.display = 'flex';
                document.querySelectorAll('.tile').forEach((t,index) => {
                  // console.log(index);
                   t.classList.add('revealed');
                      if(picks.includes(index)) {
                           setOverlayMine(t);
                      }else{
                           setOverlayGem(t);
                      }
                });

             } else {
               setOverlayGem(tile);
               $('#cashoutBtn').removeClass('disabled');

             }
          //   console.log(response.data);
             $('#multiplier').text(response.data.multiplier + 'x');
             $('#profit').val(response.data.profit);

           }, 50); // 1 second delay




         } else {
           toastr.error(response.msg);
         }
       },
       error: function(xhr) {
         $.each(xhr.responseJSON.errors, function(key, value) {
           toastr.error(value);
         });
       }
     });


     // Step 2: after delay, hide amount and show diamond/mine

   }

   /* reveal all mines (visual) */
   function revealAllMines() {
     tiles.forEach(t => {
       if (t.dataset.isMine === '1' && !t.classList.contains('revealed')) {
         t.classList.add('revealed', 'mine');
         setOverlayMine(t);
       }
     });
   }



   /* Random Pick button behavior: place mines then reveal N safe tiles */
   document.getElementById('randBtn').addEventListener('click', () => {
     placeMines();
     const gemsToPick = Math.min(Number(document.getElementById('gems').value) || 1, tiles.length);
     const safe = tiles.filter(t => t.dataset.isMine !== '1');
     let picks = [];
     while (picks.length < gemsToPick && picks.length < safe.length) {
       const r = safe[Math.floor(rand() * safe.length)];
       if (!picks.includes(r)) picks.push(r);
     }
     picks.forEach(t => {
       if (!t.classList.contains('revealed')) {
         t.classList.add('revealed');
         setOverlayGem(t);
       }
     });

   });

   /* Bet button: place mines then reveal one center-ish tile as demo */
   document.getElementById('betBtn').addEventListener('click', () => {
     $.ajaxSetup({
       headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
     });
     const amount = $('#bet').val();
     const game_id = $('#mines').val();
     const wallet = $('#wallet').val();

     $.ajax({
       url: "<?php echo e(route('place_bet')); ?>",
       type: 'POST',
       data: {
         amount: amount,
         game_id: game_id,
         wallet: wallet
       },
       success: function(response) {
         if (response.status == 200) {
           toastr.success(response.msg);
           let deposit_balance = response.data.deposit_wallet;
           let withdrawl_balance = response.data.game_wallet;
           let game_deposit_balance = response.data.game_deposit_wallet;

           $('#deposit_wallet').html(deposit_balance);
          $('#game_deposit_wallet').html(game_deposit_balance);
           $('#withdrawl_wallet').html(withdrawl_balance);
           $('#minimum').text(response.total_bets);
           $('#unlockRange').val(response.total_bets);
           updateUnlockRange();
           // placeMines();
           ifBetPlaced();
         } else {
           toastr.error(response.msg);
           if (response.status == 201) {
             ifBetPlaced();
           }
         }
       },

       error: function(xhr) {
         if (xhr.status === 422) {
           toastr.error(xhr.responseJSON.msg);
         } else {
           alert('Something went wrong!');
         }
       }

     });
     // const centerIdx = Math.floor(tiles.length/2);
     // const center = tiles[centerIdx];
     // if(center){
     //   center.classList.add('revealed');
     //   if(center.dataset.isMine === '1') setOverlayMine(center);
     //   else setOverlayGem(center);
     // }
   });

   /* half / double */
   document.getElementById('halfBtn').addEventListener('click', () => {
     const b = document.getElementById('bet');
     b.value = (Number(b.value) / 2).toFixed(8);
   });
   document.getElementById('doubleBtn').addEventListener('click', () => {
     const b = document.getElementById('bet');
     b.value = (Number(b.value) * 2).toFixed(8);
   });

   /* initial mines */
   placeMines();

   /* ---------- Tabs & Auto behavior ---------- */
   //  const tabManual = document.getElementById('tabManual');
   //  const tabAuto = document.getElementById('tabAuto');
   //  const manualArea = document.getElementById('manualArea');
   //  const autoArea = document.getElementById('autoArea');

   //  tabManual.addEventListener('click', () => {
   //    tabManual.classList.add('active');
   //    tabAuto.classList.remove('active');
   //    manualArea.style.display = '';
   //    autoArea.style.display = 'none';
   //  });
   // tabAuto.addEventListener('click', ()=>{
   //   tabAuto.classList.add('active'); tabManual.classList.remove('active');
   //   manualArea.style.display = 'none'; autoArea.style.display = 'flex';
   // });

   /* Advanced toggle */
   const advToggle = document.getElementById('advToggle');
   const advFields = document.getElementById('advancedFields');
   let advOn = false;
   advToggle.addEventListener('click', () => {
     advOn = !advOn;
     advToggle.classList.toggle('on', advOn);
     advFields.style.display = advOn ? 'flex' : 'none';
   });

   /* Start Auto: demo action */
   document.getElementById('startAutoBtn').addEventListener('click', () => {
     alert('Autobet started (demo). Number of Bets: ' + (document.getElementById('numBets').value || '0'));
   });


   //set gems 

  //  mines.addEventListener('change', () => {
  //    const selectedValue = Number(mines.value);
  //    gems.value = total - selectedValue;
  //  });

   //set gems end 

   function ifBetPlaced() {
     $('#betBtn').addClass('disabled');
     $('#betBtn').prop('disabled', true);
     gameStarted = true;
     $.ajaxSetup({
       headers: {
         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
       }
     });
     $.ajax({
       url: "<?php echo e(route('get_last_stake')); ?>",
       type: 'POST',
       success: function(response) {
         if (response.status == 200) {
           let data = JSON.parse(response.data.data);
           data.forEach((t, index) => {
             const el = document.querySelector(`[data-index="${index}"]`);
             if (t !== null) {
               el.classList.add('revealed');
               el.style.transform = 'scale(1)'; // reset transform
               setOverlayGem(el);
             }
           });
           const mines = Math.max(1, Number(document.getElementById('mines').value) || 1);
         //  console.log(mines);
           picks = [];
           while (picks.length < mines) {
             const r = Math.floor(rand() * tiles.length);
             if (!picks.includes(r) && data[r] == null) picks.push(r);
           }
           console.log(picks, 'picks');


         } else {
           toastr.error(response.msg);
         }
       },
       error: function(xhr) {
         $.each(xhr.responseJSON.errors, function(key, value) {
           toastr.error(value);
         });
       }
     });

     $('#cashoutBtn').remove();
     $('#betBtn').after(`<button id="cashoutBtn" class="disabled btn-full mybtn">Cashout</button>`);

   }



   document.addEventListener('click', function(e) {
     if (e.target && e.target.id === 'cashoutBtn') {
       $.ajax({
         url: "<?php echo e(route('cashout')); ?>",
         type: 'POST',
         success: function(response) {
           if (response.status == 200) {
             toastr.success(response.msg);


             $('#withdrawl_wallet').text(response.wallet.game_wallet);
             $('.modal-content').css({
               'border': '6px solid #00e701',
               'box-shadow': '0 0 20px #00e701'
             });

             $('.ok-btn').css({
               'background': 'linear-gradient(90deg, #00e701, #00ff80)',
               'color': '#0a0a0a',
               'box-shadow': '0 0 10px #00e701'
             });

             $('#popup_multiplier').css({
               'color': '#00e701'
             });

             let multiplier = 1 + Number(response.data.multiplier);
             multiplier = Number(multiplier.toFixed(2));
             $('#popup_multiplier').text(multiplier + 'x');
             $('#popup_profit').text(response.data.profit);
             const modal = document.getElementById('popupModal');
             modal.style.display = 'flex';

           } else {
             toastr.error(response.msg);
           }
         },
         error: function(xhr) {
           $.each(xhr.responseJSON.errors, function(key, value) {
             toastr.error(value);
           });
         }
       });
     }
   });



   function reloadWholePage() {
     gameStarted = false;
     placeMines();
     $('#betBtn').next('#cashoutBtn').remove();
     $('#betBtn').removeClass('disabled');
     $('#betBtn').prop('disabled', false);
     $('#multiplier').text('1.00x');
     $('#profit').val(0.0000);
     $('#dtable_1').DataTable().ajax.reload(null, false);

   }


   function closeModal() {
     const modal = document.getElementById('popupModal');
     modal.style.display = 'none';
     reloadWholePage();

   }
 </script>


 <?php if($last_stake==0): ?>
 <script>
   ifBetPlaced();
 </script>
 <?php endif; ?>


 <script>
   // const betInput = document.getElementById('bet');
   // const betDisplay = document.getElementById('betDisplay');

   // function updateBetDisplay() {
   //   const value = parseFloat(betInput.value) || 0;
   //   betDisplay.textContent = `$${value.toFixed(8)}`;
   // }

   // // Update when user types
   // betInput.addEventListener('input', updateBetDisplay);

   // // 🔹 Also update if JS changes the value
   // const observer = new MutationObserver(updateBetDisplay);
   // observer.observe(betInput, { attributes: true, attributeFilter: ['value'] });

   // // Optional: also update every small interval (fallback)
   // setInterval(updateBetDisplay, 300);
 </script>

 <script>
   // === Mines Slider ===
   const mines = document.getElementById('mines');
   const minValue = document.getElementById('minValue');

   // Function to update gradient + label
   function updateSlider() {
     const current = mines.value;
     const percentage = ((current - mines.min) / (mines.max - mines.min)) * 100;
     mines.style.background = `linear-gradient(to right, #00e3e8 0%, #00e3e8 ${percentage}%, #16391f ${percentage}%, #16391f 100%)`;
     minValue.textContent = current;
   }

   // 🔹 Update on input (user interaction)
   mines.addEventListener('input', updateSlider);

   // 🔹 Set default appearance immediately on page load
   updateSlider();



   // === Unlock Withdrawal Slider ===
   const unlockRange = document.getElementById('unlockRange');
   const minimum = document.getElementById('minimum');



   function updateUnlockRange() {
     const current = unlockRange.value;
     const percentage = ((current - unlockRange.min) / (unlockRange.max - unlockRange.min)) * 100;

     unlockRange.style.background = `linear-gradient(to right, #00e3e8 0%, #00e3e8 ${percentage}%, #16391f ${percentage}%, #16391f 100%)`;
     minimum.textContent = current;

   }
   unlockRange.addEventListener('input', updateUnlockRange);

   updateUnlockRange();


   let currentType = 'my';
   load_ajax_data(currentType);

   function load_ajax_data(type) {
     $('#dtable_1').DataTable({
       processing: true,
       serverSide: true,
       searching: false,
       destroy: true,
       ordering: false,
       pageLength: 50,
       info: false,
       lengthChange: false,
       paging: false,
       ajax: {
         url: "<?php echo e(url('/ajax_game_history')); ?>",
         data: {
           type: type
         }
       },
       columns: [{
           data: 'winning_status',
           name: 'stake_game_history.winning_status'
         },
         {
           data: 'date',
           name: 'stake_game_history.created_at'
         },

         // { data: 'bet_amount', name: 'stake_game_history.bet_amount' },
         {
           data: 'bet_amount',
           name: 'stake_game_history.bet_amount',
           render: function(data, type, row) {
             return eraSVG() + ' <span style="color:#ebbf47;">' + data +
               '</span>';
           }
         },
         {
           data: 'multiplier',
           name: 'stake_game_history.multiplier'
         },
         {
           data: 'payout',
           name: 'stake_game_history.payout',
           render: function(data, type, row) {
             if (data != '0.0000') {
              // console.log(data);
               return eraSVG() + ' ' + data;
             } else {

               return `<span style="color:#fd013e;">0.0000</span>`;
             }
           }
         },
       ],
       drawCallback: function(settings) {

         $('.status-icon').each(function() {
           const type = $(this).data('type');
           if (type === 'cashout') {
             $(this).html(diamondSVG());
           } else if (type === 'lose') {
             $(this).html(minebombSVG());
           } else {
             $(this).text('-');
           }
         });
       }
     });
   }


   $('#myBetsBtn').on('click', function() {
     currentType = 'my';
     $(this).addClass('btn-primary active').removeClass('btn-default');
     $('#allBetsBtn').addClass('btn-default').removeClass('btn-primary active');
     load_ajax_data(currentType);
   });

   $('#allBetsBtn').on('click', function() {
     currentType = 'all';
     $(this).addClass('btn-primary active').removeClass('btn-default');
     $('#myBetsBtn').addClass('btn-default').removeClass('btn-primary active');
     load_ajax_data(currentType);
   });
 </script>

 <?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/stake_game/index.blade.php ENDPATH**/ ?>