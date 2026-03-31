<?php
/**
 * Gallery Helper Functions
 * Functions to fetch and manage gallery images by category
 */

/**
 * Fetch gallery images for a specific category
 * @param string $category - Category name (Marble, Quartzite, Onyx, etc.)
 * @return array - Array of gallery images with proper paths
 */
function getGalleryByCategory($category) {
    global $link;
    
    $category = mysqli_real_escape_string($link, $category);
    $query = "SELECT * FROM gallery WHERE catId = '$category' ORDER BY id ASC";
    $galleryImages = qSELECT($query);
    
    // Add admin path prefix to image URLs
    foreach ($galleryImages as &$img) {
        if (!empty($img['imgUrl'])) {
            // Check if path already starts with 'admin/' or is absolute URL
            if (strpos($img['imgUrl'], 'admin/') !== 0 && strpos($img['imgUrl'], 'http') !== 0) {
                $img['imgUrl'] = 'admin/' . $img['imgUrl'];
            }
        }
    }
    unset($img); // Break reference
    
    // If no images, use placeholder
    if (empty($galleryImages)) {
        $placeholderText = urlencode($category . ' Gallery');
        $galleryImages = [
            ['imgUrl' => 'https://placehold.co/600x400/E5E5E5/666666?text=' . $placeholderText, 'id' => 0]
        ];
    }
    
    return $galleryImages;
}

/**
 * Get first collection image for a category
 * @param string $category - Category name
 * @return string - Image URL or placeholder
 */
function getCollectionImageByCategory($category) {
    global $link;
    
    $category = mysqli_real_escape_string($link, $category);
    $query = "SELECT imgUrl FROM collection WHERE category = '$category' LIMIT 1";
    $result = qSELECT($query);
    
    if (!empty($result) && !empty($result[0]['imgUrl'])) {
        $imgUrl = $result[0]['imgUrl'];
        // Check if path already starts with 'admin/' or is absolute URL
        if (strpos($imgUrl, 'admin/') !== 0 && strpos($imgUrl, 'http') !== 0) {
            $imgUrl = 'admin/' . $imgUrl;
        }
        return $imgUrl;
    }
    
    // Return placeholder
    $placeholderText = urlencode($category);
    return 'https://placehold.co/600x400/E5E5E5/666666?text=' . $placeholderText;
}
?>

