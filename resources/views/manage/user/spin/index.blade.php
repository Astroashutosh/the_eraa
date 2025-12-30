
@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
 <!---------------  Chart JS  --------------------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <!---------------  Chart JS Plugin  --------------------->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.1.0/chartjs-plugin-datalabels.min.js"></script> 
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"   crossorigin="anonymous" referrerpolicy="no-referrer" />
 
<style type="text/css">
  /*-----------------  GOOGLE FONTS  -----------------*/
@import url('https://fonts.googleapis.com/css2?family=PT+Serif&display=swap');

/*-----------------  VARIABLES  -----------------*/
:root {
    /* Colors */ 
    --white_color : rgb(255, 255, 255);
    --gold_color: rgb(255, 215, 0);
    --green_color: rgb(45, 252, 26);
    --body_background: linear-gradient(to right, #141e30, #243b55);
    --spin_background: linear-gradient(to right, #fc4a1a, #f7b733);
}
/*-----------------  Base  -----------------*/

/*-----------------  Styling Start  -----------------*/


.wheel_box {
  position: relative;
  width: 100%;
  /*height: 50%;*/
  margin-top: 30px
}
#spinWheel {
  max-height: inherit;
  width: inherit;
  transform: rotate(270deg);
}
#spin_btn {
    position: absolute;
    transform: translate(-50%, -50%);
    top: 50%;
    left: 50%;
    height: 60px;
    width: 60px;
    border-radius: 50%;
    cursor: pointer;
    border: 0;
    background: var(--spin_background);
    color: var(--white_color);
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1px;
    font-weight: 600;
}
.fa-solid {
  position: absolute;
  top: -8%;
  left: 43.7%;
  font-size: 4rem;
  color: var(--green_color);
  transform: rotate(-225deg);
}

#text {
  font-size: 1.5rem;
  text-align: center;
  margin-top: 1.5rem;
  color: var(--gold_color);
  font-weight: 500;
}

</style>

   
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
             
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Spin & Win</h4>
                    <div class="card-header-form">
                       <!--   <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#depositModel" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Deposit Fund</a> -->
                   
                    </div>
                  </div>
                    <div class="card-body p-2">

                      <div class="row justify-content-center">
                        <div class="col-sm-4 "></div>
                        <div class="col-sm-4 ">
                             <div class="wheel_box">
                              <canvas id="spinWheel"></canvas>
                              <button id="spin_btn">Spin</button>
                              <i class="fa-solid fa-location-arrow"></i>
                             </div> 
                            
                        </div>
                           <div class="col-sm-4 "></div>
                        <div id="text"><p>Wheel Of Fortune</p></div>
                       
                      </div>
                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>





  
@endsection

@section('scripts')


<script type="text/javascript">
   /* --------------- Spin Wheel  --------------------- */
const spinWheel = document.getElementById("spinWheel");
const spinBtn = document.getElementById("spin_btn");
const text = document.getElementById("text");
/* --------------- Minimum And Maximum Angle For A value  --------------------- */

//Object that stores values of minimum and maximum angle for a value

const spinValues = [
 
  // { minDegree: 61, maxDegree: 120, value: 0 },
  // { minDegree: 0, maxDegree: 60, value: 5 },
  // { minDegree: 301, maxDegree: 360, value: 10 },
  // { minDegree: 241, maxDegree: 300, value: 20 },
  // { minDegree: 181, maxDegree: 240, value: 50 },
  // { minDegree: 121, maxDegree: 180, value: 500 },

  { minDegree: 0, maxDegree: 30, value: 5 },
  { minDegree: 31, maxDegree: 90, value: 25 },
  { minDegree: 91, maxDegree: 150, value: 500 },
  { minDegree: 151, maxDegree: 210, value: 50 },
  { minDegree: 211, maxDegree: 270, value: 20 },
  { minDegree: 271, maxDegree: 330, value: 10 },
  { minDegree: 331, maxDegree: 360, value: 5 },


 
  
];
/* --------------- Size Of Each Piece  --------------------- */
const size = [20, 20, 20, 20, 20, 20];
/* --------------- Background Colors  --------------------- */
var spinColors = [
  "#E74C3C",
  "#7D3C98",
  "#2E86C1",
  "#138D75",
  "#F1C40F",
  "#D35400",


 
];
/* --------------- Chart --------------------- */
/* --------------- Guide : https://chartjs-plugin-datalabels.netlify.app/guide/getting-started.html --------------------- */
let spinChart = new Chart(spinWheel, {
  plugins: [ChartDataLabels],
  type: "pie",
  data: {
       labels: [25, 5, 10, 20, 50, 500],
     // labels: [1, 2, 3, 4, 5, 6],
    datasets: [
      {
        backgroundColor: spinColors,
        data: size,
      },
    ],
  },
  options: {
     //Responsive chart
    responsive: true,
    animation: { duration: 0 },
    plugins: {
        //hide tooltip and legend
      tooltip: false,
      legend: {
        display: false,
      },
       //display labels inside pie chart
      datalabels: {
        rotation: 90,
        color: "#ffffff",
        formatter: (_, context) => context.chart.data.labels[context.dataIndex],
        font: { size: 20},
      },
    },
  },
});
/* --------------- Display Value Based On The Angle --------------------- */
const generateValue = (angleValue) => {
  for (let i of spinValues) {
    if (angleValue >= i.minDegree && angleValue <= i.maxDegree) {
     // console.log('-'+i.value);
    //  text.innerHTML = `<p>Congratulations, You Have Won $${i.value} ! </p>`;
      text.innerHTML = '';
      spinBtn.disabled = false;

      //update userwinning

      updateSpinWinning(i.value);
      break;
    }
  }
};
/* --------------- Spinning Code --------------------- */

//Spinner count
let count = 0;
//100 rotations for animation and last rotation for result
let resultValue = 101;

spinBtn.addEventListener("click", () => {
  spinBtn.disabled = true;
  //Empty final value
 
  text.innerHTML = `<p>Best Of Luck!</p>`;
  let randomDegree = Math.floor(Math.random() * (355 - 0 + 1) + 0);

  //Interval for rotation animation
  /*
    Initially to make the piechart rotate faster we set resultValue to 101 so it rotates 101 degrees at a time and this reduces by 1 with every count. Eventually on last rotation we rotate by 1 degree at a time.
    */

  let rotationInterval = window.setInterval(() => {
    spinChart.options.rotation = spinChart.options.rotation + resultValue;
    //console.log(spinChart.options.rotation +'=='+ randomDegree+',');
      //Update chart with new value;
  
    
    spinChart.update();
    //If rotation>360 reset it back to 0
      console.log('->'+count);
    if (spinChart.options.rotation >= 360) {
      count += 1;
      resultValue -= 5;
      spinChart.options.rotation = 0;
    } else if (count > 15 && spinChart.options.rotation == randomDegree) {
      
      generateValue(randomDegree);
      clearInterval(rotationInterval);
      count = 0;
      resultValue = 101;
    }
  }, 10);
});
/* --------------- End Spin Wheel  --------------------- */



function updateSpinWinning(winning_amount){

  var _token = $("meta[name='csrf-token']").attr("content");      
           
           $.ajax({
            method:"POST",
            url:"{{route('update.spin.winning')}}",
            data:{amount:winning_amount,_token:_token},
            success:function(data)
            { 
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {           
             redirect_notify(data.msg,'Please wait while we redirect',"","success");             
            }
            else
            {
                notify(data.msg, "warning");
                return false;
                    
            }
            }
        });
}




</script>
@endsection
