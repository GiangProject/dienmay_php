<?php
	include('../dp/connect.php');
?>
<?php
	if(isset($_POST['capnhatdonhang']))
	{
		$xuly = $_POST['xuly'];
		$mahang = $_POST['mahang_xuly'];
		$sql_update_donhang = mysqli_query($con,"UPDATE tb_donhang set tinhtrang ='$xuly' where mahang ='$mahang'");
		$sql_update_giaodich = mysqli_query($con,"UPDATE tb_giaodich set tinhtrangdon ='$xuly' where magiaodich ='$mahang'");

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
?> 
<?php
if(isset($_GET['xacnhanhuy'])&& isset($_GET['mahang']))
{
    $huydon = isset($_GET['huydon']) ? $_GET['huydon'] : 2; 
    $magiaodich  =$_GET['mahang'];
}
else {
    $huydon="";
    $magiaodich="";
}
$sql_update_donhang = mysqli_query($con,"UPDATE tb_donhang set huydon ='$huydon' where mahang ='$magiaodich'");
$sql_update_giaodich = mysqli_query($con,"UPDATE tb_giaodich set huydon ='$huydon' where magiaodich ='$magiaodich'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Đơn hàng</title>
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
			<?php
			if(isset($_GET['quanly'])=='xemdonhang'){
				$mahang = $_GET['mahang'];
				$sql_ctdonhang = mysqli_query($con,"SELECT * FROM tb_donhang,tb_product WHERE tb_donhang.product_id = tb_product.product_id and tb_donhang.mahang='$mahang'");
				?>
			<div class="col-md-7">
				<p>Xem chi tiết đơn hàng</p>
			<form action="" method  ="POST">
				<table class="table table-bordered ">
					<tr>
						<th>Thứ tự</th>
						<th>Mã hàng</th>
                        <th>Tên sản phẩm</th>
						<th>Số lượng</th>
						<th>Giá gốc</th>
						<th>Giá khuyến mãi</th>
                        <th>Tổng tiền</th>
						<th>Ngày đặt</th>

					</tr>
					<?php
					$i = 0;
					while($row_donhang = mysqli_fetch_array($sql_ctdonhang)){ 
						$i++;
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $row_donhang['mahang']; ?></td>
						<td><?php echo $row_donhang['product_name']; ?></td>
                        <td><?php echo $row_donhang['soluong']; ?></td>
						<td><?php echo $row_donhang['product_price']; ?></td>
						<td><?php echo $row_donhang['product_sale']; ?></td>
						<td><?php echo number_format($row_donhang['soluong']*$row_donhang['product_sale']).'$'; ?></td>
						<td><?php echo $row_donhang['ngaythang'] ?></td>

						<input type="hidden" name = "mahang_xuly" value ="<?php echo $row_donhang['mahang'];?>">
						<!-- <td><a href="?xoa=<?php echo $row_donhang['mahang'] ?>">Xóa</a> || <a href="?quanly=xemdonhang&mahang=<?php echo $row_donhang['mahang'] ?>">Xem đơn hàng</a></td> -->
					</tr>

					<?php
					} 
					?>
				</table>
				<select id="" class="form-control" name = "xuly">
					<option value="1">Đã xử lý | Giao hàng</option>
					<option value="0">Chưa xử lý</option>

				</select><br>
				<input type="submit" value="Cập nhật đơn hàng" name="capnhatdonhang" class="btn btn-success">
				</form>


			</div>

			<?php				
			}else{
				?>
				<div class="col-md-7">
				 	<p>Đơn hàng</p>
				</div>
				<?php
			} 
				?> 

			<div class="col-md-5">
				<h4>Liệt kê đơn hàng </h4>
				<?php
				$sql_select = mysqli_query($con,"SELECT * FROM tb_product,tb_khachhang,tb_donhang where tb_donhang.product_id=tb_product.product_id and tb_donhang.khachhang_id = tb_khachhang.khachhang_id  GROUP BY mahang DESC"); 
				?>
				<table class="table table-bordered ">
					<tr>
						<th>Thứ tự</th>
                        <th>Mã hàng</th>
						<th>Tình trạng đơn hàng</th>
						<th>Tên khách hàng</th>
                        <th>Ngày đặt</th>
						<th>Ghi chú</th>
						<th>Huỷ đơn</th>

                        <th>Quản lý</th>
						
					</tr>
					<?php
					$i = 0;
					while($row_donhang = mysqli_fetch_array($sql_select)){ 
						$i++;
					?>
					<tr>
						<td><?php echo $i; ?></td>
						<td><?php echo $row_donhang['mahang']; ?></td>
						<td>
							<?php
								if($row_donhang['tinhtrang']==0)
								{
									echo "Chưa xử lý";
								}
								else
								{
									echo "Đã xử lý";
								}
							?>
						</td>
                        <td><?php echo $row_donhang['name']; ?></td>
						<td><?php echo $row_donhang['ngaythang'] ?></td>
						<td><?php echo $row_donhang['note'] ?></td>
						<td>
						<?php 
						if ($row_donhang['huydon'] == 0) {

						} 
						elseif ($row_donhang['huydon'] == 1) { 
							echo "<a href='xulydonhang.php?quanly=xemdonhang&mahang=" . $row_donhang['mahang'] . "&xacnhanhuy=2'>Xác nhận huỷ đơn</a>";
						} 
						else { 
							echo "Đã huỷ"; 
						} 
						?>
					</td>



						<td><a href="?xoadonhang=<?php echo $row_donhang['mahang'] ?>">Xóa</a> || <a href="?quanly=xemdonhang&mahang=<?php echo $row_donhang['mahang'] ?>">Xem đơn hàng</a></td>
					</tr>
					<?php
					} 
					?>
				</table>
			</div>
		</div>
	</div>
	
</body>
</html>