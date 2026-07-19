<?php
require_once '../config/config.php';
require_once '../includes/helpers.php';

// Get the level from the URL parameter
$level = isset($_GET['level']) ? $_GET['level'] : 'level1';
$level = $_GET['level'] ?? 'level1';
// Define examples for each level
$examples = [];
switch($level) {
    case 'level1':
        $examples = [
            ['hour' => 12, 'minute' => 0, 'description' => 'Jam 12:00'],
            ['hour' => 1, 'minute' => 0, 'description' => 'Jam 1:00'],
            ['hour' => 2, 'minute' => 0, 'description' => 'Jam 2:00'],
            ['hour' => 3, 'minute' => 0, 'description' => 'Jam 3:00'],
            ['hour' => 4, 'minute' => 0, 'description' => 'Jam 4:00'],
            ['hour' => 5, 'minute' => 0, 'description' => 'Jam 5:00'],
            ['hour' => 6, 'minute' => 0, 'description' => 'Jam 6:00'],
            ['hour' => 7, 'minute' => 0, 'description' => 'Jam 7:00'],
            ['hour' => 8, 'minute' => 0, 'description' => 'Jam 8:00'],
            ['hour' => 9, 'minute' => 0, 'description' => 'Jam 9:00'],
            ['hour' => 10, 'minute' => 0, 'description' => 'Jam 10:00'],
            ['hour' => 11, 'minute' => 0, 'description' => 'Jam 11:00'],
        ];
        $level_title = 'Level 1 - Jam Penuh';
        $level_description = 'Pada level ini, kamu akan belajar membaca jam penuh. Jarum pendek menunjukkan jam, dan jarum panjang menunjuk ke 12.';
        break;
    case 'level2':
        $examples = [
            ['hour' => 3, 'minute' => 0, 'description' => 'Jam 3:00'],
            ['hour' => 3, 'minute' => 15, 'description' => 'Jam 3:15 (Seperempat jam)'],
            ['hour' => 3, 'minute' => 30, 'description' => 'Jam 3:30 (Setengah jam)'],
            ['hour' => 3, 'minute' => 45, 'description' => 'Jam 3:45 (Seperempat sebelum jam 4)'],
            ['hour' => 6, 'minute' => 0, 'description' => 'Jam 6:00'],
            ['hour' => 6, 'minute' => 15, 'description' => 'Jam 6:15'],
            ['hour' => 6, 'minute' => 30, 'description' => 'Jam 6:30'],
            ['hour' => 6, 'minute' => 45, 'description' => 'Jam 6:45'],
            ['hour' => 9, 'minute' => 0, 'description' => 'Jam 9:00'],
            ['hour' => 9, 'minute' => 15, 'description' => 'Jam 9:15'],
            ['hour' => 9, 'minute' => 30, 'description' => 'Jam 9:30'],
            ['hour' => 9, 'minute' => 45, 'description' => 'Jam 9:45'],
        ];
        $level_title = 'Level 2 - Setengah & Seperempat Jam';
        $level_description = 'Pada level ini, kamu akan belajar membaca setengah jam (30 menit) dan seperempat jam (15 menit).';
        break;
    case 'level3':
        $examples = [
            ['hour' => 2, 'minute' => 5, 'description' => 'Jam 2:05'],
            ['hour' => 4, 'minute' => 17, 'description' => 'Jam 4:17'],
            ['hour' => 7, 'minute' => 23, 'description' => 'Jam 7:23'],
            ['hour' => 10, 'minute' => 35, 'description' => 'Jam 10:35'],
            ['hour' => 1, 'minute' => 42, 'description' => 'Jam 1:42'],
            ['hour' => 5, 'minute' => 55, 'description' => 'Jam 5:55'],
            ['hour' => 8, 'minute' => 8, 'description' => 'Jam 8:08'],
            ['hour' => 11, 'minute' => 50, 'description' => 'Jam 11:50'],
        ];
        $level_title = 'Level 3 - Menit Lengkap';
        $level_description = 'Pada level ini, kamu akan belajar membaca semua menit. Latih membaca posisi jarum menit dengan tepat.';
        break;
    default:
        $examples = [
            ['hour' => 12, 'minute' => 0, 'description' => 'Jam 12:00'],
            ['hour' => 1, 'minute' => 0, 'description' => 'Jam 1:00'],
            ['hour' => 2, 'minute' => 0, 'description' => 'Jam 2:00'],
            ['hour' => 3, 'minute' => 0, 'description' => 'Jam 3:00'],
        ];
        $level_title = 'Level 1 - Jam Penuh';
        $level_description = 'Pada level ini, kamu akan belajar membaca jam penuh. Jarum pendek menunjukkan jam, dan jarum panjang menunjuk ke 12.';
        break;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Belajar Jam - <?php echo APP_NAME; ?></title>
    <style>
        body{
            background: url(../assets/img/bg-main.jpg);
        }
        .container{
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 95%;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.2); /* putih transparan (20%) */
            backdrop-filter: blur(10px);        /* efek blur pada background */
             -webkit-backdrop-filter: blur(10px); /* untuk Safari */
            border: 1px solid rgba(255, 255, 255, 0.3); /* garis tipis elegan */
        }
        .clock-examples {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            padding: 0 15px;
            margin: 30px 0;
        }
        
        .clock-example {
            background: rgba(249, 246, 252, 0.7);
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(86, 66, 18, 0.3);
            text-align: center;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(204, 174, 252, 0.5);
            min-width: 0; /* Prevent grid items from overflowing */
        }
        
        .clock-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            width: 100%;
        }
        .subtitle{
            margin: 20px;  
            color: white;
        }
        @media screen and (max-width: 1200px) {
            .clock-examples {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media screen and (max-width: 900px) {
            .clock-examples {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media screen and (max-width: 600px) {
            .clock-examples {
                grid-template-columns: 1fr;
                padding: 0 10px;
            }
            
            .clock-example {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Belajar Membaca Jam</h1>
        <div class="subtitle"><?php echo $level_title; ?></div>
        <p class="subtitle"><?php echo $level_description; ?></p>
        <div class="level-buttons">
    <a href="?level=level1" class="btn btn-level1 <?= $level=='level1' ? 'active' : '' ?>">Level 1</a>
    <a href="?level=level2" class="btn btn-level2 <?= $level=='level2' ? 'active' : '' ?>">Level 2</a>
    <a href="?level=level3" class="btn btn-level3 <?= $level=='level3' ? 'active' : '' ?>">Level 3</a>
</div>

        <a href="index.php" class="btn btn-back">Kembali ke Menu</a>
        <div class="clock-examples" >
            <?php foreach ($examples as $index => $example): ?>
            <div class="clock-example">
                <h3><?php echo $example['description']; ?></h3>
                <div class="clock-container">
                    <div class="analog-clock">
                        <div class="clock-display" id="analog-clock-<?php echo $index; ?>">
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

                                <!-- Minute ticks -->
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

                                <div class="hand hour-hand" id="hour-hand-<?php echo $index; ?>"></div>
                                <div class="hand minute-hand" id="minute-hand-<?php echo $index; ?>"></div>
                                <div class="center-dot"></div>
                            </div>
                        </div>
                        <div class="clock-label">Jam Analog</div>
                    </div>

                    <!-- <div class="digital-clock">
                        <div class="time-display" id="digital-clock-<?php echo $index; ?>">
                            <?php echo sprintf('%02d:%02d', $example['hour'], $example['minute']); ?>
                        </div>
                        <div class="clock-label">Jam Digital</div>
                    </div> -->
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
    // Function to set the clock to a specific time
    function setClockTime(hour, minute, hourHandId, minuteHandId) {
        // Calculate degrees for each hand
        const minutesDegrees = ((minute / 60) * 360) + 90;
        const hoursDegrees = ((hour % 12) / 12) * 360 + ((minute / 60) * 30) + 90;

        // Apply rotation to hands
        document.getElementById(hourHandId).style.transform = `rotate(${hoursDegrees}deg)`;
        document.getElementById(minuteHandId).style.transform = `rotate(${minutesDegrees}deg)`;
    }

    // Initialize all clocks when the page loads
    document.addEventListener('DOMContentLoaded', function() {
        <?php foreach ($examples as $index => $example): ?>
        setClockTime(<?php echo $example['hour']; ?>, <?php echo $example['minute']; ?>,
            'hour-hand-<?php echo $index; ?>', 'minute-hand-<?php echo $index; ?>');
        <?php endforeach; ?>
    });
    </script>

         <!-- Audio Player Controls -->
         <div id="audio-controls" style="position: fixed; bottom: 20px; right: 20px; background: rgba(0,0,0,0.7); padding: 10px; border-radius: 10px; z-index: 1000; display: none;">
             <div style="display: flex; align-items: center; gap: 10px;">
                 <button id="play-pause-btn" style="background: #4CAF50; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">⏸</button>
                 <label for="volume-control" style="color: white; font-size: 14px;">Volume:</label>
                 <input type="range" id="volume-control" min="0" max="1" step="0.1" value="0.5" style="width: 80px;">
             </div>
         </div>

         <audio id="backsound" loop style="display: none;">
             <source src="../assets/audio/Backsound.mp3" type=  "audio/mpeg">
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
             }, 10); // Update every 100ms for smoother sync
             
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
             
             // Hide audio controls on non-index pages
             document.getElementById('audio-controls').style.display = 'none';
             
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