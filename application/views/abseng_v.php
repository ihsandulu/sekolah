<!doctype html>
<html>

<head>
	<?php
	require_once("meta.php"); ?>
	<style>
		.absensi {
			border-radius: 5px;
			border: #FFCCCC solid 3px !important;
			background-color: #EDE2EF !important;
			color: #000 !important;
			padding: 10px;
			text-align: center;
			height: 100px;
		}

		.absensi:hover {
			border: #FFCCCC solid 3px !important;
			background-color: #BB93C8 !important;
			color: #000 !important;
			text-decoration: none;
		}

		.uabsensi {
			border-radius: 5px;
			border: #EBEBEB solid 3px !important;
			background-color: #CCCCCC !important;
			color: #000 !important;
			padding: 10px;
			text-align: center;
			height: 100px;
		}

		.uwabsensi {
			border-radius: 5px;
			border: #EBEBEB solid 3px !important;
			background-color: #CCCCCC !important;
			color: #000 !important;
			padding: 10px;
			text-align: center;
		}

		.uabsensi:hover {
			border: #EBEBEB solid 3px !important;
			background-color: #666666 !important;
			color: #FFF !important;
			text-decoration: none;
		}

		.absensiisi {
			font-size: 18px;
			font-weight: bold;
			text-shadow: white 1px 1px;
			text-decoration: none;
			position: relative;
			left: 50%;
			top: 50%;
			transform: translate(-50%, -50%);
		}

		.wabsensiisi {
			font-size: 18px;
			font-weight: bold;
			text-shadow: white 1px 1px;
			text-decoration: none;
			position: relative;
		}

		.action {
			position: absolute;
			left: -0px;
			bottom: 0px;
			height: 35%;
			/*text-align:right;*/
		}

		.displaynone {
			display: none;
		}

		.displayinline {
			display: inline;
		}
	</style>
</head>

<body class="no-skin">
	<?php
	require_once("header.php");
	?>
	<div class="main-content">
		<div class="main-content-inner">
			<div class="breadcrumbs ace-save-state" id="breadcrumbs">
				<ul class="breadcrumb">
					<li>
						<i class="ace-icon fa fa-home home-icon"></i>
						<a href="<?= site_url(); ?>">Home</a>
					</li>
					<li class="active">Attendance</li>
				</ul><!-- /.breadcrumb -->


			</div>
			<div class="page-content">

				<div class="page-header">
					<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:18px; font-weight:bold;">
						<?php if ($_GET["type"] == 1) {
							$type = "Masuk";
						} else {
							$type = "Pulang";
						} ?>
						Absensi Guru: <span style="color:<?= $_GET["color"]; ?> ;"><?= $type; ?></span>
					</div>
				</div>

				<div class="row">
					<div class="col-xs-12 col-md-12 col-lg-12" style="padding:50px;">
						<div class="col-md-6" style="padding:50px; border-right:#d7d7d7 solid 1px;">
							<form class="form-inline" action="" onsubmit="return submitHandler()">
								<div class="form-group">
									<label for="nik">Scan NIK/NIP di sini:</label>
									<input autofocus width="50" type="nik" class="form-control" id="nik" onChange="qrcodeguru(this.value);">
								</div>
								<button type="button" class="btn btn-default">Submit</button>
							</form>
						</div>
						<div class="col-md-6" style="padding:50px;" align="center">
							<div id="status" align="center" style="font-size:20px;"></div>
							<img style="border:none; width:191px; height:191px; display:none;" id="tampilqrcode" />
							<div id="statuswa" align="center" style="font-size:30px;"></div>
						</div>
						<script>
							tableguru();
							var submitHandler = function() {
								// do stuff
								return false;
							}

							function tableguru() {
								$.get("<?= base_url("api/tableabsenguru"); ?>")
									.done(function(data) {
										$("#tableabsen").html(data);
									});
							}
						</script>


						<script>
							function qrcodeguru(nik) {
								$("#tampilqrcode").attr("src", "");
								// alert("<?= base_url("api/absenguruhapi"); ?>?nik=" + nik + "&type=<?= $_GET["type"]; ?>");
								$.get("<?= base_url("api/absenguruhapi"); ?>", {
										nik: nik,
										type: '<?= $_GET["type"]; ?>'
									})
									.done(function(data) {
										// alert(data.name+','+data.typename+','+data.datetime+','+data.number+','+data.id);
										$("#status").html(data.message);
										if (data.success == 1) {
											$("#tampilqrcode").show();
											$("#tampilqrcode").attr("src", data.url);
											$("#status").css("color", "green");
											$("#status").css("font-size", "25px");
											// alert(data.name+','+data.typename+','+data.datetime+','+data.number+','+data.id);
											setTimeout(() => {
												tableguru();
											}, 1000);											
										} else {
											$("#status").css("color", "red");
											$("#tampilqrcode").hide();
										}
									}).fail(function(xhr, status, error) {
										alert("FAIL : " + error);
									});
								$("#nik").val("");
							}

							function hapusabsengh(absengh_id) {
								let konfirmasi = confirm("Apakah anda yakin akan menghapus data ini ?");
								if (!konfirmasi) {
									return false;
								}
								// alert("<?= base_url("api/hapusabsengh"); ?>?absengh_id=" + absengh_id);
								$.get("<?= base_url("api/hapusabsengh"); ?>", {
										absengh_id: absengh_id
									})
									.done(function(data) {
										alert(data);
										tableguru();
									});
							}
						</script>
						<div id="listsiswa-belumabsen" class="panel-body" style="padding-bottom:40px;">





						</div>
					</div>
				</div>

				<hr />
				<h4><strong><i class="fa fa-users" style="color:#0000CC;"></i> Attendance <?= date("d M Y"); ?></strong></h4>
				<div class="row">
					<div class="col-xs-12 col-md-12 col-lg-12">
						<div class="panel panel-default">
							<div id="tableabsen" class="panel-body" style="padding-bottom:40px;">





							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	<!-- /#wrap -->
	<?php require_once("footer.php"); ?>


</body>

</html>