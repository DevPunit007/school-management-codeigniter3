<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Welcome to School Management</title>

	<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
</head>
<body>

<div id="container">
	<h5>Login here</h5>

	<div id="body">
        <form action="<?php echo site_url('login/checkLogin'); ?>" method="post">
            <p>
                <label for="">Email*</label><br>
                <input type="email" name="email" required>
            </p>
            <p>
                <label for="">Password*</label><br>
                <input type="password" name="password" required>
            </p>
            <p>
                <button type="submit"> login </button>
            </p>
        </form>
	</div>

</div>

</body>
</html>
