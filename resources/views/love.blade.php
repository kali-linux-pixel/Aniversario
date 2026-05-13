<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feliz Aniversario, Mi Amor ❤️</title>
    <meta name="description" content="Un regalo especial para la persona que alegra mis días. Feliz primer año y 3 meses juntos.">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;600;700&family=Great+Vibes&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css for easy premium reveals -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --bg-dark: #0b0813;
            --bg-card: rgba(25, 20, 39, 0.65);
            --accent-primary: #ff3366;
            --accent-secondary: #ff007f;
            --accent-gold: #e6c27a;
            --text-main: #f8f9fa;
            --text-muted: #cbbbd8;
            --font-title: 'Playfair Display', serif;
            --font-text: 'Poppins', sans-serif;
            --font-cursive: 'Great Vibes', cursive;
            --transition-slow: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: var(--font-text);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Prevent interaction during loading/intro */
        body.locked {
            overflow: hidden;
        }

        /* Canvas Background for floating hearts */
        #canvas-hearts {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        /* Gradient Glow Overlays for magical atmosphere */
        .glow-orb {
            position: fixed;
            width: 40vw;
            height: 40vw;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 51, 102, 0.15) 0%, rgba(255, 0, 127, 0) 70%);
            filter: blur(60px);
            z-index: 0;
            pointer-events: none;
        }
        .glow-orb-1 { top: -10%; left: -10%; }
        .glow-orb-2 { bottom: -10%; right: -10%; }

        /* Intro Screen - Interactive Envelope */
        #intro-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a0a2e 0%, #05020d 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 1.2s ease, visibility 1.2s ease;
        }

        #intro-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .envelope-wrapper {
            position: relative;
            width: 300px;
            height: 200px;
            background-color: #331c4e;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
            border-radius: 0 0 10px 10px;
            cursor: pointer;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .envelope-wrapper:hover {
            transform: scale(1.05) translateY(-10px);
        }

        .envelope-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            z-index: 2;
            border-left: 150px solid transparent;
            border-right: 150px solid transparent;
            border-top: 110px solid #462869;
            transform-origin: top;
            transition: transform 0.5s ease 0.2s;
        }

        .envelope-wrapper::after {
            content: '';
            position: absolute;
            bottom: 0;
            width: 0;
            height: 0;
            border-left: 150px solid transparent;
            border-right: 150px solid transparent;
            border-bottom: 110px solid #3e225e;
            z-index: 3;
        }

        .envelope-side-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 0;
            border-left: 150px solid #371e55;
            border-top: 100px solid transparent;
            border-bottom: 100px solid transparent;
            z-index: 3;
            border-radius: 0 0 0 10px;
        }

        .letter-preview {
            position: absolute;
            bottom: 10px;
            left: 20px;
            width: 260px;
            height: 170px;
            background: white;
            border-radius: 5px;
            z-index: 1;
            transition: transform 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }

        .letter-preview p {
            font-family: var(--font-cursive);
            color: #d63384;
            font-size: 2.2rem;
            text-align: center;
        }

        .envelope-heart {
            position: absolute;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) scale(1);
            font-size: 3rem;
            color: #ff3366;
            z-index: 4;
            transition: transform 0.3s ease, opacity 0.3s ease;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
            animation: pulseHeart 1.5s infinite ease-in-out;
        }

        /* Open animation states */
        .envelope-wrapper.open::before {
            transform: rotateX(180deg);
            z-index: 0;
        }

        .envelope-wrapper.open .letter-preview {
            transform: translateY(-110px);
        }

        .envelope-wrapper.open .envelope-heart {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0);
        }

        .intro-text {
            margin-top: 60px;
            font-family: var(--font-cursive);
            font-size: 3rem;
            color: var(--accent-gold);
            text-shadow: 0 0 10px rgba(230, 194, 122, 0.5);
            animation: fadeInUp 1.5s ease forwards;
            letter-spacing: 1px;
        }

        .intro-subtext {
            margin-top: 15px;
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 300;
            letter-spacing: 4px;
            text-transform: uppercase;
            animation: fadeInUp 1.8s ease forwards;
        }

        @keyframes pulseHeart {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.15); }
        }

        /* Main Layout */
        main {
            position: relative;
            z-index: 1;
            opacity: 0;
            transition: opacity 1.5s ease 0.5s;
        }

        body:not(.locked) main {
            opacity: 1;
        }

        /* Header & Hero Section */
        header {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            position: relative;
        }

        .hero-title {
            font-family: var(--font-cursive);
            font-size: clamp(4rem, 10vw, 7.5rem);
            color: var(--text-main);
            background: linear-gradient(45deg, #ffffff, var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            animation: fadeInDown 1.5s ease;
            filter: drop-shadow(0 5px 15px rgba(255,51,102,0.3));
        }

        .hero-subtitle {
            font-family: var(--font-title);
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            color: var(--accent-primary);
            letter-spacing: 2px;
            font-weight: 300;
            margin-bottom: 3rem;
            text-transform: uppercase;
            animation: fadeInUp 1.5s ease;
        }

        /* Glassmorphism Counter Card */
        .counter-container {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 3rem;
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 900px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            animation: zoomIn 1.2s ease;
            position: relative;
            overflow: hidden;
        }

        .counter-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 51, 102, 0.1), transparent);
            transform: rotate(45deg);
            animation: shineEffect 6s infinite linear;
        }

        @keyframes shineEffect {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        .counter-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 120px;
            flex: 1;
        }

        .counter-number {
            font-family: var(--font-title);
            font-size: clamp(2.5rem, 5vw, 4.5rem);
            font-weight: 700;
            color: var(--accent-gold);
            text-shadow: 0 4px 10px rgba(230,194,122, 0.3);
            line-height: 1;
        }

        .counter-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: var(--text-muted);
            margin-top: 0.5rem;
            font-weight: 600;
        }

        .counter-separator {
            font-size: 3rem;
            color: rgba(255,255,255,0.2);
            align-self: center;
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--text-muted);
            font-size: 0.9rem;
            letter-spacing: 2px;
            animation: bounce 2s infinite;
        }

        .scroll-indicator i {
            margin-top: 10px;
            font-size: 1.5rem;
            color: var(--accent-primary);
        }

        /* Sections Global */
        section {
            padding: 8rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .section-title-wrapper {
            text-align: center;
            margin-bottom: 5rem;
        }

        .section-pre {
            font-family: var(--font-cursive);
            font-size: 2.5rem;
            color: var(--accent-primary);
            margin-bottom: -10px;
        }

        .section-title {
            font-family: var(--font-title);
            font-size: clamp(2rem, 5vw, 3.5rem);
            color: var(--text-main);
            letter-spacing: 1px;
        }

        .title-underline {
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
            margin: 1.5rem auto 0;
            position: relative;
        }
        .title-underline::after {
            content: '♥';
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--bg-dark);
            padding: 0 8px;
            color: var(--accent-primary);
            font-size: 0.9rem;
        }

        /* Timeline Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .gallery-card {
            background: var(--bg-card);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.05);
            transition: var(--transition-slow);
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            display: flex;
            flex-direction: column;
        }

        .gallery-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(255, 51, 102, 0.15);
            border-color: rgba(255, 51, 102, 0.3);
        }

        .card-img-container {
            width: 100%;
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .card-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .gallery-card:hover .card-img-container img {
            transform: scale(1.1);
        }

        .card-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(15, 8, 19, 0.8);
            backdrop-filter: blur(5px);
            border: 1px solid var(--accent-gold);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.8rem;
            color: var(--accent-gold);
            font-weight: 600;
            letter-spacing: 1px;
        }

        .card-content {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-content h3 {
            font-family: var(--font-title);
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        .card-content p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex-grow: 1;
        }

        .card-footer {
            font-family: var(--font-cursive);
            font-size: 1.8rem;
            color: var(--accent-primary);
            text-align: right;
        }

        /* Flip Cards Section "Reasons why..." */
        .reasons-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            perspective: 1200px;
        }

        .flip-card {
            background-color: transparent;
            height: 380px;
            perspective: 1000px;
            cursor: pointer;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform-style: preserve-3d;
        }

        .flip-card.flipped .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .flip-card-front {
            background: linear-gradient(135deg, rgba(40, 30, 60, 0.8) 0%, rgba(20, 10, 30, 0.8) 100%);
            backdrop-filter: blur(15px);
            color: white;
        }

        .flip-card-front i {
            font-size: 4rem;
            background: linear-gradient(45deg, var(--accent-primary), var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
        }

        .flip-card-front h3 {
            font-family: var(--font-title);
            font-size: 1.6rem;
            letter-spacing: 1px;
        }

        .tap-hint {
            margin-top: 2rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--text-muted);
            opacity: 0.7;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .flip-card-back {
            background: linear-gradient(135deg, rgba(255, 51, 102, 0.15) 0%, rgba(230, 194, 122, 0.05) 100%);
            backdrop-filter: blur(25px);
            color: white;
            transform: rotateY(180deg);
            border-color: rgba(255, 51, 102, 0.2);
        }

        .flip-card-back p {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #ffffff;
            font-style: italic;
        }

        .back-heart {
            margin-top: 1.5rem;
            color: var(--accent-gold);
            font-size: 1.5rem;
        }

        /* Letter section */
        .letter-section {
            max-width: 800px;
        }

        .scroll-paper {
            background: #fffcf2;
            color: #2c261c;
            border-radius: 8px;
            padding: 4rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4), inset 0 0 100px rgba(220, 200, 170, 0.3);
            position: relative;
            transform: rotate(-1deg);
            transition: var(--transition-slow);
        }

        .scroll-paper:hover {
            transform: rotate(0deg) scale(1.02);
        }

        .scroll-paper::before, .scroll-paper::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 15px;
            background: radial-gradient(ellipse at center, transparent 60%, rgba(0,0,0,0.1) 100%);
            left: 0;
        }
        .scroll-paper::before { top: -10px; }
        .scroll-paper::after { bottom: -10px; }

        .letter-content {
            font-family: var(--font-title);
            font-size: 1.15rem;
            line-height: 1.9;
            text-align: justify;
        }

        .letter-salutation {
            font-family: var(--font-cursive);
            font-size: 3rem;
            color: #8a1a3a;
            margin-bottom: 1.5rem;
            text-align: left;
        }

        .letter-sign {
            font-family: var(--font-cursive);
            font-size: 3.5rem;
            color: #8a1a3a;
            text-align: right;
            margin-top: 2rem;
        }

        /* Final Interaction Box */
        .final-section {
            text-align: center;
            padding-bottom: 12rem;
        }

        .final-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 4rem 2rem;
            max-width: 700px;
            margin: 0 auto;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .final-card h2 {
            font-family: var(--font-title);
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .final-card p {
            color: var(--text-muted);
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .btn-group {
            display: flex;
            gap: 2rem;
            justify-content: center;
            position: relative;
        }

        .btn-love {
            padding: 15px 40px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: var(--font-text);
        }

        .btn-yes {
            background: linear-gradient(45deg, var(--accent-primary), var(--accent-secondary));
            color: white;
            box-shadow: 0 8px 20px rgba(255, 51, 102, 0.4);
        }

        .btn-yes:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 25px rgba(255, 51, 102, 0.6);
        }

        .btn-no {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.2);
            color: var(--text-main);
            position: absolute; /* This allows moving around */
            left: 58%; /* Baseline position next to YES */
        }

        /* Audio floating player controls */
        .music-control {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: rgba(255, 51, 102, 0.25);
            backdrop-filter: blur(10px);
            border: 2px solid var(--accent-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: white;
            font-size: 1.3rem;
            z-index: 9998;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255,51,102,0.3);
        }

        .music-control:hover {
            transform: scale(1.1);
            background: rgba(255, 51, 102, 0.4);
        }

        .music-control.playing {
            animation: pulseAudio 2s infinite;
        }

        @keyframes pulseAudio {
            0% { box-shadow: 0 0 0 0 rgba(255, 51, 102, 0.7); }
            70% { box-shadow: 0 0 0 15px rgba(255, 51, 102, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 51, 102, 0); }
        }

        /* Custom Modal overlay for Yes Button Click */
        #success-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(11, 8, 19, 0.9);
            backdrop-filter: blur(15px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            animation: fadeIn 0.5s ease;
        }

        .modal-box {
            background: linear-gradient(135deg, #2d123d 0%, #12081c 100%);
            border: 1px solid var(--accent-gold);
            border-radius: 25px;
            padding: 3rem;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0,0,0,0.6);
            animation: zoomIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .modal-box h2 {
            font-family: var(--font-cursive);
            font-size: 4rem;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
        }

        .modal-box p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
            color: #ffffff;
        }

        /* Footer credit */
        footer {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
            font-size: 0.9rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        footer a {
            color: var(--accent-primary);
            text-decoration: none;
        }

        /* Safe Box (Caja Fuerte) Styles */
        .safe-section {
            padding: 8rem 2rem 4rem;
            text-align: center;
        }

        .safe-container {
            max-width: 500px;
            margin: 0 auto;
            background: linear-gradient(145deg, #1d152b, #0e0917);
            border-radius: 30px;
            padding: 3rem 2rem;
            border: 2px solid rgba(230, 194, 122, 0.2);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.7), 
                        inset 0 0 20px rgba(255,255,255,0.02);
            position: relative;
            overflow: hidden;
            transition: var(--transition-slow);
        }

        .safe-container.shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }

        .safe-container.unlocked {
            border-color: #00e676;
            box-shadow: 0 0 40px rgba(0, 230, 118, 0.3);
            transform: scale(0.95);
            opacity: 0.3;
            filter: blur(5px);
            pointer-events: none;
            max-height: 150px;
            margin-bottom: -100px;
        }

        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        .safe-icon-header {
            font-size: 3rem;
            color: var(--accent-gold);
            margin-bottom: 1rem;
            filter: drop-shadow(0 4px 10px rgba(230, 194, 122, 0.3));
        }

        .safe-display {
            background: #06040a;
            border-radius: 12px;
            padding: 1.2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255, 51, 102, 0.3);
            box-shadow: inset 0 0 15px rgba(255, 51, 102, 0.15);
        }

        .safe-screen {
            font-family: 'Courier New', Courier, monospace;
            font-size: 2.2rem;
            font-weight: bold;
            color: var(--accent-primary);
            letter-spacing: 8px;
            min-height: 2.5rem;
            text-shadow: 0 0 8px rgba(255, 51, 102, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .safe-screen.success {
            color: #00e676;
            text-shadow: 0 0 8px rgba(0, 230, 118, 0.6);
        }

        .safe-screen.error {
            color: #ff1744;
            text-shadow: 0 0 8px rgba(255, 23, 68, 0.6);
        }

        .keypad-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.2rem;
            max-width: 280px;
            margin: 0 auto;
        }

        .key-btn {
            background: linear-gradient(135deg, #2a1d3b 0%, #1c1329 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
            border-radius: 50%;
            width: 65px;
            height: 65px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            user-select: none;
        }

        .key-btn:hover {
            background: var(--accent-primary);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 51, 102, 0.3);
        }

        .key-btn:active {
            transform: translateY(2px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
        }

        .key-btn.action-btn {
            font-size: 0.9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 30px;
        }

        .key-btn.clear-btn {
            background: #3f1c2a;
        }
        .key-btn.clear-btn:hover {
            background: #d50000;
        }

        .key-btn.enter-btn {
            background: #1c3f2e;
        }
        .key-btn.enter-btn:hover {
            background: #00c853;
        }

        /* Hidden by default letter section */
        .letter-wrapper-hidden {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 2s cubic-bezier(0.16, 1, 0.3, 1), opacity 1.5s ease;
            pointer-events: none;
        }

        .letter-wrapper-hidden.revealed {
            max-height: 2500px;
            opacity: 1;
            pointer-events: auto;
            padding-bottom: 4rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .counter-container {
                padding: 2rem 1rem;
                gap: 1rem;
            }
            .counter-box {
                min-width: 45%;
            }
            .counter-separator {
                display: none;
            }
            section {
                padding: 5rem 1.5rem;
            }
            .scroll-paper {
                padding: 2rem;
            }
            .btn-group {
                flex-direction: column;
                align-items: center;
                height: 150px;
            }
            .btn-no {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                top: 80px;
            }
        }

        /* =============================================
           PORTAL AL UNIVERSO CTA STYLES
        ============================================= */
        .universe-portal-section {
            padding: 8rem 2rem;
            text-align: center;
            position: relative;
        }

        .portal-container {
            max-width: 750px;
            margin: 0 auto;
            background: linear-gradient(145deg, rgba(20, 10, 35, 0.8) 0%, rgba(10, 5, 20, 0.9) 100%);
            border: 2px solid rgba(5, 217, 232, 0.3);
            border-radius: 30px;
            padding: 4rem 2rem;
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 60px rgba(0,0,0,0.6), 0 0 40px rgba(5, 217, 232, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .portal-container:hover {
            transform: translateY(-5px) scale(1.01);
            border-color: rgba(255, 42, 109, 0.5);
            box-shadow: 0 40px 80px rgba(0,0,0,0.7), 0 0 50px rgba(255, 42, 109, 0.15);
        }

        .portal-icon-box {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, #05d9e8, #ff2a6d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: portalFloat 3s ease-in-out infinite;
            filter: drop-shadow(0 0 15px rgba(255, 42, 109, 0.4));
        }

        @keyframes portalFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        .portal-title {
            font-family: var(--font-title);
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            color: #fff;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }

        .portal-subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 550px;
            margin: 0 auto 2.5rem;
        }

        .btn-portal {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            padding: 18px 45px;
            background: linear-gradient(45deg, #ff2a6d, #ff0055);
            color: #fff;
            font-family: var(--font-text);
            font-weight: 600;
            font-size: 1.15rem;
            text-decoration: none;
            border-radius: 50px;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 10px 30px rgba(255, 0, 85, 0.4);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }

        .btn-portal:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(255, 0, 85, 0.7);
            background: linear-gradient(45deg, #05d9e8, #00b8d4);
        }

        .btn-portal i {
            font-size: 1.2rem;
            animation: rocketThrust 1s infinite alternate;
        }

        @keyframes rocketThrust {
            from { transform: translate(0,0); }
            to { transform: translate(3px,-3px); }
        }

        .portal-grid-bg {
            position: absolute;
            inset: 0;
            background-image: 
                radial-gradient(circle, transparent 40%, #000 90%),
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 100% 100%, 30px 30px, 30px 30px;
            pointer-events: none;
            z-index: 1;
            opacity: 0.7;
        }

    </style>
</head>
<body class="locked">

    <!-- Floating Orbs in Background -->
    <div class="glow-orb glow-orb-1"></div>
    <div class="glow-orb glow-orb-2"></div>

    <!-- Heart Particles Canvas -->
    <canvas id="canvas-hearts"></canvas>

    <!-- Background Ambient Audio Player -->
    <!-- Beautiful soft romantic instrumental piano track -->
    <audio id="bg-music" loop>
        <source src="{{ asset('Tiago PZK - Bemaste (Official Video).mp3') }}" type="audio/mpeg">
    </audio>

    <!-- Float Floating Player Trigger Button -->
    <div class="music-control" id="music-btn">
        <i class="fas fa-volume-mute"></i>
    </div>

    <!-- 🎁 INTRO SCREEN: The Envelope Surprise 🎁 -->
    <div id="intro-screen">
        <div class="envelope-wrapper" id="envelope">
            <div class="envelope-side-left"></div>
            <div class="envelope-heart">
                <i class="fas fa-heart"></i>
            </div>
            <div class="letter-preview">
                <p>Para Ti...</p>
            </div>
        </div>
        <h1 class="intro-text">Tengo una sorpresa para ti</h1>
        <p class="intro-subtext">Toca la carta para abrirla</p>
    </div>

    <!-- 🌟 MAIN CONTENT: Displayed after unlock 🌟 -->
    <main id="main-content">
        
        <!-- HERO SECTION & COUNTDOWN -->
        <header>
            <h2 class="hero-title">Hoy celebramos nuestro amor</h2>
            <h3 class="hero-subtitle">1 Año y 3 Meses Juntos</h3>

            <!-- Counter Card -->
            <div class="counter-container">
                <div class="counter-box">
                    <span class="counter-number" id="days">00</span>
                    <span class="counter-label">Días</span>
                </div>
                <div class="counter-separator">:</div>
                <div class="counter-box">
                    <span class="counter-number" id="hours">00</span>
                    <span class="counter-label">Horas</span>
                </div>
                <div class="counter-separator">:</div>
                <div class="counter-box">
                    <span class="counter-number" id="minutes">00</span>
                    <span class="counter-label">Minutos</span>
                </div>
                <div class="counter-separator">:</div>
                <div class="counter-box">
                    <span class="counter-number" id="seconds">00</span>
                    <span class="counter-label">Segundos</span>
                </div>
            </div>

            <div class="scroll-indicator">
                <span>Descubre más</span>
                <i class="fas fa-chevron-down"></i>
            </div>
        </header>

        <!-- 📸 MEMORIES TIMELINE GALLERY 📸 -->
        <section id="memories">
            <div class="section-title-wrapper">
                <p class="section-pre">Nuestra Historia</p>
                <h2 class="section-title">Momentos Inolvidables</h2>
                <div class="title-underline"></div>
            </div>

            <div class="gallery-grid">
                <!-- Card 1 -->
                <div class="gallery-card reveal">
                    <div class="card-img-container">
                        <span class="card-badge">Donde Todo Inició</span>
                        <img src="{{ asset('images/memory1.png') }}" alt="Silueta de pareja bajo las estrellas">
                    </div>
                    <div class="card-content">
                        <h3>El Comienzo de Todo</h3>
                        <p>Aquel maravilloso 14 de febrero de 2025, cuando decidimos escribir nuestro propio cuento. Desde ese instante supe que mi mundo sería infinitamente mejor a tu lado.</p>
                        <div class="card-footer">Te amo</div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="gallery-card reveal" style="transition-delay: 0.2s;">
                    <div class="card-img-container">
                        <span class="card-badge">Día a Día</span>
                        <img src="{{ asset('images/memory2.png') }}" alt="Manos entrelazadas ilustración">
                    </div>
                    <div class="card-content">
                        <h3>Compartiendo la Vida</h3>
                        <p>Cada café compartido, cada risa nerviosa, cada conversación hasta la madrugada y cada momento en el que nos sostuvimos las manos. Construyendo un futuro juntos.</p>
                        <div class="card-footer">Siempre juntos</div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="gallery-card reveal" style="transition-delay: 0.4s;">
                    <div class="card-img-container">
                        <span class="card-badge">Nuestro Destino</span>
                        <img src="{{ asset('images/memory3.png') }}" alt="Constelación de corazón brillante">
                    </div>
                    <div class="card-content">
                        <h3>1 Año y 3 Meses</h3>
                        <p>Hoy, 14 de mayo de 2026, celebramos 15 meses recorriendo el mismo sendero. Un sendero lleno de complicidad, apoyo mutuo y un cariño que no para de crecer.</p>
                        <div class="card-footer">Por mucho más</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 💡 INTERACTIVE FLIP CARDS: Why I Love You 💡 -->
        <section id="reasons">
            <div class="section-title-wrapper">
                <p class="section-pre">Razones para Adorarte</p>
                <h2 class="section-title">¿Por qué te Amo?</h2>
                <div class="title-underline"></div>
            </div>

            <div class="reasons-container">
                <!-- Card 1 -->
                <div class="flip-card reveal" onclick="toggleFlip(this)">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <i class="fas fa-smile-beam"></i>
                            <h3>Tu Sonrisa</h3>
                            <div class="tap-hint"><i class="fas fa-hand-pointer"></i> Toca para descubrir</div>
                        </div>
                        <div class="flip-card-back">
                            <p>"Porque tienes la capacidad de iluminar hasta el más oscuro de mis días simplemente curvando tus labios. Tu felicidad es el motor de la mía."</p>
                            <div class="back-heart"><i class="fas fa-heart"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="flip-card reveal" style="transition-delay: 0.2s;" onclick="toggleFlip(this)">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <i class="fas fa-hand-holding-heart"></i>
                            <h3>Tu Forma de Ser</h3>
                            <div class="tap-hint"><i class="fas fa-hand-pointer"></i> Toca para descubrir</div>
                        </div>
                        <div class="flip-card-back">
                            <p>"Tu bondad infinita, tu dulzura única y la manera tan hermosa en la que cuidas de las personas que amas. Eres mágica, por dentro y por fuera."</p>
                            <div class="back-heart"><i class="fas fa-heart"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="flip-card reveal" style="transition-delay: 0.4s;" onclick="toggleFlip(this)">
                    <div class="flip-card-inner">
                        <div class="flip-card-front">
                            <i class="fas fa-infinity"></i>
                            <h3>Tu Compañía</h3>
                            <div class="tap-hint"><i class="fas fa-hand-pointer"></i> Toca para descubrir</div>
                        </div>
                        <div class="flip-card-back">
                            <p>"Porque contigo el tiempo vuela y a la vez se detiene. Eres mi lugar seguro, el sitio donde quiero regresar siempre al final del día."</p>
                            <div class="back-heart"><i class="fas fa-heart"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 🔐 INTERACTIVE SAFE SECTION 🔐 -->
        <section id="safe-section" class="safe-section">
            <div class="section-title-wrapper" style="margin-bottom: 3rem;">
                <p class="section-pre">Un Secreto Protegido</p>
                <h2 class="section-title">La Caja Fuerte</h2>
                <div class="title-underline"></div>
            </div>

            <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 2.5rem; font-size: 1.05rem;" class="reveal">
                Para leer la carta especial que te escribí, debes ingresar la contraseña secreta de nuestro baúl de recuerdos. (Pista: La fecha en la que comenzó nuestra historia en formato DDMMAA).
            </p>

            <div class="safe-container reveal" id="safe-container">
                <div class="safe-icon-header">
                    <i class="fas fa-vault" id="vault-icon"></i>
                </div>
                <div class="safe-display">
                    <div class="safe-screen" id="safe-screen">------</div>
                </div>
                <div class="keypad-grid">
                    <div class="key-btn" onclick="pressKey('1')">1</div>
                    <div class="key-btn" onclick="pressKey('2')">2</div>
                    <div class="key-btn" onclick="pressKey('3')">3</div>
                    <div class="key-btn" onclick="pressKey('4')">4</div>
                    <div class="key-btn" onclick="pressKey('5')">5</div>
                    <div class="key-btn" onclick="pressKey('6')">6</div>
                    <div class="key-btn" onclick="pressKey('7')">7</div>
                    <div class="key-btn" onclick="pressKey('8')">8</div>
                    <div class="key-btn" onclick="pressKey('9')">9</div>
                    <div class="key-btn action-btn clear-btn" onclick="clearSafe()"><i class="fas fa-trash-alt"></i></div>
                    <div class="key-btn" onclick="pressKey('0')">0</div>
                    <div class="key-btn action-btn enter-btn" onclick="checkSafe()"><i class="fas fa-unlock"></i></div>
                </div>
            </div>
        </section>

        <!-- 📜 LOVE LETTER SECTION: WRAPPED 📜 -->
        <div class="letter-wrapper-hidden" id="letter-wrapper">
            <section class="letter-section">
            <div class="scroll-paper reveal">
                <div class="letter-salutation">Mi vida entera,</div>
                <div class="letter-content">
                    <p>
                        No encuentro palabras suficientes en ningún diccionario del mundo para expresar con exactitud la inmensa dicha que siento hoy. Ya ha pasado un año y tres meses desde aquel día mágico en el que decidimos caminar de la mano, y honestamente, cada mañana despierto sintiéndome la persona más afortunada del universo.
                    </p>
                    <br>
                    <p>
                        Me enamoro más de ti en cada pequeño gesto: en tu risa contagiosa, en la luz que emanan tus ojos cuando me miras, y en el calor reconfortante de tus abrazos. Gracias por ser mi compañera ideal de aventuras, por ser mi confidente, mi mayor inspiración y el amor más puro que he experimentado jamás.
                    </p>
                    <br>
                    <p>
                        Prometo seguir cuidando nuestro jardín todos los días, regándolo con paciencia, risas infinitas y un respeto inquebrantable. Espero que esta pequeña página ponga una sonrisa en tu rostro, porque tú pones millones de ellas en mi corazón constantemente. Feliz Aniversario, amor de mi vida.
                    </p>
                </div>
                <div class="letter-sign">Tuyo por siempre, ❤️</div>
            </div>
            </section>
        </div>

        <!-- 🌌 SPACE PORTAL TO UNIVERSE 🌌 -->
        <section class="universe-portal-section">
            <div class="portal-container reveal">
                <div class="portal-grid-bg"></div>
                <div style="position: relative; z-index: 2;">
                    <div class="portal-icon-box">
                        <i class="fas fa-user-astronaut"></i>
                    </div>
                    <h2 class="portal-title">Nuestro Universo 3D</h2>
                    <p class="portal-subtitle">
                        He creado una dimensión cósmica completa dedicada a nosotros. Aborda la nave y viaja a través de un sistema solar interactivo diseñado puramente con código para ti.
                    </p>
                    <a href="{{ url('/universo') }}" class="btn-portal">
                        ¡Despegar al Cosmos! <i class="fas fa-rocket"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- 🎯 FINAL INTERACTION: Cute prompt 🎯 -->
        <section class="final-section">
            <div class="final-card reveal">
                <h2>Una última pregunta...</h2>
                <p>¿Me harías el inmenso honor de seguir construyendo esta hermosa historia de amor a mi lado por muchos meses y años más?</p>
                
                <div class="btn-group" id="interactive-group">
                    <button class="btn-love btn-yes" id="yes-btn">
                        <i class="fas fa-heart"></i> ¡SÍ, ACEPTO!
                    </button>
                    <button class="btn-love btn-no" id="no-btn" onmouseover="dodgeButton()" onclick="dodgeButton()">
                        No 😢
                    </button>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer>
            <p>Hecho con todo el amor del mundo para el amor de mi vida ❤️ | 14/05/2026</p>
        </footer>

    </main>

    <!-- Success Modal triggered on YES button -->
    <div id="success-modal">
        <div class="modal-box">
            <h2>¡Sabía que dirías que sí!</h2>
            <p>Has hecho de mí la persona más feliz del planeta. Gracias por elegirme cada día y por llenar mi vida de magia. ¡Te amo infinitamente!</p>
            <button class="btn-love btn-yes" style="margin: 0 auto;" onclick="closeModal()">
                Cerrar y Seguir Amándote ❤️
            </button>
        </div>
    </div>

    <!-- Confetti Cannon (Loaded dynamically via CDN when clicking Yes) -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <script>
        // 1. Date Constants: Starting date is February 14, 2025 (1 Year 3 Months prior to May 14, 2026)
        const startDate = new Date("Feb 14, 2025 00:00:00").getTime();

        // 2. Countdown/Up Timer Logic
        function updateTimer() {
            const now = new Date().getTime();
            const distance = now - startDate;

            // Calculations for days, hours, minutes and seconds
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Update numbers with leading zeros if necessary
            document.getElementById("days").innerText = days < 10 ? "0" + days : days;
            document.getElementById("hours").innerText = hours < 10 ? "0" + hours : hours;
            document.getElementById("minutes").innerText = minutes < 10 ? "0" + minutes : minutes;
            document.getElementById("seconds").innerText = seconds < 10 ? "0" + seconds : seconds;
        }
        setInterval(updateTimer, 1000);
        updateTimer(); // Initial call

        // 3. Audio Background Controller Setup
        const bgMusic = document.getElementById("bg-music");
        const musicBtn = document.getElementById("music-btn");
        let isMusicPlaying = false;

        musicBtn.addEventListener("click", () => {
            if (isMusicPlaying) {
                bgMusic.pause();
                musicBtn.classList.remove("playing");
                musicBtn.innerHTML = '<i class="fas fa-volume-mute"></i>';
                isMusicPlaying = false;
            } else {
                bgMusic.play().catch(error => console.log("Auto-play blocked by browser. User interaction required first."));
                musicBtn.classList.add("playing");
                musicBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
                isMusicPlaying = true;
            }
        });

        // 4. Unlock Letter/Envelope interaction
        const envelope = document.getElementById("envelope");
        envelope.addEventListener("click", () => {
            envelope.classList.add("open");
            
            // Trigger romantic burst of confetti
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 },
                colors: ['#ff3366', '#ff007f', '#ffd700']
            });

            // Start music on interaction (circumventing auto-play blocks)
            setTimeout(() => {
                bgMusic.volume = 0.5;
                bgMusic.play().then(() => {
                    musicBtn.classList.add("playing");
                    musicBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
                    isMusicPlaying = true;
                }).catch(err => console.log("Music blocked by browser policy."));
            }, 800);

            // Wait for transition then hide intro and show main
            setTimeout(() => {
                const intro = document.getElementById("intro-screen");
                intro.classList.add("hidden");
                document.body.classList.remove("locked");
            }, 1500);
        });

        // 5. Background Heart Particles Canvas System
        const canvas = document.getElementById("canvas-hearts");
        const ctx = canvas.getContext("2d");

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener("resize", resizeCanvas);
        resizeCanvas();

        class HeartParticle {
            constructor() {
                this.reset();
                this.y = Math.random() * canvas.height; // Distribute initially
            }

            reset() {
                this.x = Math.random() * canvas.width;
                this.y = canvas.height + 20;
                this.size = Math.random() * 15 + 5;
                this.speedY = Math.random() * 1 + 0.5;
                this.speedX = Math.random() * 0.5 - 0.25;
                this.opacity = Math.random() * 0.5 + 0.1;
                this.grow = Math.random() * 0.01;
            }

            update() {
                this.y -= this.speedY;
                this.x += this.speedX;
                
                // Subtle horizontal swaying movement
                this.speedX += Math.sin(this.y * 0.01) * 0.01;

                if (this.y < -20 || this.opacity <= 0) {
                    this.reset();
                }
            }

            draw() {
                ctx.save();
                ctx.globalAlpha = this.opacity;
                ctx.fillStyle = '#ff3366';
                ctx.translate(this.x, this.y);
                ctx.beginPath();
                
                // Drawing SVG-like heart curve mathematically
                const topCurveHeight = this.size * 0.3;
                ctx.moveTo(0, topCurveHeight);
                // Top left curve
                ctx.bezierCurveTo(
                    -this.size / 2, 0, 
                    -this.size, topCurveHeight, 
                    0, this.size
                );
                // Top right curve
                ctx.bezierCurveTo(
                    this.size, topCurveHeight, 
                    this.size / 2, 0, 
                    0, topCurveHeight
                );
                ctx.fill();
                ctx.restore();
            }
        }

        const particles = [];
        const particleCount = Math.min(window.innerWidth / 20, 45); // Responsive particle density

        for (let i = 0; i < particleCount; i++) {
            particles.push(new HeartParticle());
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animateParticles);
        }
        animateParticles();

        // 6. Intersection Observer to Reveal elements on Scroll
        const revealElements = document.querySelectorAll('.reveal');
        const options = { threshold: 0.15, rootMargin: "0px 0px -50px 0px" };

        const observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, options);

        revealElements.forEach(el => {
            // Prepare elements for fade in state before viewport entrance
            el.style.opacity = "0";
            observer.observe(el);
        });

        // Apply specific animated class for trigger fixes
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('.reveal').forEach(el => {
                el.style.opacity = "0"; 
            });
        });

        // 7. Interactive Flip card handler
        function toggleFlip(card) {
            card.classList.toggle('flipped');
        }

        // 8. The "Dodge No Button" logic (Playful interactions)
        const noBtn = document.getElementById("no-btn");
        
        function dodgeButton() {
            const container = document.getElementById("interactive-group");
            const containerRect = container.getBoundingClientRect();
            const btnWidth = noBtn.offsetWidth;
            const btnHeight = noBtn.offsetHeight;

            // Calculate random coordinates within reasonable limits around the container area
            const randomX = Math.floor(Math.random() * (window.innerWidth - btnWidth - 40)) + 20;
            const randomY = Math.floor(Math.random() * (window.innerHeight - btnHeight - 40)) + 20;

            // Break button positioning away from normal flow to go wild
            noBtn.style.position = "fixed";
            noBtn.style.left = randomX + "px";
            noBtn.style.top = randomY + "px";
            noBtn.style.zIndex = "9999";
        }

        // 9. YES Button Logic -> Triggers Success Pop-up & Continuous Confetti Cannon
        const yesBtn = document.getElementById("yes-btn");
        const modal = document.getElementById("success-modal");

        yesBtn.addEventListener("click", () => {
            modal.style.display = "flex";
            
            // High intensity golden-pink confetti duration explosion!
            const duration = 5 * 1000;
            const animationEnd = Date.now() + duration;
            const defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 10005 };

            function randomInRange(min, max) {
              return Math.random() * (max - min) + min;
            }

            const interval = setInterval(function() {
              const timeLeft = animationEnd - Date.now();

              if (timeLeft <= 0) {
                return clearInterval(interval);
              }

              const particleCount = 50 * (timeLeft / duration);
              // Since particles fall down, start a bit higher than random
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
            }, 250);
        });

        function closeModal() {
            modal.style.display = "none";
        }

        // 10. Digital Safe Logic (Caja Fuerte)
        let safeInput = "";
        const correctPin = "140225";
        const safeScreen = document.getElementById("safe-screen");
        const safeContainer = document.getElementById("safe-container");
        const vaultIcon = document.getElementById("vault-icon");
        const letterWrapper = document.getElementById("letter-wrapper");

        function updateSafeDisplay() {
            if(safeInput.length === 0) {
                safeScreen.innerText = "------";
                return;
            }
            // Show masked password for premium mystery effect
            safeScreen.innerText = "• ".repeat(safeInput.length) + "- ".repeat(6 - safeInput.length).trim();
        }

        function pressKey(num) {
            if (safeInput.length < 6) {
                safeInput += num;
                // Soft mechanical click sound emulation or visuals
                updateSafeDisplay();
                
                // Autocheck if 6 digits entered
                if (safeInput.length === 6) {
                    setTimeout(checkSafe, 300);
                }
            }
        }

        function clearSafe() {
            safeInput = "";
            safeScreen.classList.remove("error");
            safeScreen.classList.remove("success");
            updateSafeDisplay();
        }

        function checkSafe() {
            if (safeInput === correctPin) {
                // SUCCESS STATE
                safeScreen.innerText = "ACCESO OK";
                safeScreen.className = "safe-screen success";
                vaultIcon.className = "fas fa-lock-open animate__animated animate__heartBeat";
                vaultIcon.style.color = "#00e676";
                
                // Confetti explosion for unlocking!
                confetti({
                    particleCount: 150,
                    spread: 80,
                    origin: { y: 0.6 },
                    colors: ['#00e676', '#e6c27a', '#ffffff']
                });

                setTimeout(() => {
                    // Collapse the safe box visually
                    safeContainer.classList.add("unlocked");
                    
                    // Unveil the hidden wrapper containing the love letter
                    letterWrapper.classList.add("revealed");
                    
                    // Smooth scroll to the newly revealed letter
                    setTimeout(() => {
                        letterWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        
                        // Highlight reveal of scroll paper with active intersection trick
                        const scrollPaper = letterWrapper.querySelector('.scroll-paper');
                        scrollPaper.style.opacity = "1";
                        scrollPaper.classList.add('animate__animated', 'animate__zoomInDown');
                    }, 600);
                }, 1500);

            } else {
                // ERROR STATE
                safeScreen.innerText = "ERROR";
                safeScreen.className = "safe-screen error";
                safeContainer.classList.add("shake");
                
                // Trigger haptic feedback or shake animation
                setTimeout(() => {
                    safeContainer.classList.remove("shake");
                    clearSafe();
                }, 1000);
            }
        }



    </script>
</body>
</html>
