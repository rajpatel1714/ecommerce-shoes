<!DOCTYPE HTML>
<html>
	<head>
	<title>Footwear - Free Bootstrap 4 Template by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <link href="https://fonts.googleapis.com/css?family=Montserrat:300,400,500,600,700" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Rokkitt:100,300,400,700" rel="stylesheet">
        
        <!-- Animate.css -->
        <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
        <!-- Icomoon Icon Fonts-->
        <link rel="stylesheet" href="{{ asset('css/icomoon.css') }}">
        <!-- Ion Icon Fonts-->
        <link rel="stylesheet" href="{{ asset('css/ionicons.min.css') }}">
        <!-- Bootstrap  -->
        <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

        <!-- Magnific Popup -->
        <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">

        <!-- Flexslider  -->
        <link rel="stylesheet" href="{{ asset('css/flexslider.css') }}">

        <!-- Owl Carousel -->
        <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
        
        <!-- Date Picker -->
        <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
        <!-- Flaticons  -->
        <link rel="stylesheet" href="{{ asset('fonts/flaticon/font/flaticon.css') }}">

        <!-- Theme style  -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

        <style>
            .support-chat-wrap {
                position: fixed;
                right: 22px;
                bottom: 88px;
                z-index: 1050;
            }
            .gototop {
                z-index: 1040;
            }
            .support-chat-btn {
                border: 0;
                border-radius: 50%;
                background: radial-gradient(circle at 28% 24%, #38bdf8 0%, #2563eb 45%, #1e1b4b 100%);
                color: #fff;
                box-shadow:
                    0 16px 36px rgba(30, 64, 175, 0.45),
                    inset 0 2px 12px rgba(255, 255, 255, 0.24);
                display: inline-grid;
                place-items: center;
                align-items: center;
                width: 64px;
                height: 64px;
                cursor: pointer;
                position: relative;
                transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
                animation: chatFloat 3.2s ease-in-out infinite;
            }
            .support-chat-btn::before {
                content: '';
                position: absolute;
                inset: -4px;
                border-radius: 50%;
                border: 2px solid rgba(56, 189, 248, 0.35);
                pointer-events: none;
            }
            .support-chat-btn:hover {
                transform: translateY(-2px) scale(1.04);
                filter: saturate(1.08);
                box-shadow:
                    0 20px 40px rgba(30, 64, 175, 0.52),
                    inset 0 2px 12px rgba(255, 255, 255, 0.3);
            }
            .support-chat-btn .chat-icon {
                width: 30px;
                height: 30px;
                stroke: currentColor;
                fill: none;
                stroke-width: 2.2;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .support-chat-btn .chat-dot {
                width: 12px;
                height: 12px;
                border-radius: 50%;
                background: #22c55e;
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.45);
                animation: chatPulse 2s infinite;
                position: absolute;
                top: 6px;
                right: 6px;
            }
            .support-chat-panel {
                width: 290px;
                margin-top: 10px;
                border-radius: 16px;
                border: 1px solid #dbe4ef;
                background: #ffffff;
                box-shadow: 0 18px 35px rgba(15, 23, 42, 0.18);
                padding: 14px;
                display: none;
            }
            .support-chat-wrap.open .support-chat-panel {
                display: block;
            }
            .support-chat-title {
                margin: 0;
                font-weight: 800;
                font-size: 15px;
                color: #0f172a;
            }
            .support-chat-sub {
                margin: 6px 0 12px;
                color: #64748b;
                font-size: 12px;
                line-height: 1.45;
            }
            .support-chat-link {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                border-radius: 10px;
                background: #0f172a;
                color: #ffffff;
                font-weight: 700;
                font-size: 12px;
                text-decoration: none;
                padding: 10px 12px;
            }
            .support-chat-link:hover {
                color: #fff;
                background: #1e293b;
                text-decoration: none;
            }
			.app-dialog{position:fixed;inset:0;background:rgba(15,23,42,.55);display:flex;align-items:center;justify-content:center;z-index:3000}
			.app-dialog-card{width:min(92vw,380px);background:#fff;border-radius:16px;padding:20px;box-shadow:0 20px 45px rgba(0,0,0,.25)}
			.app-dialog-card h4{margin:0 0 8px;color:#0f172a}
			.app-dialog-card p{margin:0 0 14px;color:#475569}
			.app-dialog-actions{display:flex;gap:10px;justify-content:flex-end}
			.app-hidden{display:none!important}

            @keyframes chatPulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.45);
                }
                70% {
                    box-shadow: 0 0 0 8px rgba(34, 197, 94, 0);
                }
                100% {
                    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
                }
            }
            @keyframes chatFloat {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-3px);
                }
            }
            @media (max-width: 767px) {
                .support-chat-wrap {
                    right: 14px;
                    bottom: 78px;
                }
                .support-chat-panel {
                    width: 260px;
                }
                .support-chat-btn {
                    width: 58px;
                    height: 58px;
                }
            }
        </style>

	    @stack('styles')
	</head>
	<body>
		
	<div class="colorlib-loader"></div>

	<div id="page">
		<nav class="colorlib-nav neo-nav" role="navigation">
			<div class="top-menu neo-top">
				<div class="container">
					<div class="neo-header d-flex align-items-center justify-content-between flex-wrap">
						<div id="colorlib-logo" class="neo-logo">
							<a href="{{ route('home') }}">
								<span class="brand-mark">FW</span>
								<span class="brand-text">Footwear</span>
								<span class="brand-sub">studio</span>
							</a>
						</div>
						<div class="neo-actions d-flex align-items-center">
							<form action="{{ route('products.index') }}" class="neo-search">
								<input type="search" name="search" class="form-control" placeholder="Search shoes, brands, colors" value="{{ request('search') }}">
								<button class="neo-search-btn" type="submit" aria-label="Search">
									<i class="icon-search"></i>
								</button>
							</form>
								<div class="neo-icon-group">
									@php
										$cartCount = auth()->check()
											? count(auth()->user()->cart_json ?? [])
											: count(session('cart', []));
									@endphp
									@auth
										<a href="{{ route('addresses.index') }}" class="neo-icon-btn" title="Addresses">
											<i class="icon-location"></i>
										</a>
									@endauth
									<a href="{{ route('cart.index') }}" class="neo-icon-btn" title="Cart">
										<i class="icon-shopping-cart"></i>
										@if($cartCount > 0)
											<span class="neo-badge">{{ $cartCount }}</span>
										@endif
									</a>

									@auth
									<a href="{{ route('notifications.index') }}" class="neo-icon-btn" title="Notifications">
										<i class="icon-bell"></i>
										@if(auth()->user()->unreadNotifications->count() > 0)
											<span class="neo-badge">
												{{ auth()->user()->unreadNotifications->count() }}
											</span>
										@endif
									</a>
									@endauth
									
								<div class="user-profile">
									<a href="{{ url('/profile') }}" class="neo-icon-btn" title="Profile">
										<i class="icon-user"></i>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12 text-left menu-1 neo-menu-wrap">
							<ul class="neo-menu">
								<li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
								@foreach($parentCategories as $category)
									<li class="has-dropdown {{ request()->is($category->slug . '*') ? 'active' : '' }}">
										<a href="{{ route('products.index', ['category' => $category->slug]) }}">{{ $category->name }}</a>
										@if($category->children->count() > 0)
											<ul class="dropdown">
												@foreach($category->children as $child)
													<li><a href="{{ route('products.index', ['category' => $child->slug]) }}">{{ $child->name }}</a></li>
												@endforeach
											</ul>
										@endif
									</li>
								@endforeach
								@auth
									<li class="{{ request()->routeIs('orders.index') ? 'active' : '' }}">
										<a href="{{ route('orders.index') }}">My Orders</a>
									</li>
								@endauth
								<li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About</a></li>
								<li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<div class="sale">
				<div class="container">
					<div class="row">
						<div class="col-sm-8 offset-sm-2 text-center">
							<div class="row">
								<div class="owl-carousel2">
									<div class="item">
										<div class="col">
											<h3><a href="#">25% off (Almost) Everything! Use Code: Summer Sale</a></h3>
										</div>
									</div>
									<div class="item">
										<div class="col">
											<h3><a href="#">Our biggest sale yet 50% off all summer shoes</a></h3>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</nav>

		@yield('content')

		<footer id="colorlib-footer" role="contentinfo">
			<div class="container">
				<div class="row row-pb-md">
					<div class="col footer-col colorlib-widget">
						<h4>About Footwear</h4>
						<p>Even the all-powerful Pointing has no control about the blind texts it is an almost unorthographic life</p>
						<p>
							<ul class="colorlib-social-icons">
								<li><a href="#"><i class="icon-twitter"></i></a></li>
								<li><a href="#"><i class="icon-facebook"></i></a></li>
								<li><a href="#"><i class="icon-linkedin"></i></a></li>
								<li><a href="#"><i class="icon-dribbble"></i></a></li>
							</ul>
						</p>
					</div>
					<div class="col footer-col colorlib-widget">
						<h4>Customer Care</h4>
						<p>
							<ul class="colorlib-footer-links">
								<li><a href="{{ route('contact') }}">Contact</a></li>
								<li><a href="#">Returns/Exchange</a></li>
								<li><a href="#">Gift Voucher</a></li>
								<li><a href="#">Special</a></li>
								<li><a href="#">Customer Services</a></li>
								<li><a href="#">Site maps</a></li>
							</ul>
						</p>
					</div>
					<div class="col footer-col colorlib-widget">
						<h4>Information</h4>
						<p>
							<ul class="colorlib-footer-links">
								<li><a href="{{ route('about') }}">About us</a></li>
								<li><a href="#">Delivery Information</a></li>
								<li><a href="#">Privacy Policy</a></li>
								<li><a href="#">Support</a></li>
								<li><a href="#">Order Tracking</a></li>
							</ul>
						</p>
					</div>

					<div class="col footer-col">
						<h4>News</h4>
						<ul class="colorlib-footer-links">
							<li><a href="#">Blog</a></li>
							<li><a href="#">Press</a></li>
							<li><a href="#">Exhibitions</a></li>
						</ul>
					</div>

					<div class="col footer-col">
						<h4>Contact Information</h4>
						<ul class="colorlib-footer-links">
							<li>A-5001, Ascon Plaza, Adajan <br> Surat,Gujarat - 395009, India</li>
							<li><a href="tel://1234567920">+ 1235 2355 98</a></li>
							<li><a href="mailto:info@yoursite.com">info@fableadtechnolabs.com</a></li>
							<li><a href="#">fableadtechnolabs.com</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="copy">
				<div class="row">
					<div class="col-sm-12 text-center">
						<p>
							<span><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></span> 
							<span class="block">Demo Images: <a href="http://unsplash.co/" target="_blank">Unsplash</a> , <a href="http://pexels.com/" target="_blank">Pexels.com</a></span>
						</p>
					</div>
				</div>
			</div>
		</footer>
	</div>

    @if(request()->routeIs('contact'))
    <div class="support-chat-wrap" id="supportChatWrap">
        <button type="button" class="support-chat-btn" id="supportChatBtn" aria-expanded="false" aria-controls="supportChatPanel">
            <svg class="chat-icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20 14a6 6 0 0 1-6 6H8l-4 3v-9a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6z"></path>
            </svg>
            @auth
                @if(!empty($chatHasUnreadAdminReply))
                    <span class="chat-dot" aria-hidden="true"></span>
                @endif
            @endauth
        </button>
        <div class="support-chat-panel" id="supportChatPanel">
            <p class="support-chat-title">Need Help?</p>
            <p class="support-chat-sub">Talk to admin support for order updates, payment help, or account issues.</p>
			<a href="{{ route('chat.index') }}" class="support-chat-link">Open Support Chat</a>
        </div>
    </div>
    @endif

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="ion-ios-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="{{ asset('js/jquery.min.js') }}"></script>
   <!-- popper -->
   <script src="{{ asset('js/popper.min.js') }}"></script>
   <!-- bootstrap 4.1 -->
   <script src="{{ asset('js/bootstrap.min.js') }}"></script>
   <!-- jQuery easing -->
   <script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
	<!-- Waypoints -->
	<script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
	<!-- Flexslider -->
	<script src="{{ asset('js/jquery.flexslider-min.js') }}"></script>
	<!-- Owl carousel -->
	<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
	<!-- Magnific Popup -->
	<script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
	<script src="{{ asset('js/magnific-popup-options.js') }}"></script>
	<!-- Date Picker -->
	<script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
	<!-- Stellar Parallax -->
	<script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
	<!-- Main -->
	<script src="{{ asset('js/main.js') }}"></script>

    <script>
        (function () {
            var wrap = document.getElementById('supportChatWrap');
            var btn = document.getElementById('supportChatBtn');
            if (!wrap || !btn) return;

            btn.addEventListener('click', function () {
                var isOpen = wrap.classList.toggle('open');
                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!wrap.contains(event.target)) {
                    wrap.classList.remove('open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>

	<script>
		window.AppDialog = {
			confirm({ title = 'Confirm', message = '', onConfirm = () => {} }) {
				const box = document.getElementById('appDialog');
				const t = document.getElementById('appDialogTitle');
				const m = document.getElementById('appDialogMessage');
				const ok = document.getElementById('appDialogOk');
				const cancel = document.getElementById('appDialogCancel');

				t.textContent = title;
				m.textContent = message;
				box.classList.remove('app-hidden');

				const close = () => box.classList.add('app-hidden');
				const okHandler = () => { close(); onConfirm(); cleanup(); };
				const cancelHandler = () => { close(); cleanup(); };

				function cleanup() {
					ok.removeEventListener('click', okHandler);
					cancel.removeEventListener('click', cancelHandler);
				}

				ok.addEventListener('click', okHandler);
				cancel.addEventListener('click', cancelHandler);
			},

			alert({ title = 'Notice', message = '' }) {
				this.confirm({ title, message, onConfirm: () => {} });
			}
		};
	</script>


	@stack('scripts')
	<div id="appDialog" class="app-dialog app-hidden">
		<div class="app-dialog-card">
			<h4 id="appDialogTitle">Please confirm</h4>
			<p id="appDialogMessage"></p>
			<div class="app-dialog-actions">
				<button type="button" id="appDialogOk" class="btn btn-primary">Confirm</button>
				<button type="button" id="appDialogCancel" class="btn btn-light">Cancel</button>
			</div>
		</div>
	</div>

	</body>

</html>
