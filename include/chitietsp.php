<?php
    if(isset($_GET['id'])){
        $id=$_GET['id'];
    }else{
        $id= '';
    }
    $sql_chitiet= mysqli_query($con,"SELECT* FROM tb_product WHERE product_id='$id'")
?>
<!-- page -->
<div class="services-breadcrumb">
		<div class="agile_inner_breadcrumb">
			<div class="container">
				<ul class="w3_short">
					<li>
						<a href="index.php">Home</a>
						<i>|</i>
					</li>
					<li>Single Product 1</li>
				</ul>
			</div>
		</div>
	</div>
	<!-- //page -->
    <?php
        while($row_chitiet=mysqli_fetch_array($sql_chitiet)){
    ?>
	<!-- Single Page -->
	<div class="banner-bootom-w3-agileits py-5">
		<div class="container py-xl-4 py-lg-2">
			<!-- tittle heading -->
			<!-- //tittle heading -->
			<div class="row">
				<div class="col-lg-5 col-md-8 single-right-left ">
					<div class="grid images_3_of_2">
						<div class="flexslider">
							<ul class="slides">
                                <li data-thumb="images/<?php echo $row_chitiet['product_image'] ?>">
									<div class="thumb-image">
										<img src="images/<?php echo $row_chitiet['product_image'] ?>" data-imagezoom="true" class="img-fluid" alt=""> </div>
								</li>
								
							</ul>
							<div class="clearfix"></div>
						</div>
					</div>
				</div>

				<div class="col-lg-7 single-right-left simpleCart_shelfItem">
					<h3 class="mb-3"><?php echo $row_chitiet['product_name'] ?></h3>
					<p class="mb-3">
						<span class="item_price"><?php echo $row_chitiet['product_sale']?></span>
						<del class="mx-2 font-weight-light"><?php echo $row_chitiet['product_sale'] ?></del>
						<label>Free delivery</label>
					</p>
					<div class="product-single-w3l">
						<p>
                        <?php echo $row_chitiet['product_detail'] ?><br><br>
                        <?php echo $row_chitiet['product_describe'] ?>
                        </p>
					</div>
					<div class="occasion-cart">
						<div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
							<form action="?quanly=giohang" method="post">
								<fieldset>

									<input type="hidden" name="tensanpham" value="<?php echo $row_chitiet['product_name']; ?>" />
									<input type="hidden" name="product_id" value="<?php echo $row_chitiet['product_id']; ?>" />
									<input type="hidden" name="giasanpham" value="<?php echo $row_chitiet['product_sale']; ?>" />
									<input type="hidden" name="hinhanh" value="<?php echo $row_chitiet['product_image']; ?>" />
									<input type="hidden" name="soluong" value="1" />
									<input type="submit" name="themgiohang" value="Add to cart" class="button" />
								</fieldset>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
    <?php
        }
    ?>
	<!-- //Single Page -->