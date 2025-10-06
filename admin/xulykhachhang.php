<?php
	include('../dp/connect.php');
?>
<!-- <?php
	if(isset($_POST['capnhatdonhang']))
	{
		$xuly = $_POST['xuly'];
		$mahang = $_POST['mahang_xuly'];
		$sql_update_donhang = mysqli_query($con,"UPDATE tb_donhang set tinhtrang ='$xuly' where mahang ='$mahang'");
	}
	if(isset($_GET['xoadonhang']))
	{
		$id = $_GET['xoadonhang'];
		$sql_delete_donhang = mysqli_query($con,"DELETE FROM tb_donhang where mahang ='$id'");
		header('Location:xulydonhang.php');
	}
	// if(isset($_POST['themdanhmuc'])){
	// 	$tendanhmuc = $_POST['danhmuc'];
	// 	$sql_insert = mysqli_query($con,"INSERT INTO tb_category(category_name) values ('$tendanhmuc')");
	// }elseif(isset($_POST['capnhatdanhmuc'])){
	// 	$id_post = $_POST['id_danhmuc'];
	// 	$tendanhmuc = $_POST['danhmuc'];
	// 	$sql_update = mysqli_query($con,"UPDATE tb_category SET category_name='$tendanhmuc' WHERE category_id='$id_post'");
	// 	header('Location:xulydanhmuc.php');
	// }
	// if(isset($_GET['xoa'])){
	// 	$id= $_GET['xoa'];
	// 	$sql_xoa = mysqli_query($con,"DELETE FROM tb_category WHERE category_id='$id'");
	// }
?>  -->

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Khách hàng</title>
	<link href="../css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-light bg-light">
	  <div class="collapse navbar-collapse" id="navbarNav">
	    <ul class="navbar-nav">
	      <li class="nav-item active">
	        <a class="nav-link" href="xulydonhang.php">Đơn hàng <span class="sr-only">(current)</span></a>
	      </li>
	      <li class="nav-item">
	        <a class="nav-link" href="xulydanhmuc.php">Danh mục</a>
	      <li class="nav-item">
		  <li class="nav-item">
	        <a class="nav-link" href="xulydanhmucbaiviet.php">Danh mục bài viết</a>
</li>

<li class="nav-item">
	        <a class="nav-link" href="xulybaiviet.php">Bài viết</a>
		</li>
	      <li class="nav-item">

	        <a class="nav-link" href="xulysanpham.php">Sản phẩm</a>
	      </li>
	       <li class="nav-item">
	         <a class="nav-link" href="xulykhachhang.php">Khách hàng</a>
	      </li>
	      
	    </ul>
	  </div>
	</nav><br><br>
	<div class="container">
		<div class="row">

			<div class="col-md-12">
				<h4>Liệt kê khách hàng</h4>
				<?php
				$sql_select = mysqli_query($con,"SELECT * FROM tb_khachhang, tb_giaodich WHERE tb_khachhang.khachhang_id=tb_giaodich.khachhang_id 
				GROUP BY tb_giaodich.magiaodich ORDER BY tb_khachhang.khachhang_id DESC"); 
				?>
				<table class="table table-bordered ">
					<tr>
						<th>Thứ tự</th>
                        <th>Tên khách hàng</th>
						<th>Số điện thoại</th>
						<th>Địa chỉ</th>
                        <th>Email</th>
						<th>Ngày mua</th>
						<th>Quản lý</th>						
					</tr>
					<?php
					$i = 0;
					while($row_khachhang = mysqli_fetch_array($sql_select)){ 
						$i++;
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $row_khachhang['name']; ?></td>
                        <td><?php echo $row_khachhang['phone']; ?></td>
						<td><?php echo $row_khachhang['address'] ?></td>
						<td><?php echo $row_khachhang['email'] ?></td>
						<td><?php echo $row_khachhang['ngaythang'] ?></td>
						<td><a href="?quanly=xemgiaodich&khachhang=<?php echo $row_khachhang['magiaodich'] ?>">Xem giao dịch</a></td>
					</tr>
					<?php
					} 
					?>
				</table>
			</div>
			<div class="col-md-12">
				<h4>Liệt kê lịch sử đơn hàng</h4>
				<?php
				if(isset($_GET['khachhang'])){
					$magiaodich = $_GET['khachhang'];
				}else{
					$magiaodich = '';
				}
				$sql_select = mysqli_query($con,"SELECT * FROM tb_giaodich,tb_khachhang,tb_product 
				WHERE tb_giaodich.product_id=tb_product.product_id 
				AND tb_khachhang.khachhang_id=tb_giaodich.khachhang_id 
				AND tb_giaodich.magiaodich='$magiaodich' ORDER BY tb_giaodich.giaodich_id DESC"); 
				?> 
				<table class="table table-bordered ">
					<tr>
						<th>Thứ tự</th>
						<th>Mã giao dịch</th>
						<th>Tên sản phẩm</th>
						<th>Ngày đặt</th>
						
					</tr>
					<?php
					$i = 0;
					while($row_donhang = mysqli_fetch_array($sql_select)){ 
						$i++;
					?> 
					<tr>
						<td><?php echo $i; ?></td>
						
						<td><?php echo $row_donhang['magiaodich']; ?></td>
					
						<td><?php echo $row_donhang['product_name']; ?></td>
						
						<td><?php echo $row_donhang['ngaythang'] ?></td>
					
					
					</tr>
					 <?php
					} 
					?> 
				</table>
			</div>
		</div>
	</div>
		</div>
	</div>
	
</body>
</html>