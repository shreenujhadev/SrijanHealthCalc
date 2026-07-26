// assets/js/script.js

// --- Dark Mode Logic ---
const themeToggleBtns = document.querySelectorAll('.theme-toggle-btn');

if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    themeToggleBtns.forEach(btn => btn.textContent = '☀️ Light Mode');
}

themeToggleBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        themeToggleBtns.forEach(b => b.textContent = isDark ? '☀️ Light Mode' : '🌙 Dark Mode');
    });
});

// --- Calculator & Slider Logic ---
const calcForm = document.getElementById('calc-form');

if (calcForm) {
    // Two-way binding for Weight
    const weightNum = document.getElementById('weight-num');
    const weightRange = document.getElementById('weight-range');
    weightNum.addEventListener('input', () => weightRange.value = weightNum.value);
    weightRange.addEventListener('input', () => weightNum.value = weightRange.value);

    // Two-way binding for Height
    const heightNum = document.getElementById('height-num');
    const heightRange = document.getElementById('height-range');
    heightNum.addEventListener('input', () => heightRange.value = heightNum.value);
    heightRange.addEventListener('input', () => heightNum.value = heightRange.value);

    calcForm.addEventListener('submit', async (e) => {
        e.preventDefault(); 
        const btn = e.target.querySelector('button');
        const originalText = btn.textContent;
        btn.textContent = 'Processing...';
        btn.disabled = true;

        const resultBox = document.getElementById('result-box');
        const aiText = document.getElementById('ai-suggestion-text');
        
        resultBox.classList.remove('hidden');
        aiText.textContent = "Connecting to AI... Please wait.";

        const formData = new FormData();
        formData.append('weight', weightNum.value);
        formData.append('height', heightNum.value);

        try {
            const response = await fetch('api/calculate.php', { method: 'POST', body: formData });
            const result = await response.json();
            
            if (result.status === 'success') {
                document.getElementById('bmi-score').textContent = result.bmi;
                aiText.textContent = result.suggestion;
                
                // Calculate visual scale indicator position (Mapping BMI 10 to 40 roughly onto 0-100%)
                let bmi = parseFloat(result.bmi);
                let percentage = ((bmi - 10) / (40 - 10)) * 100;
                percentage = Math.max(0, Math.min(100, percentage)); // Clamp between 0 and 100
                document.getElementById('scale-indicator').style.left = `${percentage}%`;

            } else {
                aiText.textContent = "Error: " + result.message;
            }
        } catch (error) {
            aiText.textContent = "Error connecting to backend server.";
        }
        
        btn.textContent = originalText;
        btn.disabled = false;
    });
}