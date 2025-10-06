<?php
if(isset($_POST['themgiohang']))
{
    $ten = $_POST['tensanpham'];
    $id = $_POST['product_id'];
    $gia = (float) str_replace(['$', ' '], '', $_POST['giasanpham']); 
    $hinhanh = $_POST['hinhanh'];
    $soluong = (int)$_POST['soluong']; 

    $sql_select_gio_hang = mysqli_query($con, "SELECT * FROM tb_giohang WHERE product_id = '$id'");
    $count = mysqli_num_rows($sql_select_gio_hang);

    if($count > 0) {
        $row_sanpham = mysqli_fetch_array($sql_select_gio_hang);
        $soluong = $row_sanpham['soluong'] + $soluong; 
        $sql_giohang = "UPDATE tb_giohang SET soluong = '$soluong' WHERE product_id = '$id'";
    } else {
        $sql_giohang = "INSERT INTO tb_giohang(tensanpham, giasanpham, hinhanh, soluong, product_id) 
                        VALUES('$ten', '$gia', '$hinhanh', '$soluong', '$id')";
    }

    $insert_row = mysqli_query($con, $sql_giohang);

    if(!$insert_row) {
        header("Location: index.php?quanly=chitietsp&id=".$id);
    }
}elseif(isset($_POST['capnhatsoluong']))
{



	for($i = 0;$i<count($_POST['id_capnhat']);$i++)
	{
		$id_capnhat = $_POST['id_capnhat'][$i];
		$soluong_capnhat = $_POST['soluong'][$i];
		if($soluong_capnhat<=0)
		{
			$sql_delete  = mysqli_query($con,"DELETE FROM tb_giohang where product_id = '$id_capnhat' ");

		}
		else
		{
			$sql_update  = mysqli_query($con,"UPDATE tb_giohang SET soluong = '$soluong_capnhat'where product_id = '$id_capnhat' ");


		}
	}

}
elseif(isset($_GET['xoa']))
{
    $id_xoa = $_GET['xoa'];

    $sql_delete  = mysqli_query($con,"DELETE FROM tb_giohang where product_id = '$id_xoa' ");
}
elseif(isset($_GET['dangxuat'])){
    $id = $_GET['dangxuat'];
    if($id==1){
        unset($_SESSION['dangnhap_home']);
    }
}
elseif(isset($_POST['thanhtoan']))
{
    $name= $_POST['name'];
    $phone= $_POST['phone'];
    $address= $_POST['address'];
    $note= $_POST['note'];
    $email= $_POST['email'];
    $password= md5($_POST['password']);
    $giaohang= $_POST['giaohang'];
    
    $sql_khachhang = mysqli_query($con, "INSERT INTO tb_khachhang(name, phone, address, note, email, giaohang, password) 
    VALUES('$name', '$phone', '$address', '$note', '$email', '$giaohang','$password')");

if($sql_khachhang){
    $sql_select_khachhang = mysqli_query($con,"SELECT * FROM tb_khachhang ORDER BY khachhang_id DESC LIMIT 1");
    $mahang = rand(0,9999);
    $row_khachhang = mysqli_fetch_array($sql_select_khachhang);
    $khachhang_id = $row_khachhang['khachhang_id'];
    $_SESSION['dangnhap_home'] = $row_khachhang['name'];
    $_SESSION['khachhang_id'] = $khachhang_id;
    for($i=0;$i<count($_POST['thanhtoan_product_id']);$i++){
        $product_id = $_POST['thanhtoan_product_id'][$i];
        $soluong = $_POST['thanhtoan_soluong'][$i];
        $sql_donhang = mysqli_query($con,"INSERT INTO tb_donhang(product_id,khachhang_id,soluong,mahang) 
        values ('$product_id','$khachhang_id','$soluong','$mahang')");
        $sql_giaodich = mysqli_query($con,"INSERT INTO tb_giaodich(product_id,soluong,magiaodich,khachhang_id) 
        values ('$product_id','$soluong','$mahang','$khachhang_id')");
        $sql_delete_thanhtoan = mysqli_query($con,"DELETE FROM tb_giohang 
        WHERE product_id='$product_id'");
    }

}
}
elseif(isset($_POST['thanhtoandangnhap'])){

    $khachhang_id = $_SESSION['khachhang_id'];
    $mahang = rand(0,9999);	
    for($i=0;$i<count($_POST['thanhtoan_product_id']);$i++){
            $product_id = $_POST['thanhtoan_product_id'][$i];
            $soluong = $_POST['thanhtoan_soluong'][$i];
            $sql_donhang = mysqli_query($con,"INSERT INTO tb_donhang(product_id,khachhang_id,soluong,mahang) 
            values ('$product_id','$khachhang_id','$soluong','$mahang')");
            $sql_giaodich = mysqli_query($con,"INSERT INTO tb_giaodich(product_id,soluong,magiaodich,khachhang_id) 
            values ('$product_id','$soluong','$mahang','$khachhang_id')");
            $sql_delete_thanhtoan = mysqli_query($con,"DELETE FROM tb_giohang WHERE product_id='$product_id'");
        }

    
}
?>



<!-- checkout page -->
<div class="privacy py-sm-5 py-4">
    <div class="container py-xl-4 py-lg-2">
        <h3 class="tittle-w3l text-center mb-lg-5 mb-sm-4 mb-3">
            <span>C</span>heckout
        </h3>
        <?php 
				if(isset($_SESSION['dangnhap_home'])){
					echo '<p style="color:#000;">Xin chào bạn: '.$_SESSION['dangnhap_home'].'<a href="index.php?quanly=giohang&dangxuat=1">Đăng xuất</a></p>';
				}else{
					echo '';
				}
				?>
        <div class="checkout-right">
    <?php
    $sql_lay_gio_hang = mysqli_query($con, "SELECT * FROM tb_giohang ORDER BY giohang_id DESC");
    ?>
    <div class="table-responsive">
        <form action="" method="POST">
            <table class="timetable_sub">
                <thead>
                    <tr>
                        <th>SL No.</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    $total = 0;

                    while ($row_fetch_giohang = mysqli_fetch_array($sql_lay_gio_hang)) {
                        // Lấy số lượng và giá sản phẩm, đảm bảo kiểu số nguyên
                        $soluong = intval($row_fetch_giohang['soluong']);
                        $giasanpham = intval($row_fetch_giohang['giasanpham']);

                        // Tính tổng tiền cho từng sản phẩm
                        $subtotal = $soluong * $giasanpham;
                        $total += $subtotal;
                        $i++;
                    ?>
                    <tr class="rem1">
                        <td class="invert"><?php echo $i; ?></td>
                        <td class="invert-image">
                            <a href="single.html">
                                <img src="images/<?php echo htmlspecialchars($row_fetch_giohang['hinhanh']); ?>" alt=" " class="img-responsive">
                            </a>
                        </td>
                        <td class="invert">
                            <input type="number" min="1" name="soluong[]" value="<?php echo $soluong; ?>">
                            <input type="hidden" name="id_capnhat[]" value="<?php echo $row_fetch_giohang['product_id']; ?>">
                        </td>
                        <td class="invert"><?php echo htmlspecialchars($row_fetch_giohang['tensanpham']); ?></td>
                        <td class="invert"><?php echo number_format($giasanpham, 0) . '$'; ?></td>
                        <td class="invert"><?php echo number_format($subtotal, 0) . '$'; ?></td>
                        <td class="invert">
                            <a href="?quanly=giohang&xoa=<?php echo $row_fetch_giohang['product_id'] ?>">Delete</a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                    <tr>
                        <td colspan="7">Bill: <?php echo number_format($total, 0) . '$'; ?></td>
                    </tr>
                    <tr>
                        <td colspan="7"><input type="submit" class="btn btn-success" value="Cập nhật giỏ hàng" name="capnhatsoluong">
                        <?php
                        $sql_giohang_select = mysqli_query($con,"SELECT * FROM tb_giohang");
                        $count_giohang_select = mysqli_num_rows($sql_giohang_select);
                        
                        if(isset($_SESSION['dangnhap_home']) && $count_giohang_select>0){
                            while ($row_1=mysqli_fetch_array($sql_giohang_select)) {
  
                        ?>
                        <input type="hidden" name="thanhtoan_product_id[]" value="<?php echo $row_1['product_id'] ?>">
                        <input type="hidden" name="thanhtoan_soluong[]" value="<?php echo $row_1['soluong'] ?>">
                        <?php
                            }
                        ?>
                        <input type="submit" class="btn btn-primary" value="Thanh toán giỏ hàng" name="thanhtoandangnhap">

                        <?php
                        }
                        ?>
                    </td>
                        
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
</div>
        <?php
			if(!isset($_SESSION['dangnhap_home'])){ 
		?>
        <div class="checkout-left">
				<div class="address_form_agile mt-sm-5 mt-4">
					<h4 class="mb-sm-4 mb-3">Add a new Details</h4>
					<form action="" method="post" class="creditly-card-form agileinfo_form">
						<div class="creditly-wrapper wthree, w3_agileits_wrapper">
							<div class="information-wrapper">
								<div class="first-row">
									<div class="controls form-group">
										<input class="billing-address-name form-control" type="text" name="name" placeholder="Họ tên" required="">
									</div>
									<div class="w3_agileits_card_number_grids">
										<div class="w3_agileits_card_number_grid_left form-group">
											<div class="controls">
												<input type="text" class="form-control" placeholder="Số diện thoại" name="phone" required="">
											</div>
										</div>
										<div class="w3_agileits_card_number_grid_right form-group">
											<div class="controls">
												<input type="text" class="form-control" placeholder="Địa chỉ" name="address" required="">
											</div>
										</div>
									</div>
									<div class="controls form-group">
										<input type="text" class="form-control" placeholder="email" name="email" required="">
									</div>
                                    <div class="controls form-group">
										<input type="text" class="form-control" placeholder="Password" name="password" required="">
									</div>
                                    <div class="controls form-group">
                                        <textarea style="resize: none;" class="form-control" placeholder="Ghi chú" name="note" required=""></textarea>
									</div>
									<div class="controls form-group">
										<select class="option-w3ls" name="giaohang">
											<option>Hình thức thanh toán</option>
											<option value="1">Thanh toán ATM</option>
											<option value="0">Thanh toán khi nhận hàng</option>

										</select>
									</div>
								</div>
                                <?php
								$sql_lay_giohang = mysqli_query($con,"SELECT * FROM tb_giohang ORDER BY giohang_id DESC");
								while($row_thanhtoan = mysqli_fetch_array($sql_lay_giohang)){ 
								?>
									<input type="hidden" name="thanhtoan_product_id[]" value="<?php echo $row_thanhtoan['product_id'] ?>">
									<input type="hidden" name="thanhtoan_soluong[]" value="<?php echo $row_thanhtoan['soluong'] ?>">
								<?php
								} 
								?>
                                <input type="submit" name="thanhtoan" class="btn btn-success" style="width:20%" value="Thanh toán">
							</div>
						</div>
					</form>
				</div>
			</div>
    </div>
    <?php
    }
    ?>
</div>
<!-- //checkout page -->
