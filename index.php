<?php
session_start();
include 'config.php';
include 'db.php';

trace_event("OPEN PAGE index_barang.php");

$kategoriQuery = db_query($conn, "SELECT * FROM kategori ORDER BY kategori ASC");
trace_event("RUN QUERY kategori list");

$selectedKategori = $_GET['kategori'] ?? 'all';
$search = $_GET['search'] ?? '';

trace_event("FILTER kategori=$selectedKategori search=$search");

$where = [];

if ($selectedKategori !== 'all') {
	$where[] = "b.kategori_id = '" . mysqli_real_escape_string($conn, $selectedKategori) . "'";
}

if (!empty($search)) {
	$where[] = "b.nama_barang LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
}

$whereSql = count($where) ? "WHERE " . implode(" AND ", $where) : "";

$sql = "
	SELECT 
		b.*, 
		k.kategori
	FROM tbl_barang b
	LEFT JOIN kategori k ON b.kategori_id = k.id
	$whereSql
	ORDER BY b.id ASC
";

$queryBarang = db_query($conn, $sql);
trace_event("RUN QUERY tbl_barang join kategori");
?>
<!DOCTYPE html>
<html>

<head>
	<title>Peminjaman Alat kebersihan Sekolah</title>
	<link rel="stylesheet" type="text/css" href="tambahan/bootstrap-4.1.3/dist/css/bootstrap.css">
	<link rel="stylesheet" type="text/css" href="tambahan/bootstrap-4.1.3/dist/css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="tambahan/font-awesome/css/font-awesome.css">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
</head>

<body>
	<header>
		<div class="navbar navbar-dark bg-dark shadow-sm">
			<div class="container">
				<a class="navbar-brand align-items-center" style="color:#fff;">
					<strong>Peminjaman Alat kebersihan Sekolah</strong>
				</a>
			</div>
		</div>
	</header>

	<main role="main">
		<section class="jumbotron text-center" style="background: #fff;">
			<div class="container">

				<?php if (isset($_SESSION['username'])) { 
					$username = $_SESSION['username'];
					trace_event("SESSION ACTIVE username=$username");
				?>
				<h1 class="jumbotron-heading" style="font-size: 36px; font-weight: bold;">
					Selamat Datang,
					<?= htmlspecialchars($username); ?> 👋
				</h1>

				<p style="margin-bottom: 5px;">
					Yuk, manfaatkan fasilitas ini untuk meminjam alat kebersihan sekolah dengan mudah.
				</p>
				<p style="margin-bottom: 5px;">
					Bersama, kita bisa membuat sekolah lebih bersih dan nyaman untuk semua.
				</p>
				<p style="margin-bottom: 20px;">
					Pilih barang yang ingin dipinjam dari daftar barang di bawah.
				</p>

				<div class="btn-group" style="margin-top: 15px;">
					<a href="data-request.php?username=<?= $username; ?>" class="btn btn-warning">
						<i class="fa fa-question"></i> Permintaan Peminjaman
					</a>
					<a href="pemberitahuan.php?username=<?= $username; ?>" class="btn btn-info">
						<i class="fa fa-globe"></i> Pemberitahuan
					</a>
					<a href="barang-dipinjam.php?username=<?= $username; ?>" class="btn btn-primary">
						<i class="fa fa-shopping-cart"></i> Barang Dipinjam
					</a>
					<a href="barang-dikembalikan.php?username=<?= $username; ?>" class="btn btn-success">
						<i class="fa fa-check"></i> Barang Dikembalikan
					</a>
					<a href="logout.php" class="btn btn-danger btn-sm">
						<i class="fa fa-sign-out"></i> Logout
					</a>
				</div>

				<?php } else { 
					trace_event("SESSION EMPTY (GUEST)");
				?>
				<h1 class="jumbotron-heading" style="font-style: italic;">
					Daftar Barang
				</h1>
				<?php } ?>

			</div>

		</section>

		<div class="album py-5 bg-light">
			<div class="container">
				<div class="row">

					<div class="col-12 mb-4">
						<div class="card shadow-sm">
							<div class="card-body">
								<form method="GET">
									<div class="form-row align-items-end">

										<div class="col-md-4 mb-2">
											<label><b>Kategori</b></label>
											<select name="kategori" class="form-control">
												<option value="all">Semua Kategori</option>
												<?php
												mysqli_data_seek($kategoriQuery, 0);
												while ($kat = mysqli_fetch_assoc($kategoriQuery)) { ?>
												<option value="<?= $kat['id']; ?>" <?=($selectedKategori==$kat['id'])
													? 'selected' : '' ; ?>>
													<?= $kat['kategori']; ?>
												</option>
												<?php } ?>
											</select>
										</div>

										<div class="col-md-5 mb-2">
											<label><b>Cari Barang</b></label>
											<input type="text" name="search" class="form-control"
												placeholder="Cari nama barang..."
												value="<?= htmlspecialchars($search); ?>">
										</div>

										<div class="col-md-3 mb-2">
											<button class="btn btn-primary btn-block">
												<i class="fa fa-filter"></i> Filter
											</button>
										</div>

									</div>
								</form>
							</div>
						</div>
					</div>

					<?php if (mysqli_num_rows($queryBarang) == 0) { 
						trace_event("RESULT EMPTY tbl_barang");
					?>
					<div class="col-12 text-center text-muted">
						Data barang tidak ditemukan.
					</div>
					<?php } ?>

					<?php while ($data = mysqli_fetch_assoc($queryBarang)) { ?>
					<div class="col-md-4">
						<div class="card mb-4 shadow-sm">
							<img src="assets/img/uploads/<?= $data['gambar_barang']; ?>" class="card-img-top"
								style="height:250px; object-fit:cover;">

							<div class="card-body">
								<p class="card-text mb-1">
									<strong>
										<?= $data['nama_barang']; ?>
									</strong><br>
									<small class="text-muted">
										Kategori:
										<?= $data['kategori'] ?? '-'; ?>
									</small>
								</p>

								<a href="proses-pinjam.php?id_barang=<?= $data['id']; ?>"
									class="btn btn-outline-info btn-sm">
									Pinjam
								</a>
							</div>
						</div>
					</div>
					<?php } ?>

				</div>
			</div>
		</div>
		</div>
	</main>

	<footer>
		<div class="bg-dark py-4 text-white mt-5">
			<div class="container">
				<div class="row">
					<div class="col-sm-8">
						<h4>Tentang Kami</h4>
						<p>Peminjaman Alat kebersihan Sekolah adalah aplikasi berbasis web yang dibuat
							untuk mempermudah penanganan sarana & prasarana serta menyesuaikan
							dengan perkembangan Teknologi Informasi.</p>
					</div>
					<div class="col-sm-4">
						<h4>Kontak</h4>
						<p>
							<i class="fa fa-phone"></i> 08123456789<br>
							<i class="fa fa-envelope"></i> email@email.com
						</p>
						<?php if (!isset($_SESSION['username'])) { ?>
						<h4>Login</h4>
						<form action="proses-login.php" method="post">
							<input class="form-control mb-2" name="username" placeholder="Username">
							<input class="form-control mb-2" type="password" name="password" placeholder="Password">
							<button type="submit" name="login" class="btn btn-primary btn-sm">
								<i class="fa fa-sign-in"></i> Login
							</button>
							<span class="text-muted"> Tidak punya akun? </span>
							<a href="register.php" class="text-light">Daftar</a>
						</form>
						<?php } ?>
					</div>
				</div>
				<hr class="bg-white">
				<div class="text-center">
					&copy;
					<?php echo date("Y"); ?> bapaknyasiudin12. All rights reserved.
				</div>
			</div>
		</div>
	</footer>

	<script type="text/javascript" src="tambahan/jquery/dist/jquery.min.js"></script>
	<script type="text/javascript" src="tambahan/bootstrap-4.1.3/dist/js/bootstrap.js"></script>
	<script type="text/javascript" src="tambahan/bootstrap-4.1.3/dist/js/bootstrap.min.js"></script>
</body>

</html>
