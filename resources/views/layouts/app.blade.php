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
								<li><a href="{{ route('wishlist') }}">Wishlist</a></li>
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
							<li>291 South 21th Street, <br> Suite 721 New York NY 10016</li>
							<li><a href="tel://1234567920">+ 1235 2355 98</a></li>
							<li><a href="mailto:info@yoursite.com">info@yoursite.com</a></li>
							<li><a href="#">yoursite.com</a></li>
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

	<script src="{{ asset('js/main.js') }}"></script>

	@stack('scripts')

	</body>

</html>
