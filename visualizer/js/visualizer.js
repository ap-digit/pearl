$(document).ready(function() {
    // Initialize variables
    let currentRoom = 'bedroom';
    let currentStyle = 'dark-grey';
    let currentSurface = 'wall';
    let isFloatingMenuOpen = false;

    // Function to switch rooms
    function switchRoom(roomType) {
        $('.room-scene').removeClass('active');
        $(`.${roomType}-scene`).addClass('active');
        currentRoom = roomType;
        
        // Update room option selection
        $('.room-option').removeClass('selected');
        $(`.room-option[data-room="${roomType}"]`).addClass('selected');
    }

    // Function to update surface style
    function updateSurfaceStyle(marble, surface) {
        const scene = $('.room-scene.active');
        if (surface === 'wall') {
            scene.find('.wall').css('background-image', `url(images/${marble}.jpg)`);
        } else {
            scene.find('.floor').css('background-image', `url(images/${marble}.jpg)`);
        }
        
        // Update marble selection
        $('.marble-item').removeClass('selected');
        $(`.marble-item[data-marble="${marble}"]`).addClass('selected');
        
        // Close floating menu
        closeFloatingMenu();
    }

    // Floating Menu Functions
    function showFloatingMenu(x, y, surface) {
        const menu = $('.floating-menu');
        menu.css({
            left: x + 'px',
            top: y + 'px'
        }).addClass('active');

        // Update menu title and content based on surface
        $('.surface-title').text(surface === 'wall' ? 'Wall Style' : 'Floor Style');
        currentSurface = surface;

        // Load appropriate preview items
        const previewGrid = $('.quick-preview-grid');
        previewGrid.empty();
        
        // Get marble options based on surface type
        const marbles = surface === 'wall' ? 
            ['arya-grey', 'antique-beige', 'apollo-grey', 'armani-brown'] :
            ['floor-grey', 'floor-beige', 'floor-brown', 'floor-black'];

        // Add preview items
        marbles.forEach(marble => {
            previewGrid.append(`
                <div class="quick-preview-item" 
                     data-marble="${marble}" 
                     style="background-image: url('images/${marble}.jpg')">
                </div>
            `);
        });

        isFloatingMenuOpen = true;
    }

    function closeFloatingMenu() {
        $('.floating-menu').removeClass('active');
        $('.menu-items').removeClass('active');
        isFloatingMenuOpen = false;
    }

    // Click area handlers
    $('.click-area').on('click', function(e) {
        if (!isFloatingMenuOpen) {
            const surface = $(this).data('surface');
            const rect = this.getBoundingClientRect();
            const x = e.clientX;
            const y = e.clientY;
            
            showFloatingMenu(x, y, surface);
        }
    });

    // Menu toggle handler
    $('.menu-toggle').on('click', function() {
        $('.menu-items').toggleClass('active');
    });

    // Quick preview item handler
    $(document).on('click', '.quick-preview-item', function() {
        const marble = $(this).data('marble');
        updateSurfaceStyle(marble, currentSurface);
    });

    // View all options handler
    $('.view-all').on('click', function() {
        $('#selectMarbleBtn').click();
        closeFloatingMenu();
    });

    // Close menu when clicking outside
    $(document).on('click', function(e) {
        if (isFloatingMenuOpen && 
            !$(e.target).closest('.floating-menu').length && 
            !$(e.target).closest('.click-area').length) {
            closeFloatingMenu();
        }
    });

    // Preview functionality for quick preview items
    $(document).on('mouseenter', '.quick-preview-item', function() {
        const marble = $(this).data('marble');
        const scene = $('.room-scene.active');
        
        // Store current style
        const currentStyle = currentSurface === 'wall' ? 
            scene.find('.wall').css('background-image') :
            scene.find('.floor').css('background-image');
        
        $(this).data('previous-style', currentStyle);
        
        // Apply preview
        if (currentSurface === 'wall') {
            scene.find('.wall').css('background-image', `url(images/${marble}.jpg)`);
        } else {
            scene.find('.floor').css('background-image', `url(images/${marble}.jpg)`);
        }
    }).on('mouseleave', '.quick-preview-item', function() {
        const scene = $('.room-scene.active');
        const previousStyle = $(this).data('previous-style');
        
        // Restore previous style
        if (currentSurface === 'wall') {
            scene.find('.wall').css('background-image', previousStyle);
        } else {
            scene.find('.floor').css('background-image', previousStyle);
        }
    });

    // Marble Panel Controls
    $('#selectMarbleBtn').click(function() {
        $('.marble-panel').addClass('active');
        $('body').append('<div class="panel-overlay"></div>');
        $('.panel-overlay').addClass('active');
    });

    $('.close-panel, .panel-overlay').on('click', function() {
        $('.marble-panel').removeClass('active');
        $('.panel-overlay').remove();
    });

    // Surface Type Selection
    $('.surface-btn').click(function() {
        $('.surface-btn').removeClass('active');
        $(this).addClass('active');
        
        const surface = $(this).data('surface');
        currentSurface = surface;
        
        $('.marble-grid').removeClass('active');
        $(`.${surface}-marbles`).addClass('active');
    });

    // Marble Selection
    $('.marble-item').click(function() {
        const marble = $(this).data('marble');
        updateSurfaceStyle(marble, currentSurface);
    });

    // Room selection click handlers
    $('.room-option').click(function() {
        const roomType = $(this).data('room');
        switchRoom(roomType);
    });

    // Navigation button handlers
    $('.prev-btn').click(function() {
        const rooms = ['bedroom', 'living-room', 'bathroom'];
        const currentIndex = rooms.indexOf(currentRoom);
        const prevIndex = (currentIndex - 1 + rooms.length) % rooms.length;
        switchRoom(rooms[prevIndex]);
    });

    $('.next-btn').click(function() {
        const rooms = ['bedroom', 'living-room', 'bathroom'];
        const currentIndex = rooms.indexOf(currentRoom);
        const nextIndex = (currentIndex + 1) % rooms.length;
        switchRoom(rooms[nextIndex]);
    });

    // Keyboard navigation
    $(document).keydown(function(e) {
        switch(e.keyCode) {
            case 37: // Left arrow
                $('.prev-btn').click();
                break;
            case 39: // Right arrow
                $('.next-btn').click();
                break;
            case 27: // Escape key
                $('.close-panel').click();
                break;
        }
    });

    // Initialize with default values
    switchRoom('bedroom');
}); 