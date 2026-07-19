<?php
require_once '../config/config.php';
require_once '../includes/helpers.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title><?php echo APP_TITLE; ?> - <?php echo APP_NAME; ?></title>
</head>

<body class="body">
    <div class="container">
        <div class="intro">
            <h1>Selamat Datang di Game Belajar Jam!</h1>
            <p class="subtitle">Kamu akan belajar membaca jam dengan cara yang menyenangkan. <br>Pilih level yang ingin
                kamu coba!</p>
        </div>

        <div class="animation">
            <!-- Animated analog clock -->
            <div class="clock-display">
                <div class="clock-face">
                    <!-- Hour markers -->
                    <?php for ($h = 1; $h <= 12; $h++): ?>
                    <?php $angle = ($h * 30) * (M_PI / 180) - M_PI/2; // 30 degrees per hour, offset by -90 degrees ?>
                    <?php $x = 50 + 40 * cos($angle); ?>
                    <?php $y = 50 + 40 * sin($angle); ?>
                    <div class="clock-number clock-hour-number"
                        style="left: <?php echo $x; ?>%; top: <?php echo $y; ?>%;">
                        <?php echo $h; ?>
                    </div>
                    <?php endfor; ?>

                    <!-- Minute ticks (including second markers) -->
                    <?php for ($m = 0; $m < 60; $m++): ?>
                    <?php if ($m % 5 != 0): // Skip positions where hour markers are ?>
                    <?php $angle = ($m * 6) * (M_PI / 180) - M_PI/2; // 6 degrees per minute, offset by -90 degrees ?>
                    <?php $x1 = 50 + 45 * cos($angle); ?>
                    <?php $y1 = 50 + 45 * sin($angle); ?>
                    <?php $x2 = 50 + 42 * cos($angle); // Inner point of the tick ?>
                    <?php $y2 = 50 + 42 * sin($angle); ?>
                    <div class="clock-tick" style="
                                left: <?php echo $x1; ?>%;
                                top: <?php echo $y1; ?>%;
                                transform: rotate(<?php echo $m * 6; ?>deg) translate(-50%, -50%)
                            "></div>
                    <?php endif; ?>
                    <?php endfor; ?>

                    <div class="hand hour-hand"></div>
                    <div class="hand minute-hand"></div>
                    <div class="hand second-hand"></div>
                    <div class="center-dot"></div>
                </div>
            </div>

           <!-- Level Selection -->
           <div class="level-selection">
               <h3>Pilih Level:</h3>
               <div class="level-buttons">
                   <a href="game.php?level=level1" class="btn btn-level1">Level 1</a>
                   <a href="game.php?level=level2" class="btn btn-level2">Level 2</a>
                   <a href="game.php?level=level3" class="btn btn-level3">Level 3</a>
               </div>
           </div>
           <div class="menu">
               <a href="learn.php" class="btn btn-learn">Mode Belajar</a>
               <a href="leaderboard.php" class="btn btn-leaderboard">Lihat Peringkat</a>
           </div>

            <script>
            function setDate() {
                const now = new Date();

                const seconds = now.getSeconds();
                const secondsDegrees = ((seconds / 60) * 360) + 90;
                const secondHand = document.querySelector('.second-hand');
                if (secondHand) {
                    secondHand.style.transform = `rotate(${secondsDegrees}deg)`;
                }

                const mins = now.getMinutes();
                const minsDegrees = ((mins / 60) * 360) + ((seconds / 60) * 6) + 90;
                const minuteHand = document.querySelector('.minute-hand');
                if (minuteHand) {
                    minuteHand.style.transform = `rotate(${minsDegrees}deg)`;
                }

                const hour = now.getHours();
                const hourDegrees = ((hour / 12) * 360) + ((mins / 60) * 30) + 90;
                const hourHand = document.querySelector('.hour-hand');
                if (hourHand) {
                    hourHand.style.transform = `rotate(${hourDegrees}deg)`;
                }
            }

            setInterval(setDate, 1000);
            setDate();
            </script>

        </div>
        </div>

        <!-- Audio Player Controls -->
        <div id="audio-controls" style="position: fixed; bottom: 20px; right: 20px; background: rgba(0,0,0,0.7); padding: 10px; border-radius: 10px; z-index: 1000;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <button id="play-pause-btn" style="background: #4CAF50; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">⏸</button>
                <label for="volume-control" style="color: white; font-size: 14px;">Volume:</label>
                <input type="range" id="volume-control" min="0" max="1" step="0.1" value="0.5" style="width: 80px;">
            </div>
        </div>

        <audio id="backsound" loop style="display: none;">
            <source src="../assets/audio/Backsound.mp3" type="audio/mpeg">
            Browser Anda tidak mendukung elemen audio.
        </audio>

        <script>
        // Audio controls functionality with cross-page persistence and position sync
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('backsound');
            const playPauseBtn = document.getElementById('play-pause-btn');
            const volumeControl = document.getElementById('volume-control');
            
            // Get audio state from sessionStorage or set defaults
            let audioState = JSON.parse(sessionStorage.getItem('audioState')) || {
                isPlaying: false,
                volume: 0.5,
                currentTime: 0
            };
            
            // Set initial volume from state
            audio.volume = audioState.volume;
            volumeControl.value = audioState.volume;
            
            // Update button based on play state
            playPauseBtn.textContent = audioState.isPlaying ? '⏸' : '▶';
            
            // Set initial current time from state
            audio.currentTime = audioState.currentTime;
            
            // Try to play audio automatically (with user interaction fallback)
            function attemptAutoPlay() {
                if (audioState.isPlaying) {
                    const playPromise = audio.play();
                    if (playPromise !== undefined) {
                        playPromise
                            .then(() => {
                                // Autoplay started successfully
                                audioState.isPlaying = true;
                                audio.currentTime = audioState.currentTime;
                                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                playPauseBtn.textContent = '⏸';
                            })
                            .catch(error => {
                                // Autoplay failed, user will need to click play
                                audioState.isPlaying = false;
                                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                playPauseBtn.textContent = '▶';
                            });
                    }
                }
            }
            
            // Attempt autoplay when page loads
            attemptAutoPlay();
            
            // Play/Pause functionality with better error handling
            playPauseBtn.addEventListener('click', function() {
                if (audio.paused) {
                    const playPromise = audio.play();
                    if (playPromise !== undefined) {
                        playPromise
                            .then(() => {
                                // Play started successfully
                                audioState.isPlaying = true;
                                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                playPauseBtn.textContent = '⏸';
                            })
                            .catch(error => {
                                console.log('Play error:', error);
                                // Retry with user interaction
                                audio.play().then(() => {
                                    audioState.isPlaying = true;
                                    sessionStorage.setItem('audioState', JSON.stringify(audioState));
                                    playPauseBtn.textContent = '⏸';
                                }).catch(e => {
                                    console.log('Play failed again:', e);
                                });
                            });
                    }
                } else {
                    audio.pause();
                    audioState.isPlaying = false;
                    sessionStorage.setItem('audioState', JSON.stringify(audioState));
                    playPauseBtn.textContent = '▶';
                }
            });
            
            // Volume control
            volumeControl.addEventListener('input', function() {
                audio.volume = volumeControl.value;
                audioState.volume = volumeControl.value;
                sessionStorage.setItem('audioState', JSON.stringify(audioState));
            });
            
            // Update audio state when audio ends naturally
            audio.addEventListener('ended', function() {
                audioState.isPlaying = false;
                audioState.currentTime = 0;
                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                playPauseBtn.textContent = '▶';
            });
            
            // Update audio state when audio is paused/stopped
            audio.addEventListener('pause', function() {
                audioState.isPlaying = false;
                audioState.currentTime = audio.currentTime;
                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                playPauseBtn.textContent = '▶';
            });
            
            // Update audio state when audio starts playing
            audio.addEventListener('play', function() {
                audioState.isPlaying = true;
                sessionStorage.setItem('audioState', JSON.stringify(audioState));
                playPauseBtn.textContent = '⏸';
            });
            
            // Periodically update current time to maintain sync
            setInterval(function() {
                if (!audio.paused) {
                    audioState.currentTime = audio.currentTime;
                    sessionStorage.setItem('audioState', JSON.stringify(audioState));
                }
            }, 100); // Update every 100ms for smoother sync
            
            // Handle page visibility changes to maintain audio state
            document.addEventListener('visibilitychange', function() {
                if (document.visibilityState === 'visible') {
                    // Update button state when page becomes visible
                    playPauseBtn.textContent = audioState.isPlaying ? '⏸' : '▶';
                }
            });
            
            // Handle beforeunload to maintain state
            window.addEventListener('beforeunload', function() {
                audioState.isPlaying = !audio.paused;
                audioState.currentTime = audio.currentTime;
                sessionStorage.setItem('audioState', JSON.stringify(audioState));
            });
            
            // Show audio controls on index page
            document.getElementById('audio-controls').style.display = 'block';
            
            // Ensure button remains responsive
            playPauseBtn.addEventListener('touchstart', function(e) {
                e.preventDefault(); // Prevent default touch behavior that might interfere
            });
            
            playPauseBtn.addEventListener('mousedown', function(e) {
                e.preventDefault(); // Prevent default mouse behavior that might interfere
            });
            
            // Handle potential issues with button focus
            playPauseBtn.addEventListener('focus', function() {
                this.blur(); // Remove focus to prevent visual artifacts
            });
        });
        </script>

</body>

</html>
