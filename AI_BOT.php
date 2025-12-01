<?php

/**
 * AI Bot - 3D Interactive Bot with Speech
 * This page displays a 3D AI Bot that can greet you and wave
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D AI Bot - Say Hello & Wave</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 900px;
            width: 100%;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
            font-size: 2.5em;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }

        .bot-section {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            perspective: 1000px;
        }

        #canvas3d {
            display: block;
            width: 100%;
            max-width: 500px;
            height: 500px;
            border-radius: 15px;
            background: linear-gradient(to bottom, #87ceeb 0%, #e0f6ff 100%);
        }

        .controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        button {
            padding: 15px 30px;
            font-size: 1.1em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-hello {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-hello:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-wave {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        .btn-wave:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 87, 108, 0.4);
        }

        .btn-dance {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }

        .btn-dance:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(79, 172, 254, 0.4);
        }

        .speech-bubble {
            background: #f0f0f0;
            border-radius: 15px;
            padding: 20px;
            margin: 20px auto;
            max-width: 400px;
            text-align: center;
            font-size: 1.1em;
            color: #333;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .speech-bubble.hidden {
            display: none;
        }

        .info {
            background: #e3f2fd;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 0.95em;
            color: #333;
        }

        .loading {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #667eea;
            margin: 0 3px;
            animation: bounce 1.4s infinite;
        }

        .loading:nth-child(2) {
            animation-delay: 0.2s;
        }

        .loading:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes bounce {

            0%,
            80%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            40% {
                transform: scale(1.2);
                opacity: 1;
            }
        }

        .mode-toggle {
            text-align: center;
            margin-bottom: 20px;
        }

        .mode-toggle button {
            padding: 8px 15px;
            font-size: 0.9em;
            margin: 0 5px;
            background: #f0f0f0;
            color: #333;
            border: 2px solid #ddd;
        }

        .mode-toggle button.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .btn-code {
            background: linear-gradient(135deg, #ffa500 0%, #ff6347 100%);
            color: white;
        }

        .btn-code:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 165, 0, 0.4);
        }

        .code-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            overflow: auto;
        }

        .code-modal.show {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .code-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 90%;
            width: 900px;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .code-content h2 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .code-block {
            background: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.85em;
            line-height: 1.6;
            color: #333;
            max-height: 500px;
            overflow-y: auto;
        }

        .code-block code {
            color: #d63384;
        }

        .close-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .close-btn:hover {
            background: #ff5252;
            transform: scale(1.1);
        }

        .copy-btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .copy-btn:hover {
            background: #764ba2;
            transform: translateY(-2px);
        }

        .copy-btn.copied {
            background: #4CAF50;
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 1.8em;
            }

            .container {
                padding: 20px;
            }

            button {
                padding: 12px 20px;
                font-size: 1em;
            }

            #canvas3d {
                max-width: 100%;
                height: 350px;
            }

            .code-content {
                max-width: 95%;
                padding: 20px;
            }

            .code-block {
                font-size: 0.75em;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>🤖 AI Bot</h1>
        <p class="subtitle">Click the buttons to make your bot say hello and wave!</p>

        <div class="mode-toggle">
            <button class="mode-btn active" data-mode="3d">3D Mode</button>
            <button class="mode-btn" data-mode="2d">2D Mode</button>
        </div>

        <div class="bot-section" id="botSection">
            <canvas id="canvas3d"></canvas>
        </div>

        <div class="controls">
            <button class="btn-hello" onclick="botSayHello()">👋 Say Hello</button>
            <button class="btn-wave" onclick="botWave()">🙋 Wave Hand</button>
            <button class="btn-dance" onclick="botDance()">💃 Dance</button>
            <button class="btn-code" onclick="showCodeModal()">📄 Show Code</button>
        </div>

        <div class="speech-bubble hidden" id="speechBubble"></div>

        <div class="info">
            <strong>ℹ️ How to interact:</strong> Click the buttons above to make the bot greet you, wave its hand, or dance! Try switching between 3D and 2D modes to see different animation styles.
        </div>
    </div>

    <!-- Code Modal -->
    <div id="codeModal" class="code-modal">
        <div class="code-content">
            <button class="close-btn" onclick="closeCodeModal()">✕</button>
            <h2>📄 AI Bot Source Code</h2>
            <div class="code-block" id="codeBlock">
                <code id="codeText"></code>
            </div>
            <button class="copy-btn" onclick="copyCode()">📋 Copy Code</button>
        </div>
    </div>

    <script>
        let isMode3D = true;
        let botState = {
            armAngle: 0,
            bodyRotation: 0,
            speaking: false,
            waving: false,
            dancing: false
        };

        // Initialize Canvas
        const canvas = document.getElementById('canvas3d');
        const ctx = canvas.getContext('2d');

        // Handle canvas size
        function resizeCanvas() {
            const rect = canvas.parentElement.getBoundingClientRect();
            canvas.width = rect.width;
            canvas.height = rect.height;
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        // Mode Toggle
        document.querySelectorAll('.mode-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                isMode3D = this.dataset.mode === '3d';
                document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                // Clear the canvas for next draw
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                // Reset state
                botState = {
                    armAngle: 0,
                    bodyRotation: 0,
                    speaking: false,
                    waving: false,
                    dancing: false
                };
            });
        });

        // 3D Bot Drawing
        function draw3DBot() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const scale = Math.min(canvas.width, canvas.height) / 400;

            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.scale(scale, scale);

            // Body (3D effect with shadow)
            ctx.fillStyle = '#FF6B9D';
            ctx.shadowColor = 'rgba(0, 0, 0, 0.3)';
            ctx.shadowBlur = 15;
            ctx.shadowOffsetX = 5;
            ctx.shadowOffsetY = 10;

            ctx.beginPath();
            ctx.ellipse(0, 20, 40, 60, 0, 0, Math.PI * 2);
            ctx.fill();

            // 3D effect - side gradient
            ctx.fillStyle = '#E91E63';
            ctx.beginPath();
            ctx.ellipse(35, 20, 15, 60, 0.3, 0, Math.PI * 2);
            ctx.fill();

            ctx.shadowColor = 'transparent';

            // Head (3D sphere effect)
            ctx.fillStyle = '#FFB74D';
            ctx.beginPath();
            ctx.arc(0, -50, 30, 0, Math.PI * 2);
            ctx.fill();

            // Head shine (3D effect)
            ctx.fillStyle = 'rgba(255, 255, 255, 0.4)';
            ctx.beginPath();
            ctx.arc(-10, -65, 12, 0, Math.PI * 2);
            ctx.fill();

            // Eyes
            ctx.fillStyle = '#000';
            ctx.beginPath();
            ctx.arc(-12, -50, 6, 0, Math.PI * 2);
            ctx.fill();
            ctx.beginPath();
            ctx.arc(12, -50, 6, 0, Math.PI * 2);
            ctx.fill();

            // Eye shine (alive effect)
            ctx.fillStyle = '#fff';
            ctx.beginPath();
            ctx.arc(-10, -52, 3, 0, Math.PI * 2);
            ctx.fill();
            ctx.beginPath();
            ctx.arc(14, -52, 3, 0, Math.PI * 2);
            ctx.fill();

            // Mouth - happy smile
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(0, -35, 10, 0.2, Math.PI - 0.2);
            ctx.stroke();

            // Speaking animation
            if (botState.speaking) {
                ctx.fillStyle = '#FF4081';
                ctx.beginPath();
                ctx.ellipse(0, -33, 8, 6, 0, 0, Math.PI * 2);
                ctx.fill();
            }

            // Left Arm
            ctx.strokeStyle = '#FF6B9D';
            ctx.lineWidth = 15;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-35, -10);
            const leftArmX = -35 - 45 * Math.cos(botState.armAngle);
            const leftArmY = -10 + 45 * Math.sin(botState.armAngle);
            ctx.lineTo(leftArmX, leftArmY);
            ctx.stroke();

            // Left Hand
            ctx.fillStyle = '#FFB74D';
            ctx.beginPath();
            ctx.arc(leftArmX, leftArmY, 10, 0, Math.PI * 2);
            ctx.fill();

            // Right Arm (for waving)
            const rightArmAngle = botState.waving ? Math.sin(Date.now() / 100) * 0.8 : 0;
            ctx.strokeStyle = '#FF6B9D';
            ctx.lineWidth = 15;
            ctx.beginPath();
            ctx.moveTo(35, -10);
            const rightArmX = 35 + 45 * Math.cos(Math.PI - rightArmAngle);
            const rightArmY = -10 + 45 * Math.sin(Math.PI - rightArmAngle);
            ctx.lineTo(rightArmX, rightArmY);
            ctx.stroke();

            // Right Hand
            ctx.fillStyle = '#FFB74D';
            ctx.beginPath();
            ctx.arc(rightArmX, rightArmY, 10, 0, Math.PI * 2);
            ctx.fill();

            // Legs
            ctx.strokeStyle = '#4CAF50';
            ctx.lineWidth = 12;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-20, 75);
            ctx.lineTo(-20, 120);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(20, 75);
            ctx.lineTo(20, 120);
            ctx.stroke();

            // Feet
            ctx.fillStyle = '#2E7D32';
            ctx.beginPath();
            ctx.ellipse(-20, 125, 15, 8, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.beginPath();
            ctx.ellipse(20, 125, 15, 8, 0, 0, Math.PI * 2);
            ctx.fill();

            // Dance animation
            if (botState.dancing) {
                const danceOffset = Math.sin(Date.now() / 100) * 10;
                ctx.fillStyle = 'rgba(255, 107, 157, 0.1)';
                ctx.beginPath();
                ctx.arc(danceOffset, 130, 60, 0, Math.PI * 2);
                ctx.fill();
            }

            ctx.restore();
        }

        // 2D Simple Bot Drawing
        function draw2DBot() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const scale = Math.min(canvas.width, canvas.height) / 350;

            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.scale(scale, scale);

            // Body
            ctx.fillStyle = '#FF6B9D';
            ctx.fillRect(-30, 0, 60, 80);

            // Head
            ctx.fillStyle = '#FFB74D';
            ctx.beginPath();
            ctx.arc(0, -40, 25, 0, Math.PI * 2);
            ctx.fill();

            // Eyes
            ctx.fillStyle = '#000';
            ctx.beginPath();
            ctx.arc(-10, -45, 5, 0, Math.PI * 2);
            ctx.fill();
            ctx.beginPath();
            ctx.arc(10, -45, 5, 0, Math.PI * 2);
            ctx.fill();

            // Mouth - animated
            if (botState.speaking) {
                ctx.strokeStyle = '#000';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.arc(0, -30, 8, 0.3, Math.PI - 0.3);
                ctx.stroke();
            } else {
                ctx.strokeStyle = '#000';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.arc(0, -32, 8, 0.4, Math.PI - 0.4);
                ctx.stroke();
            }

            // Left Arm
            ctx.strokeStyle = '#FF6B9D';
            ctx.lineWidth = 12;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-30, 10);
            ctx.lineTo(-60 - 15 * Math.sin(botState.armAngle), 10 + 20 * Math.cos(botState.armAngle));
            ctx.stroke();

            // Right Arm (waving)
            const waveAngle = botState.waving ? Math.sin(Date.now() / 80) * Math.PI / 3 : 0;
            ctx.strokeStyle = '#FF6B9D';
            ctx.lineWidth = 12;
            ctx.beginPath();
            ctx.moveTo(30, 10);
            ctx.lineTo(60 + 35 * Math.sin(waveAngle), 10 - 20 * Math.cos(waveAngle));
            ctx.stroke();

            // Left Leg
            ctx.strokeStyle = '#4CAF50';
            ctx.lineWidth = 10;
            ctx.lineCap = 'round';
            ctx.beginPath();
            ctx.moveTo(-15, 80);
            ctx.lineTo(-15, 120);
            ctx.stroke();

            // Right Leg
            ctx.beginPath();
            ctx.moveTo(15, 80);
            ctx.lineTo(15, 120);
            ctx.stroke();

            ctx.restore();
        }

        // Animation Loop
        function animate() {
            if (isMode3D) {
                draw3DBot();
            } else {
                draw2DBot();
            }
            requestAnimationFrame(animate);
        }

        animate();

        // Bot Actions
        function botSayHello() {
            botState.speaking = true;
            showSpeechBubble("Hello there! 👋 Nice to meet you!");

            // Animate arm
            let armMovement = 0;
            const armInterval = setInterval(() => {
                botState.armAngle = Math.sin(armMovement) * 0.8;
                armMovement += 0.1;

                if (armMovement > Math.PI * 2) {
                    clearInterval(armInterval);
                    botState.armAngle = 0;
                    botState.speaking = false;
                }
            }, 50);

            // Text-to-speech
            speakText("Hello! Nice to meet you!");
        }

        function botWave() {
            botState.waving = true;
            showSpeechBubble("Bye bye! 👋");

            setTimeout(() => {
                botState.waving = false;
            }, 2000);

            speakText("Bye bye!");
        }

        function botDance() {
            botState.dancing = true;
            showSpeechBubble("Let's dance! 🎉");

            setTimeout(() => {
                botState.dancing = false;
            }, 3000);

            speakText("Let's dance!");
        }

        function showSpeechBubble(text) {
            const bubble = document.getElementById('speechBubble');
            bubble.textContent = text;
            bubble.classList.remove('hidden');

            setTimeout(() => {
                bubble.classList.add('hidden');
            }, 3000);
        }

        function speakText(text) {
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.rate = 1;
                utterance.pitch = 1.2;
                window.speechSynthesis.cancel();
                window.speechSynthesis.speak(utterance);
            }
        }

        // Initial draw
        draw3DBot();

        // Code Modal Functions
        function showCodeModal() {
            const codeText = document.getElementById('codeText');
            const codeBlock = document.getElementById('codeBlock');

            // Get the full page source code
            const fullCode = document.documentElement.outerHTML;

            // Format it nicely
            codeText.textContent = fullCode;

            // Highlight the code (simple syntax highlighting)
            codeBlock.innerHTML = `<pre>${escapeHtml(fullCode)}</pre>`;

            // Show modal
            document.getElementById('codeModal').classList.add('show');
        }

        function closeCodeModal() {
            document.getElementById('codeModal').classList.remove('show');
        }

        function copyCode() {
            const fullCode = document.documentElement.outerHTML;

            navigator.clipboard.writeText(fullCode).then(() => {
                const btn = event.target;
                const originalText = btn.textContent;
                btn.textContent = '✓ Copied!';
                btn.classList.add('copied');

                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('copied');
                }, 2000);
            }).catch(err => {
                alert('Failed to copy code to clipboard');
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('codeModal');
            if (event.target === modal) {
                closeCodeModal();
            }
        });
    </script>
</body>

</html>