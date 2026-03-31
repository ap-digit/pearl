$(document).ready(function() {
    // Panel toggle
    $('.click-area').click(function() {
        $('.marble-panel').addClass('active');
        $('.overlay').addClass('active');
    });

    $('.close-panel, .overlay').click(function() {
        $('.marble-panel').removeClass('active');
        $('.overlay').removeClass('active');
    });

    // Wall marble selection
    $('.wall-marbles .marble-item').click(function() {
        // Remove selected class from other wall marble items
        $('.wall-marbles .marble-item').removeClass('selected');
        $(this).addClass('selected');
        
        // Get the selected marble image URL
        const marbleUrl = $(this).find('img').attr('src');
        
        // Apply to wall
        $('.wall-back').css('background-image', `url(${marbleUrl})`);
    });

    // Floor marble selection
    $('.floor-marbles .marble-item').click(function() {
        // Remove selected class from other floor marble items
        $('.floor-marbles .marble-item').removeClass('selected');
        $(this).addClass('selected');
        
        // Get the selected marble image URL
        const marbleUrl = $(this).find('img').attr('src');
        
        // Apply to floor
        $('.floor').css('background-image', `url(${marbleUrl})`);
    });

    // Preview functionality
    $('.marble-item').hover(
        function() {
            const marbleUrl = $(this).find('img').attr('src');
            const isWallMarble = $(this).closest('.wall-marbles').length > 0;
            
            // Store current background for restoration
            if (isWallMarble) {
                $(this).data('previous-wall', $('.wall-back').css('background-image'));
                $('.wall-back').css('background-image', `url(${marbleUrl})`);
            } else {
                $(this).data('previous-floor', $('.floor').css('background-image'));
                $('.floor').css('background-image', `url(${marbleUrl})`);
            }
        },
        function() {
            const isWallMarble = $(this).closest('.wall-marbles').length > 0;
            
            // Restore previous background
            if (isWallMarble) {
                $('.wall-back').css('background-image', $(this).data('previous-wall'));
            } else {
                $('.floor').css('background-image', $(this).data('previous-floor'));
            }
        }
    );

    // Initialize with default marble
    const defaultMarble = $('.marble-item img').attr('src');
    $('.wall-back').css('background-image', `url(${defaultMarble})`);
    $('.floor').css('background-image', `url(${defaultMarble})`);
    
    $('.marble-item').addClass('selected');
}); 