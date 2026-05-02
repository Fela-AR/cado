

<?php $__env->startSection('content'); ?>
    <style>
        #section_featured .slick-slider .slick-list{
            background: #fff;
        }
        #section_featured .slick-slider .slick-list .slick-slide,
        #section_best_selling .slick-slider .slick-list .slick-slide,
        #section_newest .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        #section_newest_preorder_products .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        #section_featured_preorder_products .slick-slider .slick-list .slick-slide {
            margin-bottom: -5px;
        }
        .hov-animate-outline:hover::before,
        .hov-animate-outline:hover::after {
            width: calc(100% - 2px);
        }
        .cm-container {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-card {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-media-square img {
    transition: transform 0.3s ease;
}

.cm-card:hover .cm-media-square img {
    transform: scale(1.05);
}

.cm-badge {
    line-height: 1.5;
}

.cm-btn--red {
    font-size: 0.875rem;
    font-weight: 500;
}
.cm-container.cm-promoday {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-mini {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-mini-media img {
    transition: transform 0.3s ease;
}

.cm-mini:hover .cm-mini-media img {
    transform: scale(1.05);
}

.cm-mini-title {
    line-height: 1.4;
}

.cm-price {
    font-size: 1rem;
    font-weight: 600;
}

.cm-price-old {
    font-size: 0.875rem;
}

.cm-discount {
    font-size: 0.75rem;
    line-height: 1.5;
}
.cm-container.cm-brands {
    max-width: 1200px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

.cm-link-blue {
    transition: color 0.3s ease;
}

.cm-brand {
    position: relative;
    transition: transform 0.3s ease;
}

.cm-brand span {
    font-size: 1rem;
    line-height: 1.5;
}

.cm-container.cm-brands {
    max-width: 1280px;
}

.cm-section-head h3 {
    font-family: 'Arial', sans-serif;
}

        @media (max-width: 575px){
            #section_featured .slick-slider .slick-list .slick-slide {
                margin-bottom: -4px;
            }
        }
        @media (max-width: 640px) {
    .cm-grid-products {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .cm-media-square {
        height: 150px;
    }

    .cm-title {
        font-size: 1rem;
    }

    .cm-price {
        font-size: 0.875rem;
    }

    .cm-btn--red {
        padding: 0.5rem 1rem;
        font-size: 0.75rem;
    }
      .cm-rail--promo {
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    }

    .cm-mini-media {
        height: 100px;
    }

    .cm-mini-title {
        font-size: 0.9rem;
    }

    .cm-price {
        font-size: 0.875rem;
    }

    .cm-price-old {
        font-size: 0.75rem;
    }

    .cm-discount {
        font-size: 0.7rem;
    }
    

    .cm-brand span {
        font-size: 0.875rem;
    }
      .cm-brands-rail {
       flex-direction: column;
    }
}
        @media (min-width: 992px) {
            .aiz-count-down-box-div{
                position: absolute;
                top: 70%;
                left: 50%;
                -webkit-transform: translate(-50%, -50%);
                transform: translate(-50%, -50%);
            }
        }
        
    </style>

    <?php $lang = get_system_language()->code;  ?>
     <section class="cm-container cm-benefits">
    <div class="cm-benefit">Livraison gratuite dès</div>
    <div class="cm-benefit">Retrait rapide</div>
    <div class="cm-benefit">Paiement sécurisé</div>
  </section>

 <style>
    /* Your existing CSS with modifications */
    .stories-container {
        width: 100%;
        overflow-x: auto;
        padding: 10px 0;
        margin-bottom: 40px;
        scrollbar-width: none; /* Firefox */
        -ms-overflow-style: none; /* IE and Edge */
    }

    .stories-container::-webkit-scrollbar {
        display: none; /* Chrome, Safari and Opera */
    }

    .stories-row {
        display: flex;
        gap: 20px;
        padding: 0 20px;
        width: max-content;
    }

    .story-item {
        width: 120px;
        text-align: center;
        cursor: pointer;
        transition: transform 0.3s;
        flex-shrink: 0;
    }

    .story-item:hover {
        transform: translateY(-5px);
    }

    .story-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 10px;
        border: 3px solid white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        position: relative;
    }

    .story-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .story-name {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 5px;
    }

    .story-viewer {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .story-content {
        width: 90%;
        max-width: 500px;
        height: 80%;
        background-color: #000;
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .story-header {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        padding: 15px;
        display: flex;
        align-items: center;
        background: linear-gradient(to bottom, rgba(0,0,0,0.7) 0%, transparent 100%);
        z-index: 10;
    }

    .story-header-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        margin-right: 10px;
        border: 2px solid white;
    }

    .story-header-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .story-header-name {
        color: white;
        font-weight: 600;
    }

    .story-progress {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        display: flex;
        gap: 3px;
        padding: 10px;
        z-index: 5;
    }

    .progress-bar {
        flex: 1;
        height: 2px;
        background-color: rgba(255, 255, 255, 0.4);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background-color: white;
        transition: width 0.1s linear;
    }

    .story-body {
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #000;
        touch-action: pan-y;
    }

    .story-body img,
    .story-body video {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background-color 0.3s;
        z-index: 10;
    }

    .nav-btn:hover {
        background-color: rgba(255, 255, 255, 0.4);
    }

    .prev-btn {
        left: 20px;
    }

    .next-btn {
        right: 20px;
    }

    .close-btn {
        position: absolute;
        top: 20px;
        right: 20px;
        background: none;
        border: none;
        color: white;
        font-size: 1.8rem;
        cursor: pointer;
        z-index: 10;
    }

    .hidden {
        display: none !important;
    }
    
    /* Scroll indicators */
    .scroll-indicator {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        font-size: 1rem;
        cursor: pointer;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 5;
    }
    
    .scroll-left {
        left: 5px;
    }
    
    .scroll-right {
        right: 5px;
    }
    
    /* Header hiding styles */
    .cm-header, .top-navbar {
        transition: all 0.3s ease;
    }
    
    .hide-headers .cm-header,
    .hide-headers .top-navbar {
        position: static !important;
        z-index: 0 !important;
        opacity: 0;
        height: 0;
        overflow: hidden;
    }

    .video-badge {
        background: #28a745;
    }

    .story-meta {
        font-size: 0.75rem;
        color: #666;
        margin-top: 2px;
    }

    .image-carousel {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .carousel-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: none;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .carousel-slide.active {
        display: flex;
        opacity: 1;
    }

    .image-counter {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        z-index: 2;
    }

    .video-container {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .video-controls {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 15px;
        background: rgba(0,0,0,0.7);
        padding: 10px 20px;
        border-radius: 30px;
        z-index: 2;
    }

    .video-controls button {
        background: transparent;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: background 0.3s;
    }

    .video-controls button:hover {
        background: rgba(255,255,255,0.2);
    }

    .story-type-indicator {
        position: absolute;
        top: 60px;
        left: 20px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.8rem;
        z-index: 2;
    }

    @media (max-width: 768px) {
        .story-item {
            width: 100px;
        }
        
        .story-avatar {
            width: 70px;
            height: 70px;
        }
        
        .nav-btn {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }
        
        .scroll-indicator {
            display: none;
        }
        
        .video-controls {
            bottom: 20px;
            padding: 8px 15px;
        }
        
        .video-controls button {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }
    }
</style>

<div class="container">
    <div class="header">
        <h1><?php echo e(translate('Stories')); ?></h1>
        <p><?php echo e(translate('Click on any story to view it - headers will be hidden')); ?></p>
    </div>
    
    <div class="stories-container" id="storiesContainer">
        <button class="scroll-indicator scroll-left hidden" id="scrollLeftBtn">&#10094;</button>
        <div class="stories-row" id="storiesRow">
            <?php if(isset($globalStories) && count($globalStories) > 0): ?>
                <?php $__currentLoopData = $globalStories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <?php
    $images = [];
    $thumbnail = 'images/default-story.png';
    $imageCount = 0;
    $hasMultiple = false;
    
    if ($story->type === 'image' && !empty($story->image)) {
        // Debug: Check what's in the image field
        // {{-- echo "DEBUG Image Data: " . $story->image . "<br>"; --}}
        
        // Method 1: Direct JSON decode
        $decoded = json_decode($story->image, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            // Valid JSON array
            $images = $decoded;
        } else {
            // Method 2: Clean and parse manually
            $cleanData = str_replace(['&quot;', '"', "'", '[', ']'], '', $story->image);
            
            if (str_contains($cleanData, ',')) {
                $images = array_map('trim', explode(',', $cleanData));
            } else {
                $images = [trim($cleanData)];
            }
        }
        
        // Clean empty values
        $images = array_filter($images, function($item) {
            return !empty(trim($item)) && trim($item) !== 'null';
        });
        
        if (!empty($images)) {
            // Add proper path prefix
            $images = array_map(function($path) {
                $path = trim($path);

                $path = str_replace('public/stories/', '', $path);
                $path = str_replace('public/stories/', '', $path);
                
                return 'public/stories/' . $path;
            }, $images);
            
            $thumbnail = $images[0];
            $imageCount = count($images);
            $hasMultiple = $imageCount > 1;
        }
    }
    
    // Video path
    $videoPath = null;
    if ($story->type === 'video' && !empty($story->image)) {
        $videoPath = $story->image;
        // Clean video path
        $videoPath = str_replace(['&quot;', '"', "'"], '', $videoPath);
        if (!str_starts_with($videoPath, 'http') && !str_starts_with($videoPath, '/')) {
            $videoPath = 'public/stories/videos/' . $videoPath;
        }
    }
    
    // User avatar
    $userAvatar = 'images/default-avatar.png';
    if ($story->user && !empty($story->user->profile_photo)) {
        $userAvatar = $story->user->profile_photo;
        if (!str_starts_with($userAvatar, 'http') && !str_starts_with($userAvatar, '/')) {
            $userAvatar = 'storage/' . $userAvatar;
        }
    }
    
?>
                    
                    <div class="story-item" 
                         data-story-id="<?php echo e($story->id); ?>" 
                         data-story-index="<?php echo e($index); ?>"
                         data-story-type="<?php echo e($story->type); ?>"
                         data-story-title="<?php echo e($story->title); ?>"
                         data-story-user="<?php echo e($story->user->name ?? 'User'); ?>"
                         data-story-avatar="<?php echo e($userAvatar); ?>"
                         data-story-content='<?php echo json_encode($story->type === 'image' ? $images : ($videoPath ? [$videoPath] : []), 15, 512) ?>'
                         data-story-duration="<?php echo e($story->duration ?? 5); ?>">
                        
                        <div class="story-avatar">
                            <?php if($story->type === 'image'): ?>
                                <img src="<?php echo e(asset($thumbnail)); ?>" alt="<?php echo e($story->title); ?>">
                               
                            <?php else: ?>
                               <div style="width: 100%; height: 100%; position: relative; overflow: hidden;">
        <video 
            src="<?php echo e(asset($story->video_url)); ?>" 
            style="width: 100%; height: 100%; object-fit: cover;"
            controls
            muted
            preload="metadata"
        >
            Your browser does not support the video tag.
        </video>
        <!-- Play button overlay -->
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10;">
            <i class="fas fa-play-circle" style="color: white; font-size: 3rem; opacity: 0.8;"></i>
        </div>
    </div>
                                
                            <?php endif; ?>
                        </div>
                        <div class="story-name"><?php echo e(\Illuminate\Support\Str::limit($story->title, 15)); ?></div>
                        <div class="story-meta">
                            <?php if($story->type === 'image'): ?>
                                <?php if($imageCount > 1): ?>
                                    <?php echo e($imageCount); ?> images
                                <?php else: ?>
                                    1 image
                                <?php endif; ?>
                            <?php else: ?>
                                Video
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <p><?php echo e(translate('No stories available')); ?></p>
            <?php endif; ?>
        </div>
        <button class="scroll-indicator scroll-right hidden" id="scrollRightBtn">&#10095;</button>
    </div>
</div>

<div class="story-viewer" id="storyViewer">
    <button class="close-btn" id="closeBtn">&times;</button>
    
    <div class="story-content">
        <div class="story-progress" id="storyProgress">
            <!-- Progress bars will be dynamically added here -->
        </div>
        
        <div class="story-header">
            <div class="story-header-avatar">
                <img id="currentStoryAvatar" src="" alt="">
            </div>
            <div class="story-header-name" id="currentStoryName"></div>
        </div>
        
        <div class="story-body" id="storyBody">
            <!-- Content will be dynamically added here -->
        </div>
    </div>
    
    <button class="nav-btn prev-btn hidden" id="prevBtn">&#10094;</button>
    <button class="nav-btn next-btn hidden" id="nextBtn">&#10095;</button>
</div>

<script>
    // Stories data - extract from HTML elements
    const stories = [];
    
    // Extract story data from HTML elements
    document.querySelectorAll('.story-item').forEach(item => {
        const storyId = item.getAttribute('data-story-id');
        const storyIndex = parseInt(item.getAttribute('data-story-index'));
        const storyType = item.getAttribute('data-story-type');
        const storyTitle = item.getAttribute('data-story-title');
        const storyUser = item.getAttribute('data-story-user');
        const storyAvatar = item.getAttribute('data-story-avatar');
        const storyContent = JSON.parse(item.getAttribute('data-story-content') || '[]');
        const storyDuration = parseInt(item.getAttribute('data-story-duration')) || 5;
        
        // Get actual image URL from avatar div
        const avatarImg = item.querySelector('.story-avatar img');
        const thumbnail = avatarImg ? avatarImg.src : storyAvatar;
        
        stories.push({
            id: storyId,
            index: storyIndex,
            type: storyType,
            title: storyTitle,
            user: storyUser,
            avatar: storyAvatar,
            content: storyContent,
            duration: storyDuration,
            thumbnail: thumbnail
        });
    });
    
    const storiesContainer = document.getElementById('storiesContainer');
    const storiesRow = document.getElementById('storiesRow');
    const storyViewer = document.getElementById('storyViewer');
    const closeBtn = document.getElementById('closeBtn');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const currentStoryAvatar = document.getElementById('currentStoryAvatar');
    const currentStoryName = document.getElementById('currentStoryName');
    const storyBody = document.getElementById('storyBody');
    const storyProgress = document.getElementById('storyProgress');
    const scrollLeftBtn = document.getElementById('scrollLeftBtn');
    const scrollRightBtn = document.getElementById('scrollRightBtn');

    let currentStoryIndex = 0;
    let currentContentIndex = 0;
    let progressInterval;
    let touchStartX = 0;
    let touchEndX = 0;
    let currentVideo = null;

    // Header hiding functionality
    function hideHeaders() {
        document.body.classList.add('hide-headers');
    }

    function showHeaders() {
        document.body.classList.remove('hide-headers');
    }

    // Scroll functionality
    function updateScrollButtons() {
        const container = storiesContainer;
        const scrollLeft = container.scrollLeft;
        const scrollWidth = container.scrollWidth;
        const clientWidth = container.clientWidth;
        
        if (scrollLeft > 0) {
            scrollLeftBtn.classList.remove('hidden');
        } else {
            scrollLeftBtn.classList.add('hidden');
        }
        
        if (scrollLeft < scrollWidth - clientWidth - 10) {
            scrollRightBtn.classList.remove('hidden');
        } else {
            scrollRightBtn.classList.add('hidden');
        }
    }

    function scrollStories(direction) {
        const container = storiesContainer;
        const scrollAmount = 200;
        
        if (direction === 'left') {
            container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        } else {
            container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        }
        
        setTimeout(updateScrollButtons, 300);
    }

    // Story functionality
    function initializeStories() {
        document.querySelectorAll('.story-item').forEach((item, index) => {
            item.addEventListener('click', () => openStory(index));
        });
        
        storiesContainer.addEventListener('scroll', updateScrollButtons);
        updateScrollButtons();
    }

    function openStory(storyIndex) {
        hideHeaders();
        
        currentStoryIndex = storyIndex;
        currentContentIndex = 0;

        const story = stories[currentStoryIndex];
        
        if (!story || !story.content || story.content.length === 0) {
            console.error('No content found for story:', story);
            return;
        }
        
        currentStoryAvatar.src = story.avatar;
        currentStoryName.textContent = story.user;

        // Clear previous content
        storyBody.innerHTML = '';
        
        // Create progress bars
        createProgressBars(story.content.length);
        
        // Display content based on type
        if (story.type === 'image') {
            displayImages(story.content);
        } else {
            displayVideo(story.content[0]);
        }

        updateNavigationButtons();
        startProgress(story.type, story.duration, story.content.length);
        storyViewer.style.display = 'flex';
    }

    function createProgressBars(count) {
        storyProgress.innerHTML = '';
        
        if (count === 0) return;
        
        for (let i = 0; i < count; i++) {
            const bar = document.createElement('div');
            bar.className = 'progress-bar';
            const fill = document.createElement('div');
            fill.className = 'progress-fill';
            fill.style.width = '0%';
            bar.appendChild(fill);
            storyProgress.appendChild(bar);
        }
    }

    function displayImages(images) {
        if (!images || images.length === 0) {
            storyBody.innerHTML = '<div style="color: white; text-align: center;">No images found</div>';
            return;
        }
        
        if (images.length === 1) {
            // Single image
            const img = document.createElement('img');
            img.src = images[0];
            img.alt = 'Story Image';
            img.style.maxWidth = '100%';
            img.style.maxHeight = '100%';
            img.style.objectFit = 'contain';
            storyBody.appendChild(img);
        } else {
            // Multiple images - create carousel
            const carousel = document.createElement('div');
            carousel.className = 'image-carousel';
            
            images.forEach((imgSrc, index) => {
                const slide = document.createElement('div');
                slide.className = `carousel-slide ${index === 0 ? 'active' : ''}`;
                slide.dataset.index = index;
                
                const img = document.createElement('img');
                img.src = imgSrc;
                img.alt = `Story Image ${index + 1}`;
                img.style.maxWidth = '100%';
                img.style.maxHeight = '100%';
                img.style.objectFit = 'contain';
                
                slide.appendChild(img);
                
                // Add image counter
                const counter = document.createElement('div');
                counter.className = 'image-counter';
                counter.textContent = `${index + 1} / ${images.length}`;
                slide.appendChild(counter);
                
                carousel.appendChild(slide);
            });
            
            storyBody.appendChild(carousel);
        }
    }

    function displayVideo(videoPath) {
        if (!videoPath) {
            storyBody.innerHTML = '<div style="color: white; text-align: center;">No video found</div>';
            return;
        }
        
        const videoContainer = document.createElement('div');
        videoContainer.className = 'video-container';
        
        const video = document.createElement('video');
        video.src = videoPath;
        video.controls = true;
        video.autoplay = true;
        video.style.width = '100%';
        video.style.maxHeight = '100%';
        video.style.objectFit = 'contain';
        video.id = 'storyVideo';
        
        videoContainer.appendChild(video);
        
        // Add video controls
        const controls = document.createElement('div');
        controls.className = 'video-controls';
        
        const playBtn = document.createElement('button');
        playBtn.innerHTML = '<i class="fas fa-pause"></i>';
        playBtn.onclick = () => toggleVideoPlay();
        playBtn.id = 'playPauseBtn';
        
        const restartBtn = document.createElement('button');
        restartBtn.innerHTML = '<i class="fas fa-redo"></i>';
        restartBtn.onclick = () => restartVideo();
        
        const muteBtn = document.createElement('button');
        muteBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
        muteBtn.onclick = () => toggleVideoMute();
        muteBtn.id = 'muteBtn';
        
        controls.appendChild(playBtn);
        controls.appendChild(restartBtn);
        controls.appendChild(muteBtn);
        videoContainer.appendChild(controls);
        
        storyBody.appendChild(videoContainer);
        
        currentVideo = video;
        
        // Update duration based on video length
        video.addEventListener('loadedmetadata', function() {
            const duration = Math.ceil(video.duration);
            if (duration > 0) {
                stories[currentStoryIndex].duration = duration;
            }
        });
    }

    function startProgress(type, duration, contentCount) {
        clearInterval(progressInterval);
        
        const bars = document.querySelectorAll('.progress-fill');
        if (bars.length === 0) return;
        
        // Reset all bars
        bars.forEach(b => b.style.width = '0%');
        
        if (type === 'image') {
            const totalTime = duration * 1000; // Convert to milliseconds
            const timePerContent = totalTime / contentCount;
            
            let startTime = Date.now();
            let elapsed = 0;
            
            progressInterval = setInterval(() => {
                elapsed = Date.now() - startTime;
                
                const progress = (elapsed / timePerContent) * 100;
                if (bars[currentContentIndex]) {
                    bars[currentContentIndex].style.width = Math.min(progress, 100) + '%';
                }
                
                if (progress >= 100) {
                    if (currentContentIndex < contentCount - 1) {
                        nextContent();
                    } else {
                        nextStory();
                    }
                }
            }, 100);
        } else {
            // For video - track video time
            if (currentVideo) {
                currentVideo.addEventListener('timeupdate', function() {
                    if (currentVideo.duration > 0) {
                        const progress = (currentVideo.currentTime / currentVideo.duration) * 100;
                        if (bars[0]) {
                            bars[0].style.width = progress + '%';
                        }
                        
                        if (progress >= 100) {
                            nextStory();
                        }
                    }
                });
            }
        }
    }

    function nextContent() {
        const story = stories[currentStoryIndex];
        
        if (story.type === 'image') {
            const slides = document.querySelectorAll('.carousel-slide');
            
            if (slides.length > 0 && currentContentIndex < slides.length - 1) {
                // Switch to next image in carousel
                slides[currentContentIndex].classList.remove('active');
                currentContentIndex++;
                slides[currentContentIndex].classList.add('active');
                
                // Reset progress
                clearInterval(progressInterval);
                startProgress('image', story.duration, story.content.length);
            } else {
                nextStory();
            }
        } else {
            nextStory();
        }
    }

    function prevContent() {
        const story = stories[currentStoryIndex];
        
        if (story.type === 'image') {
            const slides = document.querySelectorAll('.carousel-slide');
            
            if (slides.length > 0 && currentContentIndex > 0) {
                // Switch to previous image in carousel
                slides[currentContentIndex].classList.remove('active');
                currentContentIndex--;
                slides[currentContentIndex].classList.add('active');
                
                // Reset progress
                clearInterval(progressInterval);
                startProgress('image', story.duration, story.content.length);
            } else {
                prevStory();
            }
        } else {
            prevStory();
        }
    }

    function nextStory() {
        clearInterval(progressInterval);
        if (currentVideo) {
            currentVideo.pause();
            currentVideo = null;
        }
        
        if (currentStoryIndex < stories.length - 1) {
            openStory(currentStoryIndex + 1);
        } else {
            closeStory();
        }
    }

    function prevStory() {
        clearInterval(progressInterval);
        if (currentVideo) {
            currentVideo.pause();
            currentVideo = null;
        }
        
        if (currentStoryIndex > 0) {
            openStory(currentStoryIndex - 1);
        }
    }

    function updateNavigationButtons() {
        const story = stories[currentStoryIndex];
        if (!story) return;
        
        // Previous button
        if (currentStoryIndex === 0 && currentContentIndex === 0) {
            prevBtn.classList.add('hidden');
        } else {
            prevBtn.classList.remove('hidden');
        }
        
        // Next button
        if (story.type === 'image') {
            const isLastImage = currentContentIndex === story.content.length - 1;
            const isLastStory = currentStoryIndex === stories.length - 1;
            
            if (isLastImage && isLastStory) {
                nextBtn.classList.add('hidden');
            } else {
                nextBtn.classList.remove('hidden');
            }
        } else {
            if (currentStoryIndex === stories.length - 1) {
                nextBtn.classList.add('hidden');
            } else {
                nextBtn.classList.remove('hidden');
            }
        }
    }

    // Video control functions
    function toggleVideoPlay() {
        if (currentVideo) {
            const btn = document.getElementById('playPauseBtn');
            if (currentVideo.paused) {
                currentVideo.play();
                btn.innerHTML = '<i class="fas fa-pause"></i>';
            } else {
                currentVideo.pause();
                btn.innerHTML = '<i class="fas fa-play"></i>';
            }
        }
    }

    function restartVideo() {
        if (currentVideo) {
            currentVideo.currentTime = 0;
            currentVideo.play();
            const btn = document.getElementById('playPauseBtn');
            if (btn) btn.innerHTML = '<i class="fas fa-pause"></i>';
        }
    }

    function toggleVideoMute() {
        if (currentVideo) {
            const btn = document.getElementById('muteBtn');
            currentVideo.muted = !currentVideo.muted;
            if (btn) {
                btn.innerHTML = currentVideo.muted 
                    ? '<i class="fas fa-volume-mute"></i>' 
                    : '<i class="fas fa-volume-up"></i>';
            }
        }
    }

    function closeStory() {
        showHeaders();
        storyViewer.style.display = 'none';
        clearInterval(progressInterval);
        
        if (currentVideo) {
            currentVideo.pause();
            currentVideo = null;
        }
    }

    // Touch swipe handling
    function handleTouchStart(e) {
        touchStartX = e.changedTouches[0].screenX;
    }

    function handleTouchEnd(e) {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    }

    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next
                const story = stories[currentStoryIndex];
                if (story && story.type === 'image' && story.content.length > 1) {
                    nextContent();
                } else {
                    nextStory();
                }
            } else {
                // Swipe right - previous
                const story = stories[currentStoryIndex];
                if (story && story.type === 'image' && story.content.length > 1) {
                    prevContent();
                } else {
                    prevStory();
                }
            }
        }
    }

    // Event listeners
    closeBtn.addEventListener('click', closeStory);
    
    prevBtn.addEventListener('click', () => {
        const story = stories[currentStoryIndex];
        if (story && story.type === 'image' && story.content.length > 1) {
            prevContent();
        } else {
            prevStory();
        }
    });
    
    nextBtn.addEventListener('click', () => {
        const story = stories[currentStoryIndex];
        if (story && story.type === 'image' && story.content.length > 1) {
            nextContent();
        } else {
            nextStory();
        }
    });
    
    scrollLeftBtn.addEventListener('click', () => scrollStories('left'));
    scrollRightBtn.addEventListener('click', () => scrollStories('right'));

    // Touch events
    storyBody.addEventListener('touchstart', handleTouchStart, false);
    storyBody.addEventListener('touchend', handleTouchEnd, false);

    document.addEventListener('keydown', (e) => {
        if (storyViewer.style.display === 'flex') {
            if (e.key === 'ArrowLeft') prevBtn.click();
            if (e.key === 'ArrowRight') nextBtn.click();
            if (e.key === 'Escape') closeStory();
            if (e.key === ' ') {
                if (currentVideo) toggleVideoPlay();
            }
        }
    });

    // Initialize on load
    window.addEventListener('load', initializeStories);
    window.addEventListener('resize', updateScrollButtons);
</script>

<?php echo $__env->make('frontend.partials.random-blogs', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


<section class="cm-container mx-auto px-4 py-10 sm:px-6 lg:px-8">
    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
        <h3 class="text-2xl lg:text-3xl font-bold text-gray-800">
            Marques partenaires
        </h3>

        <a href="<?php echo e(route('brands.all')); ?>"
           class="text-blue-600 hover:text-blue-800 font-medium text-sm sm:text-base transition">
            Toutes les marques →
        </a>
    </div>

    <!-- Brands Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5"
         aria-label="Marques partenaires">

        <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white rounded-xl border border-gray-100 p-4 flex flex-col items-center
                        transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                <!-- Logo Container -->
                <div class="w-full h-20 flex items-center justify-center mb-3">
                    <img
                        src="<?php echo e($brand->logo ? uploaded_asset($brand->logo) : asset('assets/img/placeholder-rect.jpg')); ?>"
                        alt="<?php echo e($brand->name); ?>"
                        loading="lazy"
                        class="max-h-full max-w-full object-contain"
                        onerror="this.src='<?php echo e(asset('assets/img/placeholder-rect.jpg')); ?>';">
                </div>

                <!-- Brand Name -->
                <span class="text-gray-800 font-semibold text-sm text-center truncate w-full">
                    <?php echo e($brand->name ?? 'Unnamed Brand'); ?>

                </span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-500 col-span-full text-center">
                Aucune marque disponible pour le moment.
            </p>
        <?php endif; ?>

    </div>
</section>

   
    <?php
        $flash_deal = get_featured_flash_deal();
    ?>
    <?php if($flash_deal != null): ?>
        <section class="mb-2 mb-md-3 mt-2 mt-md-3" id="flash_deal">
            <div class="container">
                <!-- Top Section -->
                <div class="d-flex flex-wrap mb-2 mb-md-3 align-items-baseline justify-content-between">
                    <!-- Title -->
                    <h3 class="fs-16 fs-md-20 fw-700 mb-2 mb-sm-0">
                        <span class="d-inline-block"><?php echo e(translate('Flash Sale')); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="24" viewBox="0 0 16 24"
                            class="ml-3">
                            <path id="Path_28795" data-name="Path 28795"
                                d="M30.953,13.695a.474.474,0,0,0-.424-.25h-4.9l3.917-7.81a.423.423,0,0,0-.028-.428.477.477,0,0,0-.4-.207H21.588a.473.473,0,0,0-.429.263L15.041,18.151a.423.423,0,0,0,.034.423.478.478,0,0,0,.4.2h4.593l-2.229,9.683a.438.438,0,0,0,.259.5.489.489,0,0,0,.571-.127L30.9,14.164a.425.425,0,0,0,.054-.469Z"
                                transform="translate(-15 -5)" fill="#fcc201" />
                        </svg>
                    </h3>
                    <!-- Links -->
                    <div>
                        <div class="text-dark d-flex align-items-center mb-0">
                            <a href="<?php echo e(route('flash-deals')); ?>"
                                class="fs-10 fs-md-12 fw-700 text-reset has-transition opacity-60 hov-opacity-100 hov-text-primary animate-underline-primary mr-3"><?php echo e(translate('View All Flash Sale')); ?></a>
                            <span class=" border-left border-soft-light border-width-2 pl-3">
                                <a href="<?php echo e(route('flash-deal-details', $flash_deal->slug)); ?>"
                                    class="fs-10 fs-md-12 fw-700 text-reset has-transition opacity-60 hov-opacity-100 hov-text-primary animate-underline-primary"><?php echo e(translate('View All Products from This Flash Sale')); ?></a>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Countdown for small device -->
                <div class="bg-white mb-3 d-md-none">
                    <div class="aiz-count-down-circle" end-date="<?php echo e(date('Y/m/d H:i:s', $flash_deal->end_date)); ?>"></div>
                </div>

                <div class="row gutters-5 gutters-md-16">
                    <!-- Flash Deals Baner & Countdown -->
                    <div class="flash-deals-baner col-xxl-4 col-lg-5 col-6 h-200px h-md-400px h-lg-475px">
                        <a href="<?php echo e(route('flash-deal-details', $flash_deal->slug)); ?>">
                            <div class="h-100 w-100 w-xl-auto"
                                style="background-image: url('<?php echo e(uploaded_asset($flash_deal->banner)); ?>'); background-size: cover; background-position: center center;">
                                <div class="py-5 px-md-3 px-xl-5 d-none d-md-block">
                                    <div class="bg-white">
                                        <div class="aiz-count-down-circle"
                                            end-date="<?php echo e(date('Y/m/d H:i:s', $flash_deal->end_date)); ?>"></div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- Flash Deals Products -->
                    <div class="col-xxl-8 col-lg-7 col-6">
                        <?php
                            $flash_deal_products = get_flash_deal_products($flash_deal->id);
                        ?>
                        <div class="aiz-carousel border-top <?php if(count($flash_deal_products) > 8): ?> border-right <?php endif; ?> arrow-inactive-none arrow-x-0"
                            data-rows="2" data-items="5" data-xxl-items="5" data-xl-items="3.5" data-lg-items="3" data-md-items="2"
                            data-sm-items="2.5" data-xs-items="1.7" data-arrows="true" data-dots="false">
                            <?php $__currentLoopData = $flash_deal_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $flash_deal_product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-box border-left border-bottom">
                                    <?php if($flash_deal_product->product != null && $flash_deal_product->product->published != 0): ?>
                                        <?php
                                            $product_url = route('product', $flash_deal_product->product->slug);
                                            if ($flash_deal_product->product->auction_product == 1) {
                                                $product_url = route('auction-product', $flash_deal_product->product->slug);
                                            }
                                        ?>
                                        <div
                                            class="h-100px h-md-200px h-lg-auto flash-deal-item position-relative text-center has-transition hov-shadow-out z-1">
                                            <a href="<?php echo e($product_url); ?>"
                                                class="d-block py-md-3 overflow-hidden hov-scale-img"
                                                title="<?php echo e($flash_deal_product->product->getTranslation('name')); ?>">
                                                <!-- Image -->
                                                <img src="<?php echo e(get_image($flash_deal_product->product->thumbnail)); ?>"
                                                    class="lazyload h-60px h-md-100px h-lg-140px mw-100 mx-auto has-transition"
                                                    alt="<?php echo e($flash_deal_product->product->getTranslation('name')); ?>"
                                                    onerror="this.onerror=null;this.src='<?php echo e(static_asset('assets/img/placeholder.jpg')); ?>';">
                                                <!-- Price -->
                                                <div
                                                    class="fs-10 fs-md-14 mt-md-3 text-center h-md-48px has-transition overflow-hidden pt-md-4 flash-deal-price lh-1-5">
                                                    <span
                                                        class="d-block text-primary fw-700"><?php echo e(home_discounted_base_price($flash_deal_product->product)); ?></span>
                                                    <?php if(home_base_price($flash_deal_product->product) != home_discounted_base_price($flash_deal_product->product)): ?>
                                                        <del
                                                            class="d-block fw-400 text-secondary"><?php echo e(home_base_price($flash_deal_product->product)); ?></del>
                                                    <?php endif; ?>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>


    </div>



  <section class="cm-container mx-auto px-4 py-6">
    <div class="cm-section-head flex justify-between items-center mb-6">
        <h3 class="text-2xl font-bold text-gray-800">Sélection du moment</h3>
        <a href="<?php echo e(url('/search')); ?>" class="cm-link-blue text-blue-600 hover:text-blue-800 font-medium">Tout voir</a>
    </div>
    <div class="cm-grid-products grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="cm-card cm-product bg-white rounded-lg shadow-md overflow-hidden transition-transform hover:scale-105">
                   <?php
                                            $product_url = route('product', $product->slug);
                                            if ($product->auction_product == 1) {
                                                $product_url = route('auction-product', $product->product->slug);
                                            }
                                        ?>
                <?php if(!empty($product->badge)): ?>
                    <div class="cm-badges absolute top-2 left-2">
                        <span class="cm-badge inline-block text-white text-xs font-semibold px-2 py-1 rounded
                            <?php echo e($product->badge == 'local' ? 'bg-blue-500' : ''); ?>

                            <?php echo e($product->badge == 'artisanal' ? 'bg-blue-500' : ''); ?>

                            <?php echo e($product->badge == 'bio' ? 'bg-yellow-500' : ''); ?>

                            <?php echo e($product->badge == 'promo' ? 'bg-red-500' : ''); ?>">
                            <?php echo e(ucfirst($product->badge)); ?>

                        </span>
                    </div>
                <?php endif; ?>
                <div class="cm-media-square relative w-full h-48 overflow-hidden">
                    <img class="w-full h-full object-cover"
                         src="<?php echo e($product->thumbnail_img != null ? uploaded_asset($product->thumbnail_img) : static_asset('assets/img/placeholder.jpg')); ?>"
                         alt=""
                         onerror="this.onerror=null;this.src='<?php echo e(asset('assets/img/placeholder-rect.jpg')); ?>';">
                </div>
                <div class="cm-body p-4">
                        <a href="<?php echo e($product_url); ?>"
                    <h3 class="cm-title text-lg font-semibold text-gray-800 truncate"><?php echo e($product->name ?? 'Unnamed Product'); ?></h3>
                    </a>
              <?php
    $price    = $product->unit_price ?? 0;
    $discount = $product->discount ?? 0;
    $type     = $product->discount_type ?? 'amount';

    // Raw values
    $startRaw = $product->discount_start_date;
    $endRaw   = $product->discount_end_date;

    // Convert to Carbon safely (using \Carbon\Carbon)
    $start = is_numeric($startRaw)
        ? \Carbon\Carbon::createFromTimestamp($startRaw)
        : ($startRaw ? \Carbon\Carbon::parse($startRaw) : null);

    $end = is_numeric($endRaw)
        ? \Carbon\Carbon::createFromTimestamp($endRaw)
        : ($endRaw ? \Carbon\Carbon::parse($endRaw) : null);

    $today = \Carbon\Carbon::now();
    $isActive = true;

    if ($start && $today->lt($start)) {
        $isActive = false;
    }

    if ($end && $today->gt($end)) {
        $isActive = false;
    }

    if ($isActive && $discount > 0) {
        $discountAmount = $type == 'percent'
            ? ($price * $discount) / 100
            : $discount;

        $finalPrice = $price - $discountAmount;
    } else {
        $finalPrice = $price;
    }
?>


<div class="cm-row flex justify-between items-center mt-2">

    <?php if($isActive && $discount > 0): ?>
        <span class="text-gray-500 line-through">
            <?php echo e(number_format($price, 2)); ?> €
        </span>
    <?php endif; ?>

    <span class="cm-price text-gray-900 font-medium">
        <?php echo e(number_format($finalPrice, 2)); ?> €
    </span>

</div>


                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


  
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u827465954/domains/cadomarket.fr/public_html/resources/views/frontend/megamart/index.blade.php ENDPATH**/ ?>