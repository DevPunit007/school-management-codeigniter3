<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>School List</title>

	<style type="text/css">

	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
		background-color: #fff;
		margin: 40px;
		font: 13px/20px normal Helvetica, Arial, sans-serif;
		color: #4F5155;
	}

	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
		text-decoration: none;
	}

	a:hover {
		color: #97310e;
	}

	h1 {
		color: #444;
		background-color: transparent;
		border-bottom: 1px solid #D0D0D0;
		font-size: 19px;
		font-weight: normal;
		margin: 0 0 14px 0;
		padding: 14px 15px 10px 15px;
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 12px;
		background-color: #f9f9f9;
		border: 1px solid #D0D0D0;
		color: #002166;
		display: block;
		margin: 14px 0 14px 0;
		padding: 12px 10px 12px 10px;
	}

	#body {
		margin: 0 15px 0 15px;
		min-height: 96px;
	}

	p {
		margin: 0 0 10px;
		padding:0;
	}

	p.footer {
		text-align: right;
		font-size: 11px;
		border-top: 1px solid #D0D0D0;
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
	}

	#container {
		margin: 10px;
		border: 1px solid #D0D0D0;
		box-shadow: 0 0 8px #D0D0D0;
	}
    table{
        width: 100%;
    }
    table,td,th{
        border: 1px solid #000;
        text-align: center;
        
    }
	</style>
</head>
<body>

<div id="container">
	<h1>List of all schools</h1>

	<div id="body" style="justify-self: anchor-center;">
        <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
                <?php foreach($schools as $school){ ?>
                    <tr>
                        <td> <?php echo $school->name; ?> </td>
                        <td> <?php echo $school->email; ?> </td>
                        <td> <?php echo $school->phone; ?> </td>
                        <td>
                            <a href="<?= base_url('index.php/school/add') ?>">
                                <button>Add</button>
                            </a>

                            <a href="<?php echo site_url('school/edit/'.$school->id); ?>">
                                <button>Edit</button>
                            </a>
                            <a href="<?php echo site_url('school/delete/'.$school->id); ?>" onclick="return confirm('are you sure ?')">
                                <button>Delete</button>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
