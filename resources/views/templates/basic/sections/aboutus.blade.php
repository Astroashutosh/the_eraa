<!-- Category Section Starts Here -->
<style type="text/css">
    .dummy
    {
        height: 100px;
    }
    .title
    {
        margin-left: 100px;
    }
</style>
<div class="category-section padding-bottom-half" style="margin-top: 20px;">
    <div class="container">
        <div class="row justify-content-between">
           <div class="col-sm-5" style="height:400px;padding:0px ;">
               <img src="{{ getImage('assets/images/frontend/contact_page/dataimg.jpg', '1220x750') }}" alt="@lang('slider')" style="height: 100%;width: 100%;">
           </div>
           <div class="col-sm-7" style="background: #fef4d7;height:400px;border-radius:0 20px 20px 0 ;">
              <?php
                $data=DB::table('frontends')->where('id',27)->first();
                $simpledata=json_decode($data->data_values);

              ?>
              <div class="dummy"></div>
              <h5 class="title" style="color: #ff8f01!important">{{$simpledata->page_title}}</h5><br>
              <p class="title">{{$simpledata->description}}</p><br>
              <p class="title">
              <a href="#" class="btn-link" style="color: #555555;">
                Our Legacy
              </a>
                <svg class="arrow-circle" width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="8" cy="8.21875" r="7.66667" stroke="black" stroke-width="0.666667"></circle>
                  <path d="M3.33301 8.21875H11.9997M11.9997 8.21875L8.33301 4.71875M11.9997 8.21875L8.33301 11.7188" stroke="black" stroke-width="0.666667" stroke-linecap="round"></path>
                </svg>
            </p>

              <p class="title">
              <a href="#" class="btn-link" style="color: #555555;">
               Our Ingredients
              </a>
                <svg class="arrow-circle" width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="8" cy="8.21875" r="7.66667" stroke="black" stroke-width="0.666667"></circle>
                  <path d="M3.33301 8.21875H11.9997M11.9997 8.21875L8.33301 4.71875M11.9997 8.21875L8.33301 11.7188" stroke="black" stroke-width="0.666667" stroke-linecap="round"></path>
                </svg>
            </p>
           </div>
        </div>
    </div>
</div>
<!-- Category Section Ends Here -->
