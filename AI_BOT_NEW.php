<?php

/**
 * AI Bot - 3D Interactive Bot with Gemini API Integration
 * This page displays a 3D AI Bot that can answer questions using Gemini API
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D AI Bot - Intelligent Assistant</title>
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
            max-width: 1000px;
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

        .main-content {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .bot-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1000px;
        }

        .ai-section {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        #canvas3d {
            display: block;
            width: 100%;
            height: 400px;
            border-radius: 15px;
            background: linear-gradient(to bottom, #87ceeb 0%, #e0f6ff 100%);
        }

        .controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        button {
            padding: 12px 24px;
            font-size: 1em;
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

        .btn-code {
            background: linear-gradient(135deg, #ffa500 0%, #ff6347 100%);
            color: white;
        }

        .btn-code:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 165, 0, 0.4);
        }

        .speech-bubble {
            background: #f0f0f0;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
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

        .ai-input-section {
            background: #f9f9f9;
            border: 2px solid #667eea;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .ai-input-section h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.2em;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        #promptInput {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s ease;
        }

        #promptInput:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-send {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-send:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .response-options {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .response-option {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .response-option input[type="radio"] {
            cursor: pointer;
            width: 18px;
            height: 18px;
        }

        .response-option label {
            cursor: pointer;
            font-weight: 500;
            color: #333;
        }

        .response-box {
            background: white;
            border: 2px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            max-height: 300px;
            overflow-y: auto;
            display: none;
        }

        .response-box.show {
            display: block;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .response-box h4 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .response-box p {
            color: #333;
            line-height: 1.6;
            word-wrap: break-word;
        }

        .loading-spinner {
            display: none;
            text-align: center;
            padding: 20px;
        }

        .loading-spinner.show {
            display: block;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .error-message {
            background: #ffebee;
            border: 2px solid #f44336;
            border-radius: 8px;
            padding: 15px;
            color: #c62828;
            margin-top: 10px;
            display: none;
        }

        .error-message.show {
            display: block;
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

        .info ul {
            margin-top: 10px;
            margin-left: 20px;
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

        .api-config {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            font-size: 0.9em;
            color: #856404;
        }

        .api-config a {
            color: #856404;
            text-decoration: underline;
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

        .code-block pre {
            margin: 0;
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

        .speak-btn {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .speak-btn:hover {
            background: #764ba2;
        }

        .api-key-input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 0.9em;
            transition: border-color 0.3s ease;
        }

        .api-key-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .api-key-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }

        @media (max-width: 1000px) {
            .main-content {
                flex-direction: column;
                gap: 20px;
            }

            .container {
                padding: 20px;
            }

            #canvas3d {
                height: 300px;
            }
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 1.8em;
            }

            .container {
                padding: 15px;
            }

            button {
                padding: 10px 18px;
                font-size: 0.9em;
            }

            .input-group {
                flex-direction: column;
            }

            .response-options {
                flex-direction: column;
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
        <h1>🤖 AI Assistant Bot</h1>
        <p class="subtitle">Talk to an intelligent AI bot powered by Gemini API</p>

        <div class="mode-toggle">
            <button class="mode-btn active" data-mode="3d">3D Mode</button>
            <button class="mode-btn" data-mode="2d">2D Mode</button>
        </div>

        <div class="api-config">
            ⚠️ <strong>Important:</strong> To use AI features, add your Gemini API key below. Get your free API key from <a href="https://makersuite.google.com/app/apikey" target="_blank">Google AI Studio</a>
        </div>

        <div class="main-content">
            <div class="bot-section">
                <div>
                    <canvas id="canvas3d"></canvas>
                    <div class="controls">
                        <button class="btn-hello" onclick="botSayHello()">👋 Say Hello</button>
                        <button class="btn-wave" onclick="botWave()">🙋 Wave Hand</button>
                        <button class="btn-dance" onclick="botDance()">💃 Dance</button>
                        <button class="btn-code" onclick="showCodeModal()">📄 Code</button>
                    </div>
                </div>
            </div>

            <div class="ai-section">
                <div class="ai-input-section">
                    <h3>💬 Ask Me Anything</h3>

                    <div style="margin-bottom: 15px;">
                        <label class="api-key-label">API Key:</label>
                        <input type="password" id="apiKey" placeholder="Enter your Gemini API key" class="api-key-input" />
                    </div>

                    <div class="response-options">
                        <div class="response-option">
                            <input type="radio" id="responseText" name="responseType" value="text" checked>
                            <label for="responseText">📝 Text Response</label>
                        </div>
                        <div class="response-option">
                            <input type="radio" id="responseSpeech" name="responseType" value="speech">
                            <label for="responseSpeech">🔊 Voice Response</label>
                        </div>
                    </div>

                    <div class="input-group">
                        <input type="text" id="promptInput" placeholder="Type your question or command..." />
                        <button class="btn-send" onclick="sendPrompt()">Send</button>
                    </div>

                    <div class="error-message" id="errorMessage"></div>

                    <div class="loading-spinner" id="loadingSpinner">
                        <div class="spinner"></div>
                        <p>Getting response from AI...</p>
                    </div>

                    <div class="response-box" id="responseBox">
                        <h4>📨 AI Response:</h4>
                        <p id="responseText"></p>
                        <button class="speak-btn" id="speakBtn" onclick="speakResponse()" style="display: none;">🔊 Speak This Response</button>
                    </div>
                </div>

                <div class="speech-bubble hidden" id="speechBubble"></div>
            </div>
        </div>

        <div class="info">
            <strong>ℹ️ How to use:</strong>
            <ul>
                <li>Add your Gemini API key in the API Key field</li>
                <li>Type your question in the input box</li>
                <li>Choose between text or voice response</li>
                <li>Click Send to get AI response</li>
                <li>Interact with the bot using the buttons</li>
            </ul>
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

        let currentResponse = '';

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
                ctx.clearRect(0, 0, canvas.width, canvas.height);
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

        // AI API Functions
        async function sendPrompt() {
            const apiKey = document.getElementById('apiKey').value.trim();
            const prompt = document.getElementById('promptInput').value.trim();
            const responseType = document.querySelector('input[name="responseType"]:checked').value;
            const errorMsg = document.getElementById('errorMessage');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const responseBox = document.getElementById('responseBox');

            // Clear previous states
            errorMsg.classList.remove('show');
            responseBox.classList.remove('show');

            // Validation
            if (!apiKey) {
                errorMsg.textContent = '❌ Please enter your Gemini API key';
                errorMsg.classList.add('show');
                return;
            }

            if (!prompt) {
                errorMsg.textContent = '❌ Please enter a prompt or question';
                errorMsg.classList.add('show');
                return;
            }

            if (prompt.length > 2000) {
                errorMsg.textContent = '❌ Prompt is too long (max 2000 characters)';
                errorMsg.classList.add('show');
                return;
            }

            // Show loading spinner
            loadingSpinner.classList.add('show');
            document.querySelector('.btn-send').disabled = true;

            try {
                // Call Gemini API
                const response = await fetch('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' + apiKey, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        contents: [{
                            parts: [{
                                text: prompt
                            }]
                        }],
                        generationConfig: {
                            temperature: 0.9,
                            topK: 1,
                            topP: 1,
                            maxOutputTokens: 2048,
                        }
                    })
                });

                const data = await response.json();

                // Hide loading spinner
                loadingSpinner.classList.remove('show');
                document.querySelector('.btn-send').disabled = false;

                if (data.error) {
                    errorMsg.textContent = '❌ Error: ' + data.error.message;
                    errorMsg.classList.add('show');
                    return;
                }

                if (!data.candidates || !data.candidates[0] || !data.candidates[0].content) {
                    errorMsg.textContent = '❌ No response from AI. Please try again.';
                    errorMsg.classList.add('show');
                    return;
                }

                const aiResponse = data.candidates[0].content.parts[0].text;
                currentResponse = aiResponse;

                // Display response
                const responseTextEl = document.getElementById('responseText');
                responseTextEl.textContent = aiResponse;
                responseBox.classList.add('show');

                // Show speak button if voice response is selected
                const speakBtn = document.getElementById('speakBtn');
                if (responseType === 'speech') {
                    speakResponse();
                    speakBtn.style.display = 'none';
                } else {
                    speakBtn.style.display = 'block';
                }

                // Make bot react
                botState.speaking = true;
                setTimeout(() => {
                    botState.speaking = false;
                }, 2000);

                // Clear input
                document.getElementById('promptInput').value = '';

            } catch (error) {
                loadingSpinner.classList.remove('show');
                document.querySelector('.btn-send').disabled = false;
                errorMsg.textContent = '❌ Error: ' + error.message;
                errorMsg.classList.add('show');
            }
        }

        function speakResponse() {
            if (currentResponse && 'speechSynthesis' in window) {
                window.speechSynthesis.cancel();
                const utterance = new SpeechSynthesisUtterance(currentResponse);
                utterance.rate = 1;
                utterance.pitch = 1.2;
                window.speechSynthesis.speak(utterance);
            }
        }

        // Allow Enter key to send prompt
        document.getElementById('promptInput').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                sendPrompt();
            }
        });

        // Code Modal Functions
        function showCodeModal() {
            const codeText = document.getElementById('codeText');
            const codeBlock = document.getElementById('codeBlock');

            const fullCode = document.documentElement.outerHTML;
            codeText.textContent = fullCode;
            codeBlock.innerHTML = `<pre>${escapeHtml(fullCode)}</pre>`;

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

        // Initial draw
        draw3DBot();
    </script>
</body>

</html>