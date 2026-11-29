<!doctype html>
<!--[if IE 9 ]><html class="ie9" lang="en"><![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--><html lang="en"><!--<![endif]-->
<head>
		<title>Online Bakery</title>
		<meta charset="utf-8"/>
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
    	<!--stylesheet include-->
		<link rel="stylesheet" type="text/css" media="all" href="css/bootstrap.min.css"/>
		<link rel="stylesheet" type="text/css" media="all" href="css/camera.css"/>
		<link rel="stylesheet" type="text/css" media="all" href="css/owl.carousel.css"/>
		<link rel="stylesheet" type="text/css" media="all" href="css/owl.transitions.css"/>
		<link rel="stylesheet" type="text/css" media="all" href="css/jquery.custom-scrollbar.css"/>
		<link rel="stylesheet" type="text/css" media="all" href="css/style.css"/>
		<!--font include-->
		<link href="css/font-awesome.min.css" rel="stylesheet"/>
		<script src="js/modernizr.js"></script>
        <?php
        require_once "adminhelper.php";
        $helper = new AdminHelper();
        
        $task = $_REQUEST['task'];
        $id = $_REQUEST['id'];
        $msg = '';
        
        if($_POST)
        {
            $r = $helper->updateOrderStatus();
            
            if($r)
            {
                $msg = 'Order Status Updated';
            }
            else
            {
                $msg = 'Order Status Not Updated';
            }
        }
        
        $db = new Database();
        $db->open();
        
        $sql    = "SELECT a.*, b.name, b.mobileno, b.address FROM `orders` as a 
                   LEFT JOIN `users` as b ON a.user_id = b.id 
                   WHERE a.id = ".$id." ORDER BY a.id DESC";
        $result = $db->query($sql);
        $order_info    = $db->fetchobject($result);
        ?>
        <script type="text/javascript">
        function validate_form()
        {
            var status = document.getElementById('status').value;
            
            if(status == '')
            {
                alert('Please select status');
                return false;
            }
        }
        </script>
	</head>

	<body>

		<div class="wide_layout relative w_xs_auto">

		    <?php
            require_once "header.php";
            ?>
			<!--breadcrumbs-->

			<section class="breadcrumbs">

				<div class="container">

					<ul class="horizontal_list clearfix bc_list f_size_medium">

						<li class="m_right_10 current"><a href="#" class="default_t_color">Home<i class="fa fa-angle-right d_inline_middle m_left_10"></i></a></li>

						<li><a href="#" class="default_t_color">Order Details</a></li>

					</ul>

				</div>

			</section>

			<!--content-->
			<div class="page_content_offset">
				<div class="container">
					<div class="row clearfix">
						<!--left content column-->
						<section class="col-lg-12 col-md-12 col-sm-12" style="min-height: 380px;">
							<div class="row clearfix">
								<div class="col-lg-12 col-md-12 col-sm-12 m_xs_bottom_30">
                                    <h1 class="pull-left">Order Details</h1>                                    
                                    <br class="clearfix" style="clear:both"/>
                                    <br />
                                    <?php
                                    if($msg!='')
                                    {
                                        echo $msg;
                                    }
                                    ?>
                                    <br />
								    <ul>
    									<li class="clearfix m_bottom_15">
    										<div class="f_left half_column">
    											<label for="cf_name" class="d_inline_b m_bottom_5">Name</label>
                                                <p><?php echo $order_info->name;?></p>
                                            </div>
                                        </li>
                                        <li class="clearfix m_bottom_15">
    										<div class="f_left half_column">
    											<label for="cf_name" class="d_inline_b m_bottom_5">Mobile No.</label>
                                                <p><?php echo $order_info->mobileno;?></p>
                                            </div>
                                        </li>
                                        <li class="clearfix m_bottom_15">
    										<div class="f_left half_column">
    											<label for="cf_name" class="d_inline_b m_bottom_5">Address</label>
                                                <p><?php echo $order_info->address;?></p>
                                            </div>
                                        </li>
                                    </ul>
                                    <?php
                                    $sql    = "SELECT a.*, b.product_name FROM `order_items` as a 
                                               LEFT JOIN `products` as b ON a.product_id = b.id 
                                               WHERE a.order_id = ".$id." ORDER BY a.id DESC";
                                    $result = $db->query($sql);
                                    if($result)
                                    {
                                    
                                        ?>
                                        <table class="table table-bordered">
                                        <tr>
                                            <th width="5%">Sr. No.</th>
                                            <th>Product Name</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Sub Total</th>
                                        </tr>
                                        <?php
                                        $total = 0;
                                        if($result)
                                        {
                                            $i=1;
                                            while($row = $db->fetcharray($result))
                                            {
                                                ?>
                                                <tr>
                                                    <td><?php echo $i;?></td>
                                                    <td><?php echo $row['product_name'];?></td>
                                                    <td><?php echo $row['qty'];?></td>
                                                    <td><?php echo $row['price'];?></td>
                                                    <td><?php echo $row['qty']*$row['price'];?></td>
                                                </tr>
                                                <?php
                                                $total += $row['qty']*$row['price'];
                                                $i++;
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td colspan="4">Total</td>
                                            <td><?php echo $total;?></td>
                                        </tr>
                                        </table>
                                        <?php   
                                    }
                                    ?>
                                    <form method="post" onsubmit="return validate_form();" enctype="multipart/form-data">
                                        <ul>
											<li class="clearfix m_bottom_15">
												<div class="f_left ">
													<label for="cf_name" class="required d_inline_b m_bottom_5">Status</label>
													<select name="status" id="status" class="full_width r_corners">
                                                        <option value="0" <?php echo ($order_info->status == 0) ? 'selected="selected"' : '';?>>Order Received</option>
                                                        <option value="1" <?php echo ($order_info->status == 1) ? 'selected="selected"' : '';?>>Shipped</option>
                                                        <option value="2" <?php echo ($order_info->status == 2) ? 'selected="selected"' : '';?>>Delivered</option>
                                                        <option value="3" <?php echo ($order_info->status == 3) ? 'selected="selected"' : '';?>>Cancelled</option>
                                                    </select>
												</div>
											</li>
                                            <li>
                                                <input type="hidden" name="id" value="<?php echo $id;?>" />
												<button class="button_type_4 bg-theme r_corners mw_0 tr_all_hover color_light">Save Status</button>
											</li>
                                        </ul>
                                    </form>                                    
								</div>

							</div>

						</section>

						
					</div>

				</div>

			</div>

			<!--markup footer-->

			<?php
            require_once "footer.php";
            ?>
			</section>

		</div>

		<button class="t_align_c r_corners tr_all_hover type_2 animate_ftl" id="go_to_top"><i class="fa fa-angle-up"></i></button>

		<!--scripts include-->

		<script src="js/jquery-2.1.0.min.js"></script>

		<script src="js/jquery-ui.min.js"></script>

		<script src="js/retina.js"></script>

		<script src="js/waypoints.min.js"></script>

		<script src="js/jquery.isotope.min.js"></script>

		<script src="js/owl.carousel.min.js"></script>

		<script src="js/jquery.custom-scrollbar.js"></script>

		<script src="js/scripts.js"></script>

	</body>
</html>