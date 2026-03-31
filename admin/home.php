<?php
		include "includes/header.php";
		?>
		<table class="table table-striped">
		<tr>
		<th class="not">Table</th>
		<th class="not">Entries</th>
		</tr>
		
				<tr>
					<td><a href="collection.php">Collection</a></td>
					<td><?=counting("collection", "id")?></td>
				</tr>
				
				<tr>
					<td><a href="gallery.php">Category</a></td>
					<td><?=counting("gallery", "id")?></td>
				</tr>
				
				<tr>
					<td><a href="collection-cat.php">SubCategory</a></td>
					<td><?=counting("subcat", "id")?></td>
				</tr>
                    
				<tr>
					<td><a href="application.php">application</a></td>
					<td><?=counting("application", "id")?></td>
				</tr>
                    
				
			
				</table>
			<?php include "includes/footer.php";?>
			