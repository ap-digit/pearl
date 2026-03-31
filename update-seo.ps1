# PowerShell script to update SEO meta tags for all HTML files

$htmlFiles = @(
    @{
        file = "granite.php"
        title = "Premium Granite Collection - Pearl Marble | High-Quality Granite Stones Bangalore"
        description = "Discover Pearl Marble's premium granite collection. High-quality granite stones perfect for countertops, flooring, and exterior applications. Expertly processed at our Jigani facility."
        keywords = "granite collection, premium granite, granite supplier Bangalore, granite countertops, granite flooring, natural granite, granite stones"
    },
    @{
        file = "onyx.php"
        title = "Exotic Onyx Collection - Pearl Marble | Unique Onyx Stones Bangalore"
        description = "Explore Pearl Marble's exotic onyx collection. Unique onyx stones with stunning patterns and colors. Perfect for luxury interiors and feature walls."
        keywords = "onyx collection, exotic onyx, onyx stones, luxury onyx, onyx supplier Bangalore, natural onyx, onyx patterns"
    },
    @{
        file = "travertine.php"
        title = "Natural Travertine Collection - Pearl Marble | Elegant Travertine Stones Bangalore"
        description = "Browse Pearl Marble's natural travertine collection. Elegant travertine stones perfect for flooring, walls, and outdoor applications."
        keywords = "travertine collection, natural travertine, travertine stones, travertine flooring, travertine supplier Bangalore, elegant travertine"
    },
    @{
        file = "quartzite.php"
        title = "Durable Quartzite Collection - Pearl Marble | Modern Quartzite Stones Bangalore"
        description = "Discover Pearl Marble's durable quartzite collection. Modern quartzite stones perfect for contemporary designs and high-traffic areas."
        keywords = "quartzite collection, durable quartzite, quartzite stones, modern quartzite, quartzite supplier Bangalore, contemporary quartzite"
    },
    @{
        file = "otherStones.php"
        title = "Other Natural Stones - Pearl Marble | Exotic Stone Collection Bangalore"
        description = "Explore Pearl Marble's collection of other natural stones. Unique and exotic stones for special applications and custom projects."
        keywords = "natural stones, exotic stones, other stones, custom stones, unique stones, stone collection Bangalore"
    },
    @{
        file = "ourCollection.php"
        title = "Our Stone Collection - Pearl Marble | Complete Natural Stone Catalog Bangalore"
        description = "Browse Pearl Marble's complete natural stone collection. Marble, granite, onyx, travertine, quartzite and more. Premium stones for every application."
        keywords = "stone collection, natural stones, marble granite onyx, stone catalog, premium stones, stone supplier Bangalore"
    },
    @{
        file = "contact.php"
        title = "Contact Pearl Marble - Get Quote | Natural Stone Supplier Bangalore"
        description = "Contact Pearl Marble for premium natural stones. Get quotes, visit our showrooms in Jigani, or schedule a consultation. Expert stone solutions."
        keywords = "contact pearl marble, stone quote, marble supplier contact, granite quote, stone consultation, Jigani showroom"
    }
)

foreach ($page in $htmlFiles) {
    $filePath = $page.file
    $title = $page.title
    $description = $page.description
    $keywords = $page.keywords
    
    if (Test-Path $filePath) {
        Write-Host "Updating SEO for $filePath"
        
        # Read the file content
        $content = Get-Content $filePath -Raw
        
        # Update title
        $content = $content -replace '<title>.*?</title>', "<title>$title</title>"
        
        # Update description
        $content = $content -replace '<meta content="[^"]*" name="description">', "<meta content=`"$description`" name=`"description`">"
        
        # Update keywords
        $content = $content -replace '<meta content="[^"]*" name="keywords">', "<meta content=`"$keywords`" name=`"keywords`">"
        
        # Add canonical URL if not present
        if ($content -notmatch 'rel="canonical"') {
            $canonicalUrl = "https://pearlmarble.in/$($filePath -replace '\.php$', '.php')"
            $content = $content -replace '(<meta content="[^"]*" name="keywords">)', "`$1`n  `n  <!-- Canonical URL -->`n  <link rel=`"canonical`" href=`"$canonicalUrl`">"
        }
        
        # Add Open Graph tags if not present
        if ($content -notmatch 'property="og:title"') {
            $ogTags = @"
  
  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="$title">
  <meta property="og:description" content="$description">
  <meta property="og:image" content="https://pearlmarble.in/assets/img/icon-2.png">
  <meta property="og:url" content="https://pearlmarble.in/$filePath">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Pearl Marble">
  
  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="$title">
  <meta name="twitter:description" content="$description">
  <meta name="twitter:image" content="https://pearlmarble.in/assets/img/icon-2.png">
  
  <!-- Additional SEO Meta Tags -->
  <meta name="author" content="Pearl Marble">
  <meta name="robots" content="index, follow">
"@
            $content = $content -replace '(<!-- Canonical URL -->[^<]*</link>)', "`$1$ogTags"
        }
        
        # Write the updated content back to the file
        Set-Content $filePath $content -Encoding UTF8
        
        Write-Host "Successfully updated $filePath"
    } else {
        Write-Host "File $filePath not found"
    }
}

Write-Host "SEO update completed for all HTML files"

