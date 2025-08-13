<style>
.navbar-brand {
    font-family: "Caveat", cursive;
  font-optical-sizing: auto;
  font-weight: <weight>;
  /* font-style: normal; */
  font-weight: bold;
  font-size: 180%;
  color:	#ff3377!important;
  text-decoration: underline;
    /* Glossy effect */
    background: linear-gradient(90deg,#ff00ff 10%,	#ff3377 50%, 	#ff3377 90%);
    background-clip: text;
    -webkit-background-clip: text;
    color: transparent;
    -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 1px 4px 	#ff3377);
    position: relative;
}

.navbar-brand::after {
    content: '';
    display: block;
    height: 3px;
    width: 100%;
    background: linear-gradient(90deg, 	#ff3377 10%,#ff3377 50%, #ff00ff 90%);
    border-radius: 2px;
    margin-top: 2px;
}

.nav li a {
    font-family: "Archivo Black", sans-serif;
  font-weight: 400;
  font-style: normal;
  color: #70346c !important;
  font-size: 100%;
}
.navbar{
  background-color:#ffadce; /* Light gray background */
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
</style>
<nav class="navbar navbar-default">
  <div class="container">
    <!-- Brand and toggle get grouped for better mobile display -->
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php"><b>Glossy Tales</b></a>
    </div>

    <!-- Collect the nav links, forms, and other content for toggling -->
    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
      <ul class="nav navbar-nav">
        <li><a href="index.php">Products</a></li>
        <li><a href="order.php">Order</a></li>
        <li><a href="sales.php">Sales</a></li>
        <li>
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Products & Category Update List <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="product.php">Products</a></li>
            <li role="separator" class="divider"></li>
            <li><a href="category.php">Category</a></li>
          </ul>
        </li>
      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li>
          <a href="#">
    <img src="img/fav.svg" alt="icon" style="width:24px; height:24px;">
  </a>  
</li>
 <li>
          <a href="#">
    <img src="img/addcart.svg" alt="icon" style="width:24px; height:24px;">
  </a>  
</li>
 <li>
          <a href="#">
    <img src="img/help.svg" alt="icon" style="width:24px; height:24px;">
  </a>  
</li>
 <li>
          <a href="#">
    <img src="img/account.svg" alt="icon" style="width:24px; height:24px;">
  </a>  
</li>
    </div><!-- /.navbar-collapse -->
  </div><!-- /.container-fluid -->
</nav>