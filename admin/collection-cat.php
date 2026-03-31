<?php include "includes/header.php"; ?>

<?php
// Fetch categories from gallery table
$galleryItems = getAll('gallery');
$categories = [];
foreach ($galleryItems as $item) {
    $categories[$item['id']] = $item['name'] . ' (' . $item['catId'] . ')';
}

// Handle Add
if (isset($_POST['add'])) {
    $gid = mysqli_real_escape_string($link, $_POST['gid']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    // Handle file upload
    $imgUrl = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/subcat/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $imgUrl = $target_file;
            }
        }
    }
    
    $query = "INSERT INTO subcat (imgUrl, gid, name) VALUES ('$imgUrl', '$gid', '$name')";
    mysqli_query($link, $query);
    header("Location: collection-cat.php");
    exit();
}

// Handle Edit
if (isset($_POST['edit'])) {
    $id = mysqli_real_escape_string($link, $_POST['id']);
    $gid = mysqli_real_escape_string($link, $_POST['gid']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    // Get existing data
    $existing = getById('subcat', $id);
    $imgUrl = $existing['imgUrl'];
    
    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/subcat/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Delete old image if exists
            if (!empty($imgUrl) && file_exists($imgUrl)) {
                unlink($imgUrl);
            }
            
            $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $imgUrl = $target_file;
            }
        }
    }
    
    $query = "UPDATE subcat SET imgUrl='$imgUrl', gid='$gid', name='$name' WHERE id=$id";
    mysqli_query($link, $query);
    header("Location: collection-cat.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($link, $_GET['delete']);
    $existing = getById('subcat', $id);
    
    // Delete image file
    if (!empty($existing['imgUrl']) && file_exists($existing['imgUrl'])) {
        unlink($existing['imgUrl']);
    }
    
    $query = "DELETE FROM subcat WHERE id=$id";
    mysqli_query($link, $query);
    header("Location: collection-cat.php");
    exit();
}

// Get data for edit
$editData = null;
if (isset($_GET['edit'])) {
    $editData = getById('subcat', $_GET['edit']);
}
?>

<h2>SubCategory Management</h2>

<!-- Add/Edit Form -->
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title"><?php echo $editData ? 'Edit' : 'Add New'; ?> SubCategory Item</h3>
    </div>
    <div class="panel-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="gid">Collection (Category):</label>
                <select class="form-control" id="gid" name="gid" required>
                    <option value="">Select Collection</option>
                    <?php foreach ($categories as $key => $value): ?>
                        <option value="<?php echo $key; ?>" 
                                <?php echo ($editData && $editData['gid'] == $key) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($value); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $editData ? htmlspecialchars($editData['name']) : ''; ?>" required>
            </div>

            <div class="form-group">
                <label for="image">Image:</label>
                <?php if ($editData && !empty($editData['imgUrl'])): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="<?php echo $editData['imgUrl']; ?>" alt="Current Image" style="max-width: 200px; max-height: 200px;">
                        <p><small>Current Image</small></p>
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" 
                       <?php echo !$editData ? 'required' : ''; ?>>
                <small class="form-text text-muted">Allowed formats: JPG, JPEG, PNG, GIF, WEBP</small>
            </div>
            
            <button type="submit" name="<?php echo $editData ? 'edit' : 'add'; ?>" class="btn btn-primary">
                <?php echo $editData ? 'Update' : 'Add'; ?> Item
            </button>
            <?php if ($editData): ?>
                <a href="collection-cat.php" class="btn btn-default">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Data Table -->
<div class="panel panel-default">
    <div class="panel-heading">
        <h3 class="panel-title">SubCategory Items</h3>
    </div>
    <div class="panel-body">
        <table class="table table-striped table-bordered" id="sorted">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Collection (Category)</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = getAll('subcat');
                foreach ($data as $row):
                    // Get gallery item for this subcat
                    $galleryItem = getById('gallery', $row['gid']);
                    $categoryDisplay = $galleryItem ? htmlspecialchars($galleryItem['name'] . ' (' . $galleryItem['catId'] . ')') : 'N/A';
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $categoryDisplay; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <?php if (!empty($row['imgUrl'])): ?>
                            <img src="<?php echo $row['imgUrl']; ?>" alt="Image" style="max-width: 100px; max-height: 100px;">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="collection-cat.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="javascript:void(0);" onclick="navConfirm('collection-cat.php?delete=<?php echo $row['id']; ?>')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>

