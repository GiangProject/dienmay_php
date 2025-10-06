<?php
if(isset($_GET['huydon'])&& isset($_GET['magiaodich']))
{
    $huydon = $_GET['huydon'];
    $magiaodich  =$_GET['magiaodich'];
}
else {
    $huydon="";
    $magiaodich="";
}
$sql_update_donhang = mysqli_query($con,"UPDATE tb_donhang set huydon ='$huydon' where mahang ='$magiaodich'");
$sql_update_giaodich = mysqli_query($con,"UPDATE tb_giaodich set huydon ='$huydon' where magiaodich ='$magiaodich'");

?>
<!-- top Products -->
<div class="ads-grid py-sm-5 py-4">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			<h3 class="tittle-w3l text-center mb-lg-5 mb-sm-4 mb-3">
			Xem đơn hàng</h3>
			<!-- //tittle heading -->
			<div class="row">
				<!-- product left -->
				<div class="agileinfo-ads-display col-lg-9">
					<div class="wrapper">
						<!-- first section -->
						<div class="product-sec1 px-sm-4 px-3 py-sm-5  py-3 mb-4">
							<div class="row">
			<div class="col-md-12">
				<?php
if (isset($_SESSION['dangnhap_home'])) {
    echo 'Đơn hàng của: ' . $_SESSION['dangnhap_home'];
}
?>

<div class="col-md-12">
    <h4>Liệt kê lịch sử đơn hàng</h4>
    <?php
    $id_khachhang = isset($_GET['khachhang']) ? $_GET['khachhang'] : '';
    $sql_select = mysqli_query($con, "SELECT * FROM tb_giaodich WHERE khachhang_id='$id_khachhang' GROUP BY magiaodich");
    ?>
    <table class="table table-bordered">
        <tr>
            <th>Thứ tự</th>
            <th>Mã giao dịch</th>
            <th>Ngày đặt</th>
            <th>Quản lý</th>
			<th>Tình trạng</th>
            <th>Yêu cầu huỷ</th>

        </tr>
        <?php
        $i = 0;
        while ($row_donhang = mysqli_fetch_array($sql_select)) {
            $i++;
        ?>
            <tr>
                <td><?php echo $i; ?></td>
                <td><?php echo $row_donhang['magiaodich']; ?></td>
                <td><?php echo $row_donhang['ngaythang']; ?></td>

                <td><a href="index.php?quanly=xemdonhang&khachhang=<?php echo $id_khachhang; ?>&magiaodich=<?php echo $row_donhang['magiaodich']; ?>">Xem chi tiết</a></td>
				<td>
	<?php
    if ($row_donhang['huydon']== 0) {
        ?>
        <a href="index.php?quanly=xemdonhang&khachhang=<?php echo $id_khachhang; ?>&magiaodich=<?php echo $row_donhang['magiaodich']; ?>&huydon=1">Yêu cầu huỷ</a>
        <?php
    } elseif ($row_donhang['huydon']== 1) {
        ?>
        <p>Đang chờ huỷ</p>
        <?php
    } else{
        echo 'Đã huỷ đơn';
        ?>
    
        <?php
    }
    ?>
    <?php
        }
    ?>

    </table>
</div>

<?php
if (isset($_GET['magiaodich'])) {
    $magiaodich = $_GET['magiaodich'];
    ?>
    <div class="col-md-12">
        <h4>Chi tiết đơn hàng</h4>
		<br>
        <?php
        $sql_select = mysqli_query($con, "SELECT * FROM tb_product, tb_giaodich WHERE tb_product.product_id = tb_giaodich.product_id AND tb_giaodich.magiaodich='$magiaodich' ORDER BY tb_product.product_id DESC");
        ?>
        <table class="table table-bordered">
            <tr>
                <th>Thứ tự</th>
                <th>Mã giao dịch</th>
                <th>Tên sản phẩm</th>
                <th>Số lượng</th>
                <th>Ngày đặt</th>
				

            </tr>
            <?php
            $i = 0;
            while ($row_donhang = mysqli_fetch_array($sql_select)) {
                $i++;
            ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_donhang['magiaodich']; ?></td>
                    <td><?php echo $row_donhang['product_name']; ?></td>
                    <td><?php echo $row_donhang['soluong']; ?></td>
                    <td><?php echo $row_donhang['ngaythang']; ?></td>

                </tr>
            <?php
            }
            ?>
        </table>
    </div>
<?php
}
?>

				</table>
			</div>


                            </div>


						</div>
						<!-- //first section -->
						
					</div>
				</div>
				<!-- //product left -->
				<!-- product right -->
			</div>
		</div>
	</div>
	<!-- //top products -->