  <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline me-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-bs-toggle="sidebar" class="nav-link nav-enable-link nav-link-lg
                  collapse-btn"> <i data-feather="menu"></i></a></li>
           {{-- <li>
              <form class="form-inline me-auto">
                <div class="search-element d-flex">
                  <input class="form-control" type="search" placeholder="Search" aria-label="Search">
                  <button class="btn" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </form>
            </li>--}}
                    
            @if(Session::has('isAdminPreview')) 
            
            <li> <form  method='post' action="{{route('back_to_admin_dashboard')}}">  @csrf <button class='btn btn-success' style='background-color:orange !important; border-radius:3px !important;'>Back to Admin Dashboard</button></form></li>
            @else
            <!-- <li> <label class="text_light">Connected Wallet :  <span class='header_wallet_address'> </span> </label> &nbsp;&nbsp;<strong class="package-text"></li>
             -->
            @endif
            {{--
              @if(Auth::user()->is_franchise==1)(Franchise) </strong>&nbsp;
            
            @else
              <li class=" d-none d-sm-block"><label class="text_light"> - {!! getAccountStatus(Auth::user()->id) !!} </label></li> 
              @endif
              --}}
              
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
         {{--  <li class="txt-notice d-none d-sm-block">
               <div class="alert alert-dark alert-dismissible show fade " style="padding:4px 20px;margin-top:10px">
                      <div class="alert-body">
                      <a href="{{url('welcome-letter')}}">Welcome Letter</a>
                      </div>
                    </div>
            </li>

          <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
              <i data-feather="maximize"></i>
            </a></li>

             <li><a href="{{url('/products')}}" target="_blank" class="nav-link nav-link-lg  text-dark">
              <i class="las la-cart-plus"></i><b>Visit Store</b>
            </a></li>

            --}}
    
    {{--        <li>  <a href="javascript:void(0)" class="nav-link nav-link-lg copyclipboard" data-bs-toggle="tooltip" data-placement="top"  title="Your referral link" data-clipboard-text="{{my_referral_link_left()}}">
                      <i data-feather="copy" class=""></i>
                    </a>
            </li>

            --}}
         {{--     
          <li class="dropdown dropdown-list-toggle"><a href="#" data-bs-toggle="dropdown"
              class="nav-link nav-link-lg message-toggle"><i data-feather="mail" class="mailAnim"></i>
              <span class="badge headerBadge1">
              </span> </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
              <div class="dropdown-header">
                Messages
                <div class="float-right">
                  <a href="#">Mark All As Read</a>
                </div>
              </div>
              <div class="dropdown-list-content dropdown-list-message">
                <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar
                      text-white"> <img alt="image" src="{{my_profile_photo()}}" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">John
                      Deo</span>
                    <span class="time messege-text">Please check your mail !!</span>
                    <span class="time">2 Min Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="{!! asset('public/assets/img/users/user-2.png')!!}" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Sarah
                      Smith</span> <span class="time messege-text">Request for leave
                      application</span>
                    <span class="time">5 Min Ago</span>
                  </span>
                </a> 
              </div>
              <div class="dropdown-footer text-center">
                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
              </div>
            </div>
          </li>
          <li class="dropdown dropdown-list-toggle"><a href="#" data-bs-toggle="dropdown"
              class="nav-link notification-toggle nav-link-lg"><i data-feather="bell" class="mailAnim"></i>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
              <div class="dropdown-header">
                Notifications
                <div class="float-right">
                  <a href="#">Mark All As Read</a>
                </div>
              </div>
              <div class="dropdown-list-content dropdown-list-icons">
                <a href="#" class="dropdown-item dropdown-item-unread"> <span
                    class="dropdown-item-icon l-bg-orange text-white"> <i class="far fa-envelope"></i>
                  </span> <span class="dropdown-item-desc"> You got new mail, please check. <span class="time">2 Min
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon l-bg-purple text-white"> <i
                      class="fas fa-bell"></i>
                  </span> <span class="dropdown-item-desc"> Meeting with <b>John Deo</b> and <b>Sarah Smith </b> at
                    10:30 am <span class="time">10 Hours
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon l-bg-green text-white"> <i
                      class="far fa-check-circle"></i>
                  </span> <span class="dropdown-item-desc"> Sidebar Bug is fixed by Kevin <span class="time">12
                      Hours
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-danger text-white"> <i
                      class="fas fa-exclamation-triangle"></i>
                  </span> <span class="dropdown-item-desc"> Low disk space error!!!. <span class="time">17 Hours
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-info text-white"> <i class="fas
                        fa-bell"></i>
                  </span> <span class="dropdown-item-desc"> Welcome to Gati
                    template! <span class="time">Yesterday</span>
                  </span>
                </a>
              </div>
              <div class="dropdown-footer text-center">
                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
              </div>
            </div>
          </li>
          --}}
          <li class="dropdown"><a href="#" data-bs-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="{{my_profile_photo()}}"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title">{{--Hello {{Auth::user()->first_name.' '.Auth::user()->last_name}}--}}</div>
              <a href="{{url('/profile')}}" class="dropdown-item has-icon"> <i class="far
                    fa-user"></i> Profile
              </a> 
{{--
              <a href="timeline.html" class="dropdown-item has-icon"> <i class="fas fa-bolt"></i>
                Activities
              </a> <a href="#" class="dropdown-item has-icon"> <i class="fas fa-cog"></i>
                Settings
              </a>--}}
              <div class="dropdown-divider"></div>
              <a href="" class="dropdown-item has-icon text-danger adminNotAllowedinPreview" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
               <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                       @csrf
                   </form>     
            </div>
          </li>
        </ul>
      </nav>

      