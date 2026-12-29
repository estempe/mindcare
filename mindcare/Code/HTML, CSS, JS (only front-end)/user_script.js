document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('emergencyModal');
    const sosBtn = document.querySelector('.sos-btn');
    const closeModalBtn = document.querySelector('.close-modal-btn');

    function toggleModal(show) {
        if (modal) {
            modal.style.display = show ? 'flex' : 'none';
        }
    }

    if (sosBtn) {
        sosBtn.addEventListener('click', function() {
            toggleModal(true);
        });
    }

    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            toggleModal(false);
        });
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            toggleModal(false);
        }
    }


    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const email = loginForm.querySelector('input[type="email"]').value;
            const password = loginForm.querySelector('input[type="password"]').value;

            if(email && password) {
                window.location.href = "index.html"; 
            } else {
                alert("Mohon isi email dan password!");
            }
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const name = registerForm.querySelector('input[type="text"]').value;
            const email = registerForm.querySelector('input[type="email"]').value;
            const phone = registerForm.querySelector('input[type="tel"]').value; 
            const password = registerForm.querySelector('input[type="password"]').value;

            if(name && email && password && phone) {
                alert("Pendaftaran Berhasil! Silakan Login.");
                window.location.href = "login.html"; 
            } else {
                alert("Mohon lengkapi semua data pendaftaran!");
            }
        });
    }

    const articlesGrid = document.getElementById('articlesGrid');
    if (articlesGrid) { 
        const tabButtons = document.querySelectorAll('.tab-btn');
        const articles = document.querySelectorAll('.article-card');

        function runFilter(category) {
            tabButtons.forEach(btn => {
                if(btn.innerText.toLowerCase() === category) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            articles.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                const isRep = card.getAttribute('data-representative');

                if (category === 'semua') {
                    if (isRep === 'true') card.style.display = 'block';
                    else card.style.display = 'none';
                } else {
                    if (cardCat === category) card.style.display = 'block';
                    else card.style.display = 'none';
                }
            });
        }

        tabButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                runFilter(this.innerText.toLowerCase());
            });
        });
        runFilter('semua');
    }

    const quizSection = document.getElementById('quizSection');
    if (quizSection) {
        const submitBtn = document.getElementById('submitQuiz');
        if(submitBtn) {
            submitBtn.addEventListener('click', function() {
                let totalScore = 0;
                let answeredCount = 0;
                const totalQuestions = 5;

                for (let i = 1; i <= totalQuestions; i++) {
                    const radios = document.getElementsByName('q' + i);
                    let answered = false;
                    for (let radio of radios) {
                        if (radio.checked) {
                            totalScore += parseInt(radio.value);
                            answered = true;
                            break;
                        }
                    }
                    if (answered) answeredCount++;
                }

                if (answeredCount < totalQuestions) {
                    alert("Mohon isi semua pertanyaan sebelum melihat hasil.");
                    return;
                }
                displayQuizResult(totalScore);
            });
        }
    }

    function displayQuizResult(score) {
        document.getElementById('quizSection').classList.add('hidden');
        document.getElementById('resultSection').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });

        const scoreElement = document.getElementById('finalScore');
        const iconElement = document.getElementById('resultIcon');
        const textElement = document.getElementById('resultText');
        const consultBtn = document.getElementById('consultBtn');
        
        scoreElement.innerText = score;

        if (score <= 5) {
            scoreElement.style.color = "#26a69a"; 
            iconElement.style.color = "#26a69a";
            iconElement.innerHTML = '<i class="fas fa-smile"></i>';
            textElement.innerHTML = "Kondisi Mental Anda Sehat. Pertahankan gaya hidup positif!";
            consultBtn.innerText = "Lihat Artikel Edukasi";
            consultBtn.href = "edukasi.html";
        } else if (score <= 10) {
            scoreElement.style.color = "#fbc02d"; 
            iconElement.style.color = "#fbc02d";
            iconElement.innerHTML = '<i class="fas fa-meh"></i>';
            textElement.innerHTML = "Indikasi Stres Ringan hingga Sedang. Istirahatlah sejenak.";
            consultBtn.innerText = "Cari Konselor";
            consultBtn.href = "konseling.html";
        } else {
            scoreElement.style.color = "#bf5e4f"; 
            iconElement.style.color = "#bf5e4f";
            iconElement.innerHTML = '<i class="fas fa-clipboard-check"></i>';
            textElement.innerHTML = "Indikasi Stres Sedang/Berat. Disarankan konsultasi profesional.";
            consultBtn.innerText = "Cari Konselor";
            consultBtn.href = "konseling.html";
        }
    }
});