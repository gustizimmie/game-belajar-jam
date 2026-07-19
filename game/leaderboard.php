<?php
require_once '../config/config.php';
require_once '../includes/helpers.php';

// Ambil parameter level dari URL
$selectedLevel = isset($_GET['level']) ? $_GET['level'] : 'all';

// Ambil skor-skor berdasarkan level yang dipilih
if ($selectedLevel === 'all') {
    $topScores = getScores(); // Semua skor tanpa filter level
} else {
    $topScores = getScores($selectedLevel);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Leaderboard - <?php echo APP_NAME; ?></title>
    <style>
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
    </style>
</head>

<body class="body">
    <div class="container">
        <h1>Leaderboard <?php echo APP_NAME; ?></h1>

        <!-- Filter Level -->
        <div class="level-filters">
            <a href="?level=all" class="filter-btn <?php echo $selectedLevel === 'all' ? 'active' : ''; ?>">Semua
                Level</a>
            <a href="?level=level1" class="filter-btn <?php echo $selectedLevel === 'level1' ? 'active' : ''; ?>">Level
                1</a>
            <a href="?level=level2" class="filter-btn <?php echo $selectedLevel === 'level2' ? 'active' : ''; ?>">Level
                2</a>
            <a href="?level=level3" class="filter-btn <?php echo $selectedLevel === 'level3' ? 'active' : ''; ?>">Level
                3</a>
        </div>

        <?php if (count($topScores) > 0): ?>
        <table class="leaderboard">
            <thead>
                <tr>
                    <th class="rank">Peringkat</th>
                    <th class="name">Nama</th>
                    <th class="level-column">Level</th>
                    <th class="score-leaderboard">Skor (%)</th>
                    <th class="accuracy">Akurasi</th>
                    <th class="date">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topScores as $index => $score): ?>
                <tr class="<?php
                            echo $index === 0 ? 'gold' :
                                 ($index === 1 ? 'silver' :
                                 ($index === 2 ? 'bronze' : '')); ?>">
                    <td class="rank"><?php echo $index + 1; ?></td>
                    <td class="name"><?php echo htmlspecialchars($score['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td class="level-column"><?php echo ucfirst(str_replace('level', 'Level ', $score['level'])); ?>
                    </td>
                    <td class="score-leaderboard"><?php echo round($score['score'], 2); ?>%</td>
                    <td class="accuracy"><?php echo isset($score['accuracy']) ? round($score['accuracy'], 1) . '%' : 'N/A'; ?></td>
                    <td class="date"><?php echo $score['date']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-scores">
            Belum ada skor tersimpan. Jadilah yang pertama bermain!
        </div>
        <?php endif; ?>

        <div class="links">
            <a href="index.php" class="btn">Menu Utama</a>
            <a href="learn.php" class="btn">Belajar Dahulu</a>
        </div>
    </div>

         <!-- Audio Player Controls -->
         <div id="audio-controls" style="position: fixed; bottom: 20px; right: 20px; background: rgba(0,0,0.7); padding: 10px; border-radius: 10px; z-index: 1000; display: none;">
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