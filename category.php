<?php include('header.php'); ?>

<style>
.btn-success {
    background-color: #ff99bb;
    color: #fff !important;
    border: none;
    border-radius: 4px;
    padding: 5px 15px;
    margin-right: 5px;
    font-weight: bold;
    transition: background 0.2s;
}
.btn-success:hover {
    background-color: #ff3377;
}

.btn-danger{
    background-color: #ff3377;
    color: #fff !important;
    border: none;
    border-radius: 4px;
    padding: 5px 15px;
    font-weight: bold;
    transition: background 0.2s;
}
.btn-danger:hover {
    background-color:#ff99bb;
}
</style>
<body>


<?php include('navbar.php'); ?>
<div class="container">
	<h1 class="page-header text-center">CATEGORY</h1>
	<div class="row">
		<div class="col-md-12">
			<a href="#addcategory" data-toggle="modal" class="pull-right btn btn-primary"><span class="glyphicon glyphicon-plus"></span> Category</a>
		</div>
	</div>
	<div style="margin-top:10px;">
		<table class="table table-striped table-bordered">
			<thead>
				<th>Category Name</th>
				<th>Action</th>
			</thead>
			<tbody>
				<?php
					$sql="select * from category order by categoryid asc";
					$query=$conn->query($sql);
					while($row=$query->fetch_array()){
						?>
						<tr>
							<td><?php echo $row['catname']; ?></td>
							<td>
								<a href="#editcategory<?php echo $row['categoryid']; ?>" data-toggle="modal" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-pencil"></span> Edit</a> || <a href="#deletecategory<?php echo $row['categoryid']; ?>" data-toggle="modal" class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-trash"></span> Delete</a>
								<?php include('category_modal.php'); ?>
							</td>
						</tr>
						<?php
					}
				?>
			</tbody>
		</table>
	</div>
</div>
<?php include('modal.php'); ?>
</body>
</html>