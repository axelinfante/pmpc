<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8" />
        <title>{{ get_option('site_title', 'Elit Kit') }}</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="csrf-token" content="{{ csrf_token() }}">

		<!-- App favicon -->
        <link rel="shortcut icon" href="{{ get_favicon() }}">

		<!-- DataTables -->
        <link href="{{ asset('public/backend/plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('public/backend/plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

		<!-- Responsive datatable examples -->
        <link href="{{ asset('public/backend/plugins/datatables/responsive.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

		<link href="{{ asset('public/backend/plugins/dropify/css/dropify.min.css') }}" rel="stylesheet">
		<link href="{{ asset('public/backend/plugins/sweet-alert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset('public/backend/plugins/animate/animate.css') }}" rel="stylesheet" type="text/css">
		<link href="{{ asset('public/backend/plugins/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('public/backend/plugins/daterangepicker/daterangepicker.css') }}" rel="stylesheet" />
	    <link href="{{ asset('public/backend/plugins/jquery-toast-plugin/jquery.toast.min.css') }}" rel="stylesheet" />

		<!-- App Css -->
        <link rel="stylesheet" href="{{ asset('public/backend/assets/css/bootstrap.min.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/fontawesome.min.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/themify-icons.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/metisMenu.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/slicknav.min.css') }}">
		

		<!-- Others css -->
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/typography.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/default-css.css') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/styles.css?v=1.3') }}">
		<link rel="stylesheet" href="{{ asset('public/backend/assets/css/responsive.css?v=1.3') }}">

		<!-- Modernizr -->
		<script src="{{ asset('public/backend/assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>

		<!--Chat Widget-->
		<link href="{{ asset('public/backend/assets/css/chat-widget.css?v=1.3') }}" rel="stylesheet" type="text/css" />
		@yield('third_party_stylesheets')

		@if(get_company_option('backend_direction',get_option('backend_direction')) == "rtl")
			<link rel="stylesheet" href="{{ asset('public/backend/assets/css/rtl/bootstrap.min.css') }}">
			<link rel="stylesheet" href="{{ asset('public/backend/assets/css/rtl/style.css?v=1.3') }}">
		@endif
		
		@include('layouts.others.languages')
		@stack('styles')
    </head>

    <body>
		<!-- Main Modal -->
		<div id="main_modal" class="modal" tabindex="-1" role="dialog">
		    <div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
				    <div class="modal-header bg-primary">
						<h5 class="modal-title mt-0 text-white"></h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						  <span aria-hidden="true">&times;</span>
						</button>
				    </div>

				    <div class="alert alert-danger d-none m-3"></div>
				    <div class="alert alert-secondary d-none m-3"></div>
				    <div class="modal-body overflow-hidden"></div>

				</div>
		    </div>
		</div>

		<!-- Secondary Modal -->
		<div id="secondary_modal" class="modal" tabindex="-1" role="dialog">
		    <div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
				    <div class="modal-header bg-dark">
						<h5 class="modal-title mt-0 text-white"></h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						  <span aria-hidden="true">&times;</span>
						</button>
				    </div>

				    <div class="alert alert-danger d-none m-3"></div>
				    <div class="alert alert-secondary d-none m-3"></div>
				    <div class="modal-body overflow-hidden"></div>
				</div>
		    </div>
		</div>
		
		<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailsModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Content will be populated here -->
      </div>
    </div>
  </div>
</div>

		<!-- Preloader area start -->
		<div id="preloader"></div>
		<!-- Preloader area end -->
		
		<div class="page-container sbar_collapsed">
		    <!-- sidebar menu area start -->
			<div class="sidebar-menu">

				<div class="sidebar-header">
					<div class="logo">
						<a href="{{ url('dashboard') }}"><img src="{{ get_company_logo() }}" class="company-logo" alt="logo"></a>
						<span class="text-white ml-1 d-inline-block">{{ get_company_option('company_name',get_option('company_name','PMPC')) }}</span>
					</div>
				</div>

				<div class="user-details">
					<img class="avatar" src="{{ Auth::user()?->profile_picture != '' && Auth::user()?->profile_picture != null ? asset('public/uploads/profile/'.Auth::user()->profile_picture) : asset('public/images/avatar.png') }}" alt="avatar">
					<span class="text-white d-inline-block">{{ Auth::user()?->name ?? 'Invitado' }}</span><br>
				</div>

				<div class="main-menu">
					<div class="menu-inner">
						<nav>
							<ul class="metismenu" id="menu">
							    <li><a href="{{ url('dashboard') }}"><i class="ti-dashboard"></i> <span>{{ _lang('Dashboard') }}</span></a></li>
								@auth
									@if(Auth::user()->user_type)
										@include('layouts.menus.' . Auth::user()->user_type)
									@endif
								@endauth
							</ul>
						</nav>
					</div>
				</div>
			</div>
			<!-- sidebar menu area end -->


			<!-- main content area start -->
			<div class="main-content">

				<!-- header area start -->
				<div class="header-area">
					<div class="row align-items-center">
						<!-- nav and search button -->
						<div class="col-md-6 col-sm-8 clearfix">
							<div class="nav-btn float-left">
								<span></span>
								<span></span>
								<span></span>
							</div>
						</div>

						<!-- profile info & task notification -->
						<div class="col-md-6 col-sm-4 clearfix">
<ul class="notification-area float-right">
    @auth
        @if(Auth::user()->user_type != 'admin')
			
		<li class="dropdown">
    <i class="ti-bell dropdown-toggle" data-toggle="dropdown" style="cursor: pointer; padding: 6px;">
        <span>{{ Auth::user()->unreadNotifications->count() }}</span>
    </i>
    <div class="dropdown-menu dropdown-menu-right bell-notify-box notify-box" 
         style="width: 92vw; max-width: 360px; padding: 0; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.18); right: -10px; left: auto;">
        
        <span class="notify-title" style="display: block; padding: 12px 15px; font-weight: bold; font-size: 13px;">
            {{ _lang('You have').' '.Auth::user()->unreadNotifications->count().' '._lang('new notifications') }}
        </span>
        
        <div class="nofity-list" style="height: auto !important; max-height: 65vh; overflow-y: auto; -webkit-overflow-scrolling: touch; background: #ffffff;">
            @foreach (Auth::user()->notifications->take(15) as $notification)
                @php
                    $foto = $notification->user->profile_picture ?? null;
                    $noLeida = $notification->read_at == null;
                @endphp
                {{-- Sin onclick en el contenedor: tocar el texto no redirige a ningún lado --}}
                <div class="notify-item d-flex align-items-start py-3 px-3" 
                     style="cursor: default; border-bottom: 1px solid #e2e8f0 !important; background-color: {{ $noLeida ? '#eff6ff' : '#ffffff' }};">
                    
                    {{-- Ícono azul compacto --}}
                    <div class="mr-2 mr-sm-3 mt-1 flex-shrink-0" style="width: 30px; height: 30px;">
                        @if(!empty($foto))
                            <img src="{{ asset('public/uploads/profile/'.$foto) }}" 
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                 style="width: 30px; height: 30px; object-fit: cover; border-radius: 50%;">
                        @endif
                        <div style="display: {{ empty($foto) ? 'flex' : 'none' }}; width: 30px; height: 30px; border-radius: 50%; background: #3b82f6; align-items: center; justify-content: center;">
                            <i class="ti-bell" style="color: #ffffff !important; font-size: 13px !important; line-height: 1 !important; margin: 0 !important;"></i>
                        </div>
                    </div>

                    {{-- Texto oscuro en negrita + botones exclusivos para Modal y PDF --}}
                    <div class="notify-text flex-grow-1" style="line-height: 1.35; min-width: 0;">
                        <p class="mb-1 font-weight-bold" style="font-size: 13px; color: #0f172a !important; word-break: break-word;">
                            {{ $notification->user->name ?? 'Sistema' }} {{ $notification->data['title'] ?? '' }}
                        </p>
                        <div class="mb-1 font-weight-bold" style="font-size: 12px; color: #334155 !important; word-break: break-word;">
                            {!! $notification->data['content'] ?? '' !!}
                        </div>
                        <small class="d-block mt-1 font-weight-bold" style="font-size: 11px; color: #64748b !important;">
                            <i class="ti-time"></i> {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</li>



			
            <!--<li class="dropdown">
                <i class="ti-bell dropdown-toggle" data-toggle="dropdown">
                    <span>{{ Auth::user()->unreadNotifications->count() }}</span>
                </i>
                <div class="dropdown-menu bell-notify-box notify-box">
                    <span class="notify-title">{{ _lang('You have').' '.Auth::user()->unreadNotifications->count().' '._lang('new notifications') }}</span>
                    <div class="nofity-list">
                        @foreach (Auth::user()->notifications->take(15) as $notification)
                            <a href="{{ url('notification/'.$notification->id) }}" class="notify-item {{ $notification->read_at == null ? 'unread-notification' : '' }}">
                                <div class="notify-thumb">
                                    <img src="{{ asset('public/uploads/profile/'.($notification->user->profile_picture ?? 'avatar.png')) }}">
                                </div>
                                <div class="notify-text">
                                    <p><b>{{ $notification->user->name ?? 'Usuario' }}</b> {{ $notification->data['title'] ?? '' }}</p>
                                    <span>{!! $notification->data['content'] ?? '' !!}</span><br>
                                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </li>-->
        @endif

        <li>
            <div class="user-profile">
                <h4 class="user-name dropdown-toggle" data-toggle="dropdown">
                    <img class="avatar user-thumb" id="my-profile-img" src="{{ Auth::user()->profile_picture ? asset('public/uploads/profile/'.Auth::user()->profile_picture) : asset('public/images/avatar.png') }}" alt="avatar"> 
                    {{ Auth::user()->name }} 
                    <i class="fa fa-angle-down"></i>
                </h4>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ url('profile/edit') }}"><i class="ti-settings text-muted mr-2"></i> {{ _lang('Profile Settings') }}</a>
                    <a class="dropdown-item" href="{{ url('profile/change_password') }}"><i class="ti-pencil text-muted mr-2"></i> {{ _lang('Change Password') }}</a>
                    <div class="dropdown-divider mb-0"></div>
                    <a class="dropdown-item" href="{{ url('logout') }}"><i class="ti-power-off text-muted mr-2"></i> {{ _lang('Logout') }}</a>
                </div>
            </div>
        </li>
    @endauth
</ul>

						</div>
					</div>
				</div><!-- header area end -->

				<!-- page title area start -->
				<div class="page-title-area mb-3">
					<div class="row align-items-center py-3">
						<div class="col-sm-12">
							<div class="breadcrumbs-area clearfix">
								<h4 class="page-title float-left">{{ _lang('Dashboard') }}</h4>
								<ul class="breadcrumbs float-left">
									@php $segments = ''; @endphp
									@foreach(Request::segments() as $segment)

										@if ($segment == "dashboard")
											@php continue; @endphp
										@endif

										@php $segments .= '/'.$segment; @endphp

										@if(is_numeric($segment) || strlen($segment) > 30)
										   @php $segment = 'View'; @endphp
										@endif

										@if(! checkRoute($segments))
											@php continue; @endphp
										@endif

										@if(! $loop->last)
											<li>
												<a href="{{ url($segments) }}">{{ ucwords(str_replace("_"," ",$segment)) }}</a>
											</li>
										@else
											<li>
												<span>{{ ucwords(str_replace("_"," ",$segment)) }}</span>
											</li>
										@endif
									@endforeach
								</ul>
							</div>
						</div>
					</div>
				</div><!-- page title area end -->
<div class="main-content-inner">
    <!-- Trial and Membership Alert -->
    @auth
        @php $user = Auth::user(); @endphp

        @if(has_membership_system() == 'enabled' && $user->user_type == 'user')

            @if( membership_validity() < date('Y-m-d'))
                <div class="alert alert-danger">
                   <b class="float-left pt-2">{{ _lang('Please make your membership payment for further process !') }}</b>
                   <a href="{{ url('membership/extend') }}" class="btn btn-primary btn-xs float-right"><b>{{ _lang('Pay Now') }}</b></a>
                   <div class="clearfix"></div>
                </div>
            @endif

            @if( optional($user->company)->membership_type == 'trial' && membership_validity() > date('Y-m-d'))
                <div class="alert alert-warning">
                   <b>{{ _lang('You Are Currenly Using Trial Account !') }}&emsp;<a href="{{ url('membership/extend') }}" class="btn btn-danger btn-xs">{{ _lang('Upgrade Now') }}</a></b>
                </div>
            @endif

        @endif
    @endauth
    <!-- End Trial and Membership Alert -->

    <div class="alert alert-success alert-dismissible mt-2" id="main_alert" role="alert">
        <button type="button" id="close_alert" class="close">
            <span aria-hidden="true"><i class="far fa-times-circle"></i></span>
        </button>
        <span class="msg"></span>
    </div>

    @yield('content')

    @auth
        @if(get_option('live_chat') == 'enabled' && has_feature('live_chat'))
            @if(! Request::is('live_chat') && Auth::user()->user_type != 'admin')
                @include('backend.live_chat.chat-widget')
            @endif
        @endif
    @endauth

    <audio id="chatSound">
      <source src="{{ asset('public/sounds/messenger.mp3') }}" type="audio/mpeg" muted>
    </audio>
</div><!--End main content Inner-->

			</div><!--End main content-->

		</div><!--End Page Container-->


        <!-- jQuery  -->
		<script src="{{ asset('public/backend/assets/js/vendor/jquery-2.2.4.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/popper.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/bootstrap.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/metisMenu.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/jquery.slimscroll.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/jquery.slicknav.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/jquery-ui.min.js') }}"></script>

		<script src="{{ asset('public/backend/assets/js/print.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/pace.min.js') }}"></script>
		<script src="{{ asset('public/backend/assets/js/clipboard.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/moment/moment.js') }}"></script>

		<!-- Dashboard Scripts -->
		@if(Request::is('dashboard'))
			<script src="{{ asset('public/backend/plugins/echart/echarts.min.js') }}"></script>
		@endif

		<!-- Required datatable js -->
        <script src="{{ asset('public/backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
        <!-- datatable Buttons -->
        <script src="{{ asset('public/backend/plugins/datatables/dataTables.buttons.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/jszip.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/pdfmake.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/vfs_fonts.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/buttons.html5.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/buttons.print.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/buttons.colVis.min.js') }}"></script>
        <!-- Responsive datatable -->
        <script src="{{ asset('public/backend/plugins/datatables/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('public/backend/plugins/datatables/responsive.bootstrap4.min.js') }}"></script>

		<script src="{{ asset('public/backend/plugins/dropify/js/dropify.min.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/sweet-alert2/sweetalert2.min.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/select2/select2.min.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/daterangepicker/daterangepicker.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/tinymce/tinymce.min.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/parsleyjs/parsley.min.js') }}"></script>
		<script src="{{ asset('public/backend/plugins/jquery-toast-plugin/jquery.toast.min.js') }}"></script>

        <script src="https://js.pusher.com/5.0/pusher.min.js"></script>

        <!-- App js -->
		<script src="{{ asset('public/backend/assets/js/jquery.blockUI.js') }}"></script>
        <script src="{{ asset('public/backend/assets/js/scripts.js?v=2.0') }}"></script>
        <script src="{{ asset('public/backend/assets/js/appTable.min.js?v=2.0') }}"></script>

		<script type="text/javascript">
		(function($){

			"use strict";
			$('.select2-selection__rendered').hover(function () {
    $(this).removeAttr('title');
});

			@if(Request::is('dashboard'))
				$(".page-title").html("{{ _lang('Dashboard') }}");
			@else
                $(".page-title").html($(".title").html());
				$(".page-title").html($(".panel-title").html());
			@endif


			//Show Success Message
			@if(Session::has('success'))
		       $("#main_alert > span.msg").html(" {{ session('success') }} ");
			   $("#main_alert").addClass("alert-success").removeClass("alert-danger");
			   $("#main_alert").css('display','block');
			@endif

			//Show Single Error Message
			@if(Session::has('error'))
			   $("#main_alert > span.msg").html(" {{ session('error') }} ");
			   $("#main_alert").addClass("alert-danger").removeClass("alert-success");
			   $("#main_alert").css('display','block');
			@endif


			@php $i =0; @endphp

			@foreach ($errors->all() as $error)
			    @if ($loop->first)
					$("#main_alert > span.msg").html("<i class='typcn typcn-delete'></i> {{ $error }} ");
					$("#main_alert").addClass("alert-danger").removeClass("alert-success");
				@else
                    $("#main_alert > span.msg").append("<br><i class='typcn typcn-delete'></i> {{ $error }} ");
				@endif

				@if ($loop->last)
					$("#main_alert").css('display','block');
				@endif

				@if(isset($errors->keys()[$i]))
					var name = "{{ $errors->keys()[$i] }}";

					$("input[name='" + name + "']").addClass('error is-invalid');
					$("select[name='" + name + "'] + span").addClass('error is-invalid');

					$("input[name='"+name+"'], select[name='"+name+"']").parent().append("<span class='v-error'>{{$error}}</span>");
				@endif
				@php $i++; @endphp

			@endforeach

        })(jQuery); <!-- End jQuery -->

	 </script>
		<script>
            $('#companySelect').change(function() {
                $.ajax({
                    url: '{{route('changeCompany')}}/'+$(this).val(),
                    success: function(data){
                        location.reload();
                    }

                })
            })
		</script>

	 @if( get_option('live_chat') == 'enabled' && has_feature('live_chat'))
		<script src="{{ asset('public/backend/assets/js/socket.js?v=1.2') }}" defer></script>

		@if(! Request::is('live_chat'))
		<script src="{{ asset('public/backend/assets/js/chat-widget.js?v=1.2') }}" defer></script>
		@endif

	 @endif

	 <!-- Custom JS -->
	 @yield('js-script')

<script>
	 function inicioLoading(msg='Procesando..') {
        $.blockUI({
            message: '<h1>'+msg+'</h1>'
			});
		}

		function closeLoading() {
				setTimeout(() => {
				$.unblockUI();
				}, 500);
		}	
</script>

    </body>
</html>