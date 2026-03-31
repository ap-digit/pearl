<?php
	$link = mysqli_connect("localhost", "pearlmarble", "pearlmarble@123");
	mysqli_select_db($link, "pearlmarble");
	mysqli_query($link, "SET CHARACTER SET utf8");
?>

<!-- pearlmarble@123 -->