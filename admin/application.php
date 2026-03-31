<?php include "includes/header.php"; ?>

<?php
// Fetch subcat items for dropdown
$subcatItems = getAll('subcat');
$categories = [];
foreach ($subcatItems as $item) {
    // Get gallery info for this subcat to show full path
    $galleryItem = getById('gallery', $item['gid']);
    $galleryName = $galleryItem ? $galleryItem['name'] . ' (' . $galleryItem['catId'] . ')' : 'N/A';
    $categories[$item['id']] = $item['name'] . ' - ' . $galleryName;
}

// Handle Add
if (isset($_POST['add'])) {
    $sid = mysqli_real_escape_string($link, $_POST['sid']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    // Handle file upload
    $imgUrl = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/application/";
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
    
    $query = "INSERT INTO application (imgUrl, sid, name) VALUES ('$imgUrl', '$sid', '$name')";
    mysqli_query($link, $query);
    header("Location: application.php");
    exit();
}

// Handle Edit
if (isset($_POST['edit'])) {
    $id = mysqli_real_escape_string($link, $_POST['id']);
    $sid = mysqli_real_escape_string($link, $_POST['sid']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    // Get existing data
    $existing = getById('application', $id);
    $imgUrl = $existing['imgUrl'];
    
    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/application/";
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
    
    $query = "UPDATE application SET imgUrl='$imgUrl', sid='$sid', name='$name' WHERE id=$id";
    mysqli_query($link, $query);
    header("Location: application.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($link, $_GET['delete']);
    $existing = getById('application', $id);
    
    // Delete image file
    if (!empty($existing['imgUrl']) && file_exists($existing['imgUrl'])) {
        unlink($existing['imgUrl']);
    }
    
    $query = "DELETE FROM application WHERE id=$id";
    mysqli_query($link, $query);
    header("Location: application.php");
    exit();
}

// Get data for edit
$editData = null;
if (isset($_GET['edit'])) {
    $editData = getById('application', $_GET['edit']);
}
?>

<h2>Application Management</h2>

<!-- Add/Edit Form -->
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title"><?php echo $editData ? 'Edit' : 'Add New'; ?> Application Item</h3>
    </div>
    <div class="panel-body">
        <form method="POST" enctype="multipart/form-data">
            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label for="sid">SubCategory:</label>
                <select class="form-control" id="sid" name="sid" required>
                    <option value="">Select SubCategory</option>
                    <?php foreach ($categories as $key => $value): ?>
                        <option value="<?php echo $key; ?>" 
                                <?php echo ($editData && $editData['sid'] == $key) ? 'selected' : ''; ?>>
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
                <a href="application.php" class="btn btn-default">Cancel</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Data Table -->
<div class="panel panel-default">
    <div class="panel-heading">
        <h3 class="panel-title">Application Items</h3>
    </div>
    <div class="panel-body">
        <table class="table table-striped table-bordered" id="sorted">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>SubCategory</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $data = getAll('application');
                foreach ($data as $row):
                    // Get subcat item for this application
                    $subcatItem = getById('subcat', $row['sid']);
                    if ($subcatItem) {
                        // Get gallery item for this subcat
                        $galleryItem = getById('gallery', $subcatItem['gid']);
                        $subcatDisplay = htmlspecialchars($subcatItem['name']);
                        if ($galleryItem) {
                            $subcatDisplay .= ' - ' . htmlspecialchars($galleryItem['name'] . ' (' . $galleryItem['catId'] . ')');
                        }
                    } else {
                        $subcatDisplay = 'N/A';
                    }
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $subcatDisplay; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <?php if (!empty($row['imgUrl'])): ?>
                            <img src="<?php echo $row['imgUrl']; ?>" alt="Image" style="max-width: 100px; max-height: 100px;">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="application.php?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="javascript:void(0);" onclick="navConfirm('application.php?delete=<?php echo $row['id']; ?>')" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>

