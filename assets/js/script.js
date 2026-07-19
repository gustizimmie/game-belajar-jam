// Script untuk Game Belajar Jam

// Fungsi untuk animasi header
function animateHeader() {
    const header = document.querySelector('header h1');
    if (header) {
        // Tambahkan animasi sederhana
        header.style.transition = 'all 0.5s ease';
        header.style.transform = 'scale(1.05)';
        
        setTimeout(() => {z
            header.style.transform = 'scale(1)';
        }, 500);
    }
}

// Fungsi untuk animasi tombol
function animateButtons() {
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', () => {
            button.style.transform = 'scale(1.05)';
        });
        
        button.addEventListener('mouseleave', () => {
            button.style.transform = 'scale(1)';
        });
    });
}

// Fungsi untuk animasi saat jawaban benar
function showCorrectAnimation() {
    const main = document.querySelector('main');
    if (main) {
        // Tambahkan efek animasi
        main.style.transition = 'background-color 0.5s ease';
        main.style.backgroundColor = '#d4edda';
        
        setTimeout(() => {
            main.style.backgroundColor = '';
        }, 100);
    }
}

// Fungsi untuk animasi saat jawaban salah
function showWrongAnimation() {
    const main = document.querySelector('main');
    if (main) {
        // Tambahkan efek animasi
        main.style.transition = 'background-color 0.5s ease';
        main.style.backgroundColor = '#f8d7da';
        
        setTimeout(() => {
            main.style.backgroundColor = '';
        }, 100);
    }
}

// Fungsi untuk menangani pengiriman form dengan animasi
function handleFormSubmit() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        // Jangan terapkan animasi untuk form di halaman game
        if (form.id === 'game-form') {
            return;
        }
        
        form.addEventListener('submit', function(e) {
            // Tambahkan animasi loading
            const submitButtons = form.querySelectorAll('button[type="submit"]');
            submitButtons.forEach(button => {
                button.innerHTML = 'Memproses...';
                button.disabled = true;
            });
        });
    });
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', () => {
    animateHeader();
    animateButtons();
    handleFormSubmit();
    
    // Tambahkan event listener untuk tombol opsi di halaman game
    const optionButtons = document.querySelectorAll('.btn-option');
    optionButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Tambahkan efek visual saat tombol diklik
            this.style.transform = 'scale(0.95)';
            this.style.opacity = '0.8';
        });
    });
});

// Fungsi untuk animasi timer
function animateTimer() {
    const timerElement = document.getElementById('time-left');
    if (timerElement) {
        const timeLeft = parseInt(timerElement.textContent);
        
        if (timeLeft <= 5) {
            timerElement.style.color = '#e74c3c';
            timerElement.style.fontSize = '2.5em';
            timerElement.style.fontWeight = 'bold';
            
            // Tambahkan animasi berkedip
            setInterval(() => {
                timerElement.style.visibility = timerElement.style.visibility === 'hidden' ? 'visible' : 'hidden';
            }, 500);
        }
    }
}

// Panggil fungsi animasi timer setiap detik jika ada timer
if (document.getElementById('time-left')) {
    setInterval(animateTimer, 1000);
}

// Audio backsound functionality
document.addEventListener('DOMContentLoaded', () => {
    // Initialize audio elements
    const audio = document.getElementById('backsound-audio');
    const playBtn = document.getElementById('audio-play-btn');
    const volumeControl = document.getElementById('audio-volume');
    const audioControls = document.getElementById('audio-controls');
    
    // Show audio controls if audio element exists
    if (audio) {
        audioControls.style.display = 'flex';
        
        // Set initial volume
        audio.volume = volumeControl.value;
        
        // Play/pause button functionality
        playBtn.addEventListener('click', () => {
            if (audio.paused) {
                audio.play()
                    .then(() => {
                        playBtn.innerHTML = '⏸';
                    })
                    .catch(e => {
                        console.log('Audio play failed:', e);
                    });
            } else {
                audio.pause();
                playBtn.innerHTML = '▶';
            }
        });
        
        // Volume control functionality
        volumeControl.addEventListener('input', () => {
            audio.volume = volumeControl.value;
        });
        
        // Update play button when audio ends or pauses
        audio.addEventListener('pause', () => {
            playBtn.innerHTML = '▶';
        });
        
        audio.addEventListener('play', () => {
            playBtn.innerHTML = '⏸';
        });
    }
});