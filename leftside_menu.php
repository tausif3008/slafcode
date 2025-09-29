<div class="col-md-2 col-sm-4">
		<section class="leftside-menu">
            <div class="card logo-area">
			  <div class="card-body">
			  <div class="upper-body">
				<div class="logo-img123"></div>
				<h5 class="card-title">Salafiya Education & Welfare Trust</h5>
				<p class="card-text">Solapur</p>
				</div>
			  </div>
			</div>
			<div class="card menu-card">
			  <div class="card-body">
					<nav class="navbar">
							<div class="navbar-collapse collapse show" id="navbarScroll">
							  <ul class="nav navbar-nav" id="listURL">
								
								<li class="nav-item active">
								  <i class="fa fa-solid fa-home"></i><a class="nav-link" aria-current="page" href="home.php">Home</a>
								</li>

								<!-- <li class="nav-item dropdown">
								  <i class="fa fa-solid fa-users"></i>
								  <a href="home.php" class="nav-link dropdown-toggle opration-dropdown" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="true">
									Donor List
								  </a>
								  <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
									<li><a class="dropdown-item" href="add_new_donor.php">Add New Doror</a></li>
									<li><a class="dropdown-item" href="home.php">Donor List</a></li>
								  </ul>
								</li>-->
								<li class="nav-item">
								  <i class="fa fa-solid fa-user-o"></i><a class="nav-link" href="add_new_donor.php">Add New Donor</a>
								</li>

								<li class="nav-item">
								  <i class="fa fa-solid fa-users"></i><a class="nav-link" href="home.php">Donor List</a>
								</li>

								<li class="nav-item">
								  <i class="fa fa-solid fa-calendar"></i><a class="nav-link" href="financial_years_list.php">Financial Year List</a>
								</li>
								
							  </ul>
							</div>
						</nav>
						<div class="logout">
							<a href="logout.php">Logout</a>
						</div>
			  </div>
            </section>
	</div>

<script>
$(document).ready(function(){
  $('nav-item li').click(function(){
    $('li').removeClass("active");
    $(this).addClass("active");
});
});
</script>
</html>