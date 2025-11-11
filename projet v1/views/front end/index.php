<?php
// Vous pouvez ajouter ici vos inclusions PHP si nécessaire
// require_once __DIR__ . '/../../controllers/someController.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accueil - ReUseMe</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --main-yellow: #f9e79f;
      --accent-yellow: #f7dc6f;
      --light-yellow: #fcf3cf;
      --soft-gray: #fdfaf3;
      --text-dark: #5a4b00;
      --card-shadow: 0 10px 30px rgba(0,0,0,0.08);
      --gold-gradient: linear-gradient(135deg, #FFD700, #FFA500, #FF8C00);
      --success-green: #a5d6a7;
      --danger-red: #ff6b6b;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
      color: var(--text-dark);
      overflow-x: hidden;
      animation: fadeBody 1s ease-in-out;
      position: relative;
    }

    /* Animations de fond */
    .background-animations {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
      overflow: hidden;
    }

    .floating-object {
      position: absolute;
      border-radius: 50%;
      background: rgba(249, 231, 159, 0.15);
      animation: float 15s infinite ease-in-out;
    }

    .floating-object:nth-child(1) {
      width: 120px;
      height: 120px;
      top: 10%;
      left: 5%;
      animation-delay: 0s;
      background: radial-gradient(circle, rgba(249, 231, 159, 0.2) 0%, rgba(249, 231, 159, 0) 70%);
    }

    .floating-object:nth-child(2) {
      width: 80px;
      height: 80px;
      top: 70%;
      left: 10%;
      animation-delay: 2s;
      background: radial-gradient(circle, rgba(247, 220, 111, 0.15) 0%, rgba(247, 220, 111, 0) 70%);
    }

    .floating-object:nth-child(3) {
      width: 150px;
      height: 150px;
      top: 20%;
      right: 8%;
      animation-delay: 4s;
      background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0) 70%);
    }

    .floating-object:nth-child(4) {
      width: 100px;
      height: 100px;
      top: 60%;
      right: 15%;
      animation-delay: 6s;
      background: radial-gradient(circle, rgba(255, 165, 0, 0.12) 0%, rgba(255, 165, 0, 0) 70%);
    }

    .floating-object:nth-child(5) {
      width: 60px;
      height: 60px;
      top: 40%;
      left: 20%;
      animation-delay: 8s;
      background: radial-gradient(circle, rgba(252, 243, 207, 0.2) 0%, rgba(252, 243, 207, 0) 70%);
    }

    .pulse-dots {
      position: absolute;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent-yellow);
      animation: pulse 3s infinite ease-in-out;
    }

    .pulse-dots:nth-child(6) {
      top: 15%;
      left: 15%;
      animation-delay: 0.5s;
    }

    .pulse-dots:nth-child(7) {
      top: 80%;
      left: 25%;
      animation-delay: 1.5s;
    }

    .pulse-dots:nth-child(8) {
      top: 30%;
      right: 20%;
      animation-delay: 2.5s;
    }

    .pulse-dots:nth-child(9) {
      top: 75%;
      right: 10%;
      animation-delay: 3.5s;
    }

    .pulse-dots:nth-child(10) {
      top: 50%;
      left: 10%;
      animation-delay: 4.5s;
    }

    .wave-animation {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100px;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23f9e79f" fill-opacity="0.1" d="M0,160L48,176C96,192,192,224,288,213.3C384,203,480,149,576,138.7C672,128,768,160,864,165.3C960,171,1056,149,1152,138.7C1248,128,1344,128,1392,128L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
      background-size: cover;
      animation: wave 20s linear infinite;
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0) rotate(0deg);
      }
      33% {
        transform: translateY(-30px) rotate(120deg);
      }
      66% {
        transform: translateY(15px) rotate(240deg);
      }
    }

    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
        opacity: 0.7;
      }
      50% {
        transform: scale(1.5);
        opacity: 0.3;
      }
    }

    @keyframes wave {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }

    @keyframes fadeBody {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    a { text-decoration: none; color: inherit; }

    /* === NAVBAR MODERNISÉE ET ANIMÉE === */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      background: rgba(255, 255, 255, 0.98);
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
      position: sticky;
      top: 0;
      z-index: 1000;
      backdrop-filter: blur(15px);
      animation: slideDown 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
      border-bottom: 2px solid transparent;
      background: linear-gradient(135deg, rgba(255,255,255,0.98) 0%, rgba(249, 231, 159, 0.1) 100%);
    }

    .navbar:hover {
      border-bottom: 2px solid var(--accent-yellow);
    }

    .navbar .logo img {
      height: 80px;
      width: 350px;
      object-fit: contain;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }

    .navbar .logo img:hover {
      transform: scale(1.05) rotate(-1deg);
      filter: drop-shadow(0 6px 12px rgba(0,0,0,0.15));
    }

    .nav-menu {
      display: flex;
      list-style: none;
      gap: 30px;
      margin: 0;
      padding: 0;
      position: relative;
    }

    .nav-menu li {
      position: relative;
    }

    .nav-menu li a {
      font-weight: 500;
      color: var(--text-dark);
      transition: all 0.3s ease;
      padding: 12px 20px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      position: relative;
      overflow: hidden;
    }

    .nav-menu li a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(249, 231, 159, 0.3), transparent);
      transition: left 0.6s;
    }

    .nav-menu li a:hover::before {
      left: 100%;
    }

    .nav-menu li a:hover {
      color: #d4ac0d;
      background: rgba(249, 231, 159, 0.25);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(249, 231, 159, 0.3);
    }

    .nav-menu li a.active {
      background: var(--gold-gradient);
      color: white;
      box-shadow: 0 6px 18px rgba(255, 215, 0, 0.4);
      transform: translateY(-2px);
    }

    .nav-menu li a i {
      font-size: 1.1em;
      transition: transform 0.3s ease;
    }

    .nav-menu li a:hover i {
      transform: scale(1.2) rotate(10deg);
    }

    /* Sous-menu pour Produits */
    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      min-width: 220px;
      border-radius: 15px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      padding: 10px 0;
      animation: dropdownFade 0.3s ease;
      border: 1px solid var(--main-yellow);
    }

    @keyframes dropdownFade {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .dropdown-content a {
      padding: 12px 20px;
      display: block;
      transition: all 0.3s ease;
      border-radius: 0;
    }

    .dropdown-content a:hover {
      background: rgba(249, 231, 159, 0.2);
      transform: translateX(5px);
    }

    /* Indicateur de page active */
    .nav-menu li a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 3px;
      background: var(--gold-gradient);
      border-radius: 2px;
      transition: all 0.3s ease;
      transform: translateX(-50%);
    }

    .nav-menu li a.active::after,
    .nav-menu li a:hover::after {
      width: 80%;
    }

    /* Animation des éléments de la navbar */
    .nav-menu li {
      animation: slideInRight 0.6s ease-out forwards;
      opacity: 0;
      transform: translateX(20px);
    }

    .nav-menu li:nth-child(1) { animation-delay: 0.1s; }
    .nav-menu li:nth-child(2) { animation-delay: 0.2s; }
    .nav-menu li:nth-child(3) { animation-delay: 0.3s; }
    .nav-menu li:nth-child(4) { animation-delay: 0.4s; }
    .nav-menu li:nth-child(5) { animation-delay: 0.5s; }
    .nav-menu li:nth-child(6) { animation-delay: 0.6s; }
    .nav-menu li:nth-child(7) { animation-delay: 0.7s; }

    @keyframes slideInRight {
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    /* === USER AREA STYLISÉE === */
    .user-area {
      display: flex;
      align-items: center;
      gap: 20px;
      position: relative;
    }

    .user-welcome {
      font-weight: 500;
      color: var(--text-dark);
    }

    .login-button, .logout-button {
      padding: 10px 20px;
      background: var(--gold-gradient);
      color: var(--text-dark);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
      text-decoration: none;
      display: inline-block;
    }

    .login-button:hover, .logout-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    }

    .mail-icon {
      font-size: 24px;
      color: var(--text-dark);
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
    }

    .mail-icon:hover {
      color: #d4ac0d;
      transform: scale(1.1);
    }

    .tooltip-content {
      display: none;
      position: absolute;
      top: 45px;
      right: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 2px solid var(--main-yellow);
      border-radius: 15px;
      padding: 20px;
      width: 300px;
      max-height: 300px;
      overflow: auto;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      z-index: 1000;
      animation: dropdownFade 0.3s ease;
    }

    .user-area:hover .tooltip-content {
      display: block;
    }

    .tooltip-content h4 {
      margin: 0 0 15px 0;
      color: var(--text-dark);
      font-size: 1.1rem;
      text-align: center;
      border-bottom: 2px solid var(--accent-yellow);
      padding-bottom: 10px;
    }

    .response-item {
      padding: 12px;
      margin-bottom: 10px;
      background: rgba(249, 231, 159, 0.2);
      border-radius: 10px;
      border: 1px solid var(--accent-yellow);
    }

    .response-item:last-child {
      margin-bottom: 0;
    }

    .response-name {
      font-weight: 600;
      color: var(--text-dark);
      margin-bottom: 5px;
    }

    .response-text {
      color: #7a6a00;
      font-size: 0.9rem;
    }

    .no-responses {
      text-align: center;
      color: #7a6a00;
      font-style: italic;
      padding: 20px 0;
    }

    /* === CHATBOT STYLES === */
    .chatbot-container {
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1000;
    }

    .chatbot-button {
      width: 60px;
      height: 60px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
      transition: all 0.3s ease;
      border: none;
      color: var(--text-dark);
      font-size: 1.5rem;
    }

    .chatbot-button:hover {
      transform: scale(1.1) rotate(10deg);
      box-shadow: 0 12px 30px rgba(255, 215, 0, 0.6);
    }

    .chatbot-window {
      position: absolute;
      bottom: 70px;
      right: 0;
      width: 350px;
      height: 500px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      display: none;
      flex-direction: column;
      border: 2px solid var(--accent-yellow);
      overflow: hidden;
    }

    .chatbot-header {
      background: var(--gold-gradient);
      padding: 15px 20px;
      color: var(--text-dark);
      font-weight: 600;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .chatbot-close {
      background: none;
      border: none;
      color: var(--text-dark);
      font-size: 1.2rem;
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .chatbot-close:hover {
      transform: scale(1.2);
    }

    .chatbot-messages {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .message {
      max-width: 80%;
      padding: 12px 16px;
      border-radius: 18px;
      line-height: 1.4;
      animation: fadeInUp 0.3s ease;
    }

    .bot-message {
      background: rgba(249, 231, 159, 0.3);
      border-bottom-left-radius: 5px;
      align-self: flex-start;
      color: var(--text-dark);
    }

    .user-message {
      background: var(--gold-gradient);
      color: white;
      border-bottom-right-radius: 5px;
      align-self: flex-end;
    }

    .chatbot-input {
      display: flex;
      padding: 15px;
      background: rgba(255, 255, 255, 0.8);
      border-top: 1px solid var(--accent-yellow);
    }

    .chatbot-input input {
      flex: 1;
      padding: 12px 15px;
      border: 2px solid var(--accent-yellow);
      border-radius: 25px;
      outline: none;
      font-family: 'Poppins', sans-serif;
      background: rgba(255, 255, 255, 0.9);
    }

    .chatbot-input input:focus {
      border-color: var(--main-yellow);
      box-shadow: 0 0 0 3px rgba(249, 231, 159, 0.3);
    }

    .chatbot-send {
      background: var(--gold-gradient);
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      margin-left: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--text-dark);
      transition: all 0.3s ease;
    }

    .chatbot-send:hover {
      transform: scale(1.1);
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.4);
    }

    .quick-replies {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      padding: 10px 20px;
      background: rgba(255, 255, 255, 0.8);
      border-top: 1px solid var(--accent-yellow);
    }

    .quick-reply {
      background: rgba(249, 231, 159, 0.3);
      border: 1px solid var(--accent-yellow);
      border-radius: 15px;
      padding: 8px 12px;
      font-size: 0.8rem;
      cursor: pointer;
      transition: all 0.3s ease;
      color: var(--text-dark);
    }

    .quick-reply:hover {
      background: var(--gold-gradient);
      transform: translateY(-2px);
    }

    .typing-indicator {
      display: flex;
      align-items: center;
      gap: 5px;
      padding: 12px 16px;
      background: rgba(249, 231, 159, 0.3);
      border-radius: 18px;
      border-bottom-left-radius: 5px;
      align-self: flex-start;
      max-width: 80px;
    }

    .typing-dot {
      width: 8px;
      height: 8px;
      background: var(--text-dark);
      border-radius: 50%;
      animation: typingAnimation 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: 0s; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typingAnimation {
      0%, 60%, 100% { transform: translateY(0); }
      30% { transform: translateY(-5px); }
    }

    /* === HERO SECTION === */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 40px;
      max-width: 1200px;
      margin: 0 auto;
      animation: fadeInUp 1s ease-out;
      position: relative;
      min-height: 70vh;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: url('../../assets/images/troc.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      border-radius: 20px;
      opacity: 0.15;
      z-index: -1;
    }

    .hero-content {
      flex: 1;
      max-width: 600px;
      position: relative;
      z-index: 1;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1.2;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      color: #7a6a00;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
    }

    .btn {
      padding: 15px 30px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
      border: none;
    }

    .btn-primary {
      background: var(--gold-gradient);
      color: var(--text-dark);
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(255, 215, 0, 0.4);
    }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.9);
      color: var(--text-dark);
      border: 2px solid var(--accent-yellow);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .btn-secondary:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
      background: rgba(255, 255, 255, 1);
    }

    .hero-image {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      z-index: 1;
    }

    /* === SECTION PROGRAMME DE FIDÉLITÉ === */
    .loyalty-program {
      padding: 80px 40px;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(249, 231, 159, 0.2) 100%);
      position: relative;
      overflow: hidden;
    }

    .loyalty-container {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .loyalty-header {
      text-align: center;
      margin-bottom: 50px;
    }

    .loyalty-badge {
      display: inline-block;
      background: var(--gold-gradient);
      color: var(--text-dark);
      padding: 8px 20px;
      border-radius: 25px;
      font-weight: 600;
      margin-bottom: 20px;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .loyalty-header h2 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 15px;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .loyalty-header p {
      font-size: 1.2rem;
      color: #7a6a00;
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.6;
    }

    .tree-planting {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 30px;
      margin: 30px auto;
      max-width: 800px;
      text-align: center;
      box-shadow: var(--card-shadow);
      border: 2px solid var(--accent-yellow);
      position: relative;
      overflow: hidden;
    }

    .tree-planting::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 5px;
      background: var(--gold-gradient);
    }

    .tree-icon {
      font-size: 3rem;
      color: #2e8b57;
      margin-bottom: 15px;
      display: block;
    }

    .tree-planting h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .tree-planting p {
      font-size: 1.1rem;
      color: #7a6a00;
      line-height: 1.6;
      margin: 0;
    }

    .loyalty-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 50px;
      align-items: center;
    }

    .loyalty-points {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      padding: 40px;
      box-shadow: var(--card-shadow);
      text-align: center;
      border: 2px solid var(--accent-yellow);
    }

    .points-icon {
      width: 100px;
      height: 100px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2.5rem;
      color: white;
    }

    .points-equation {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      margin: 30px 0;
      font-size: 1.5rem;
      font-weight: 600;
    }

    .points-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
    }

    .points-amount {
      background: var(--gold-gradient);
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      font-weight: 700;
      color: white;
      box-shadow: 0 6px 20px rgba(255, 215, 0, 0.3);
    }

    .equals {
      font-size: 2rem;
      color: var(--text-dark);
    }

    .points-description {
      color: #7a6a00;
      font-size: 1rem;
    }

    .loyalty-benefits {
      display: grid;
      grid-template-columns: 1fr;
      gap: 25px;
    }

    .benefit-item {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 15px;
      padding: 25px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .benefit-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      border-color: var(--accent-yellow);
    }

    .benefit-header {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-bottom: 15px;
    }

    .benefit-icon {
      width: 50px;
      height: 50px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.3rem;
      color: white;
    }

    .benefit-header h3 {
      margin: 0;
      font-size: 1.3rem;
      color: var(--text-dark);
    }

    .benefit-item p {
      color: #7a6a00;
      margin: 0;
      line-height: 1.6;
    }

    .loyalty-cta {
      text-align: center;
      margin-top: 50px;
    }

    .loyalty-cta .btn {
      padding: 15px 40px;
      font-size: 1.2rem;
    }

    /* === SECTION CATÉGORIES === */
    .categories {
      padding: 80px 40px;
      background: rgba(255, 255, 255, 0.5);
    }

    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }

    .section-title h2 {
      font-size: 2.5rem;
      font-weight: 700;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 15px;
    }

    .section-title p {
      color: #7a6a00;
      font-size: 1.1rem;
      max-width: 600px;
      margin: 0 auto;
    }

    .categories-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .category-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      text-align: center;
      box-shadow: var(--card-shadow);
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      border: 2px solid transparent;
    }

    .category-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border-color: var(--accent-yellow);
    }

    .category-icon {
      width: 80px;
      height: 80px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 2rem;
      color: white;
    }

    .category-card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .category-card p {
      color: #7a6a00;
      margin-bottom: 20px;
    }

    .category-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: var(--text-dark);
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .category-link:hover {
      color: #d4ac0d;
      transform: translateX(5px);
    }

    /* === SECTION STATISTIQUES === */
    .stats {
      padding: 80px 40px;
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 40px 20px;
      text-align: center;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      border-color: var(--accent-yellow);
    }

    .stat-icon {
      width: 70px;
      height: 70px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 1.8rem;
      color: white;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 10px;
      background: var(--gold-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .stat-label {
      color: #7a6a00;
      font-size: 1.1rem;
      font-weight: 600;
    }

    /* === SECTION COMMENT ÇA MARCHE === */
    .how-it-works {
      padding: 80px 40px;
      background: rgba(255, 255, 255, 0.5);
    }

    .steps {
      display: flex;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
      gap: 30px;
    }

    .step {
      flex: 1;
      text-align: center;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 40px 20px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
    }

    .step:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .step-number {
      width: 60px;
      height: 60px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
      font-size: 1.5rem;
      font-weight: 700;
      color: white;
    }

    .step h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--text-dark);
    }

    .step p {
      color: #7a6a00;
      line-height: 1.6;
    }

    /* === SECTION AVANTAGES === */
    .benefits {
      padding: 80px 40px;
      background: linear-gradient(135deg, var(--light-yellow) 0%, #fff7cc 100%);
    }

    .benefits-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .benefit-card {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
    }

    .benefit-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .benefit-icon {
      width: 60px;
      height: 60px;
      background: var(--gold-gradient);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
      flex-shrink: 0;
    }

    .benefit-content h3 {
      font-size: 1.3rem;
      margin-bottom: 10px;
      color: var(--text-dark);
    }

    .benefit-content p {
      color: #7a6a00;
      line-height: 1.6;
    }

    /* === SECTION TÉMOIGNAGES === */
    .testimonials {
      padding: 80px 40px;
      background: rgba(255, 255, 255, 0.5);
    }

    .testimonials-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .testimonial-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      padding: 30px;
      box-shadow: var(--card-shadow);
      transition: all 0.3s ease;
    }

    .testimonial-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .testimonial-text {
      font-style: italic;
      margin-bottom: 20px;
      color: #7a6a00;
      line-height: 1.6;
    }

    .testimonial-author {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .author-avatar {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--accent-yellow);
    }

    .author-info h4 {
      margin: 0;
      color: var(--text-dark);
    }

    .author-info p {
      margin: 0;
      color: #7a6a00;
      font-size: 0.9rem;
    }

    /* === FOOTER === */
    .footer {
      background: var(--text-dark);
      color: white;
      padding: 60px 40px 30px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-column h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
      color: var(--main-yellow);
    }

    .footer-links {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: #ddd;
      transition: all 0.3s ease;
    }

    .footer-links a:hover {
      color: var(--main-yellow);
      transform: translateX(5px);
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-link {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .social-link:hover {
      background: var(--gold-gradient);
      transform: translateY(-5px);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 50px;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: #aaa;
      font-size: 0.9rem;
    }

    /* === ANIMATIONS GÉNÉRALES === */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @keyframes countUp {
      from { 
        transform: translateY(20px);
        opacity: 0;
      }
      to { 
        transform: translateY(0);
        opacity: 1;
      }
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
      .navbar {
        padding: 15px 20px;
        flex-direction: column;
        gap: 15px;
      }
      
      .nav-menu {
        gap: 15px;
        flex-wrap: wrap;
        justify-content: center;
      }
      
      .hero {
        flex-direction: column;
        text-align: center;
        padding: 40px 20px;
        min-height: auto;
      }
      
      .hero h1 {
        font-size: 2.5rem;
      }
      
      .hero-buttons {
        justify-content: center;
        flex-wrap: wrap;
      }
      
      .loyalty-content {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .points-equation {
        flex-direction: column;
        gap: 20px;
      }
      
      .steps {
        flex-direction: column;
      }
      
      .categories, .stats, .how-it-works, .benefits, .testimonials, .loyalty-program {
        padding: 40px 20px;
      }
      
      .footer {
        padding: 40px 20px 20px;
      }
      
      .dropdown-content {
        position: static;
        box-shadow: none;
        background: rgba(255,255,255,0.8);
      }
      
      .user-area {
        flex-direction: column;
        gap: 10px;
      }
      
      .tooltip-content {
        width: 250px;
        right: -50px;
      }
      
      .chatbot-window {
        width: 300px;
        height: 400px;
        right: 10px;
      }
      
      .chatbot-container {
        bottom: 10px;
        right: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- ANIMATIONS DE FOND -->
  <div class="background-animations">
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="floating-object"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="pulse-dots"></div>
    <div class="wave-animation"></div>
  </div>

  <!-- NAVBAR MODERNISÉE ET ANIMÉE -->
  <div class="navbar">
    <div class="logo">
      <img src="../../assets/images/logoo.png" alt="Logo ReUseMe">
    </div>
    <ul class="nav-menu">
      <li><a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Accueil</a></li>
      <li class="dropdown">
        <a href="#" class="nav-link"><i class="fas fa-box"></i> Produits <i class="fas fa-chevron-down"></i></a>
        <div class="dropdown-content">
          <a href="list_accessoires.php"><i class="fas fa-couch"></i> Accessoires Maison</a>
          <a href="list_vetement.php"><i class="fas fa-tshirt"></i> Vêtements</a>
          <a href="list_electronique.php"><i class="fas fa-laptop"></i> Électroniques</a>
        </div>
      </li>
      <li><a href="echange.php" class="nav-link"><i class="fas fa-plus-circle"></i> Vendre</a></li>
      <li><a href="forum.php" class="nav-link"><i class="fas fa-comments"></i> Forum</a></li>
      <li><a href="ajouter_reclamation.php" class="nav-link"><i class="fas fa-exclamation-circle"></i> Réclamation</a></li>
      <li><a href="cartt.php" class="nav-link"><i class="fas fa-shopping-cart"></i> Panier</a></li>
      <li><a href="profile.php" class="nav-link"><i class="fas fa-user"></i> User</a></li>
    </ul>
    
    
  </div>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1>Donnez une seconde vie à vos objets</h1>
      <p>ReUseMe est la plateforme d'échange et de vente d'objets d'occasion qui favorise la consommation responsable et l'économie circulaire.</p>
      <div class="hero-buttons">
        <button class="btn btn-primary">
          <i class="fas fa-shopping-bag"></i> Découvrir les produits
        </button>
        <a href="echange.php" class="btn btn-secondary">
          <i class="fas fa-plus-circle"></i> Vendre un objet
        </a>
      </div>
    </div>
    <div class="hero-image">
      <!-- L'image est maintenant en arrière-plan -->
    </div>
  </section>

  <!-- SECTION PROGRAMME DE FIDÉLITÉ -->
  <section class="loyalty-program">
    <div class="loyalty-container">
      <div class="loyalty-header">
        <div class="loyalty-badge">Nouveau</div>
        <h2>Rejoignez la Communauté</h2>
        <p>Le tout nouveau programme de fidélité gratuit et engagé pour la planète.</p>
        <p>Cumulez des points grâce à vos échanges responsables, débloquez vos récompenses ou faites des dons à des associations environnementales !</p>
      </div>
      
      <!-- NOUVEAU : SECTION PLANTATION D'ARBRES -->
      <div class="tree-planting">
        <i class="fas fa-seedling tree-icon"></i>
        <h3>🌱 Chaque achat plante un arbre</h3>
        <p>Chez ReUseMe, nous croyons en l'impact positif de chaque geste. C'est pourquoi <strong>chaque achat que vous effectuez sur notre plateforme contribue à planter un arbre</strong> dans le cadre de nos programmes de reforestation. Ensemble, nous créons un avenir plus vert, un échange à la fois !</p>
      </div>
      
      <div class="loyalty-content">
        <div class="loyalty-points">
          <div class="points-icon">
            <i class="fas fa-coins"></i>
          </div>
          <h3>1dt dépensé = 1 point</h3>
          <div class="points-equation">
            <div class="points-item">
              <div class="points-amount">1dt</div>
              <div class="points-description">dépensé</div>
            </div>
            <div class="equals">=</div>
            <div class="points-item">
              <div class="points-amount">1</div>
              <div class="points-description">point</div>
            </div>
          </div>
          <p style="color: #7a6a00; margin-top: 20px;">"ReUseMe : Échangez utile, plantez l'avenir !" 🌟</p>
        </div>
        
        <div class="loyalty-benefits">
          <div class="benefit-item">
            <div class="benefit-header">
              <div class="benefit-icon">
                <i class="fas fa-gift"></i>
              </div>
              <h3>Récompenses exclusives</h3>
            </div>
            <p>Échangez vos points contre des réductions, des produits éco-responsables ou des services premium.</p>
          </div>
          
          <div class="benefit-item">
            <div class="benefit-header">
              <div class="benefit-icon">
                <i class="fas fa-hand-holding-heart"></i>
              </div>
              <h3>Dons environnementaux</h3>
            </div>
            <p>Convertissez vos points en dons pour des associations qui œuvrent pour la protection de l'environnement.</p>
          </div>
          
          <div class="benefit-item">
            <div class="benefit-header">
              <div class="benefit-icon">
                <i class="fas fa-leaf"></i>
              </div>
              <h3>Impact mesurable</h3>
            </div>
            <p>Suivez votre contribution écologique et l'impact positif de vos échanges sur l'environnement.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION CATÉGORIES -->
  <section class="categories">
    <div class="section-title">
      <h2>Catégories populaires</h2>
      <p>Découvrez nos principales catégories d'objets à échanger ou acheter</p>
    </div>
    <div class="categories-grid">
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-couch"></i>
        </div>
        <h3>Maison & Déco</h3>
        <p>Meubles, décoration et accessoires pour embellir votre intérieur</p>
        <a href="list_accessoires.php" class="category-link">
          Explorer <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-tshirt"></i>
        </div>
        <h3>Vêtements</h3>
        <p>Mode éthique et vêtements de seconde main pour toute la famille</p>
        <a href="list_vetement.php" class="category-link">
          Explorer <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-laptop"></i>
        </div>
        <h3>Électroniques</h3>
        <p>Smartphones, ordinateurs et accessoires tech à petits prix</p>
        <a href="list_electronique.php" class="category-link">
          Explorer <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- SECTION STATISTIQUES -->
  <section class="stats">
    <div class="section-title">
      <h2>ReUseMe en chiffres</h2>
      <p>Découvrez l'impact de notre communauté engagée</p>
    </div>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-users"></i>
        </div>
        <div class="stat-number" data-target="12500">0</div>
        <div class="stat-label">Membres actifs</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-sync-alt"></i>
        </div>
        <div class="stat-number" data-target="37800">0</div>
        <div class="stat-label">Échanges réalisés</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-leaf"></i>
        </div>
        <div class="stat-number" data-target="42">0</div>
        <div class="stat-label">Tonnes de CO₂ économisées</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">
          <i class="fas fa-star"></i>
        </div>
        <div class="stat-number" data-target="4.8">0</div>
        <div class="stat-label">Note moyenne</div>
      </div>
    </div>
  </section>

  <!-- SECTION COMMENT ÇA MARCHE -->
  <section class="how-it-works">
    <div class="section-title">
      <h2>Comment ça marche ?</h2>
      <p>Trois étapes simples pour donner une seconde vie à vos objets</p>
    </div>
    <div class="steps">
      <div class="step">
        <div class="step-number">1</div>
        <h3>Inscrivez-vous</h3>
        <p>Créez votre compte gratuitement en quelques minutes seulement</p>
      </div>
      <div class="step">
        <div class="step-number">2</div>
        <h3>Ajoutez vos objets</h3>
        <p>Prenez des photos et décrivez les objets que vous souhaitez échanger ou vendre</p>
      </div>
      <div class="step">
        <div class="step-number">3</div>
        <h3>Échangez</h3>
        <p>Connectez-vous avec d'autres membres et convenez d'un échange ou d'une vente</p>
      </div>
    </div>
  </section>

  <!-- SECTION AVANTAGES -->
  <section class="benefits">
    <div class="section-title">
      <h2>Pourquoi choisir ReUseMe ?</h2>
      <p>Découvrez tous les avantages de notre plateforme d'échange</p>
    </div>
    <div class="benefits-grid">
      <div class="benefit-card">
        <div class="benefit-icon">
          <i class="fas fa-leaf"></i>
        </div>
        <div class="benefit-content">
          <h3>Écologique</h3>
          <p>Contribuez à réduire les déchets en donnant une seconde vie aux objets</p>
        </div>
      </div>
      <div class="benefit-card">
        <div class="benefit-icon">
          <i class="fas fa-piggy-bank"></i>
        </div>
        <div class="benefit-content">
          <h3>Économique</h3>
          <p>Faites des économies en achetant des objets de qualité à petit prix</p>
        </div>
      </div>
      <div class="benefit-card">
        <div class="benefit-icon">
          <i class="fas fa-handshake"></i>
        </div>
        <div class="benefit-content">
          <h3>Communautaire</h3>
          <p>Rejoignez une communauté de personnes engagées pour une consommation responsable</p>
        </div>
      </div>
      <div class="benefit-card">
        <div class="benefit-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div class="benefit-content">
          <h3>Sécurisé</h3>
          <p>Un système de notation et de commentaires pour des échanges en toute confiance</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION TÉMOIGNAGES -->
  <section class="testimonials">
    <div class="section-title">
      <h2>Ce que disent nos membres</h2>
      <p>Découvrez les expériences de ceux qui utilisent déjà ReUseMe</p>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-text">
          "J'ai pu me débarrasser de nombreux objets qui encombraient mon grenier tout en faisant plaisir à d'autres personnes. Une plateforme géniale !"
        </div>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=100&q=80" alt="Sophie" class="author-avatar">
          <div class="author-info">
            <h4>Sophie M.</h4>
            <p>Membre depuis 2022</p>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-text">
          "En tant qu'étudiant, ReUseMe m'a permis de me meubler mon appartement à petit budget. J'ai trouvé des perles rares !"
        </div>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Thomas" class="author-avatar">
          <div class="author-info">
            <h4>Thomas L.</h4>
            <p>Membre depuis 2023</p>
          </div>
        </div>
      </div>
      <div class="testimonial-card">
        <div class="testimonial-text">
          "Je suis une adepte de la mode éthique. Sur ReUseMe, je trouve régulièrement des vêtements de qualité à des prix défiant toute concurrence."
        </div>
        <div class="testimonial-author">
          <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=100&q=80" alt="Laura" class="author-avatar">
          <div class="author-info">
            <h4>Laura D.</h4>
            <p>Membre depuis 2021</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-column">
        <h3>ReUseMe</h3>
        <p>La plateforme d'échange d'objets qui favorise la consommation responsable et l'économie circulaire.</p>
        <div class="social-links">
          <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
      <div class="footer-column">
        <h3>Liens rapides</h3>
        <ul class="footer-links">
          <li><a href="index.php">Accueil</a></li>
          <li><a href="#">Produits</a></li>
          <li><a href="forum.php">Forum</a></li>
          <li><a href="ajouter_reclamation.php">Réclamation</a></li>
          <li><a href="cartt.php">Panier</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Catégories</h3>
        <ul class="footer-links">
          <li><a href="list_accessoires.php">Maison & Déco</a></li>
          <li><a href="list_vetement.php">Vêtements</a></li>
          <li><a href="list_electronique.php">Électroniques</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Contact</h3>
        <ul class="footer-links">
          <li><i class="fas fa-envelope"></i> contact@reuseme.com</li>
          <li><i class="fas fa-phone"></i> +216 56 257 894</li>
          <li><i class="fas fa-map-marker-alt"></i> 123 Rue de liberté, Monastir,Tunisie</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 ReUseMe. Tous droits réservés.</p>
    </div>
  </footer>

  <!-- CHATBOT ULTRA-COMPLET -->
  <div class="chatbot-container">
    <button class="chatbot-button" id="chatbotToggle">
      <i class="fas fa-robot"></i>
    </button>
    <div class="chatbot-window" id="chatbotWindow">
      <div class="chatbot-header">
        <span>Assistant ReUseMe</span>
        <button class="chatbot-close" id="chatbotClose">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="chatbot-messages" id="chatbotMessages">
        <div class="message bot-message">
          Bonjour ! 👋 Je suis l'assistant ReUseMe. Je peux vous aider avec toutes vos questions sur notre plateforme d'échange responsable. Comment puis-je vous assister aujourd'hui ?
        </div>
      </div>
      <div class="quick-replies" id="quickReplies">
        <div class="quick-reply" data-question="Comment vendre un objet ?">💼 Vendre</div>
        <div class="quick-reply" data-question="Comment acheter ?">🛒 Acheter</div>
        <div class="quick-reply" data-question="Programme fidélité">⭐ Fidélité</div>
        <div class="quick-reply" data-question="Plantation d'arbres">🌳 Arbres</div>
        <div class="quick-reply" data-question="Catégories disponibles">🏷️ Catégories</div>
        <div class="quick-reply" data-question="Contact support">📞 Contact</div>
      </div>
      <div class="chatbot-input">
        <input type="text" id="chatbotInput" placeholder="Posez-moi une question...">
        <button class="chatbot-send" id="chatbotSend">
          <i class="fas fa-paper-plane"></i>
        </button>
      </div>
    </div>
  </div>

  <script>
    // Animation pour la navbar
    document.addEventListener('DOMContentLoaded', function() {
      const navLinks = document.querySelectorAll('.nav-link');
      
      navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
          this.style.transform = 'translateY(-3px)';
        });
        
        link.addEventListener('mouseleave', function() {
          this.style.transform = 'translateY(0)';
        });
      });

      // Animation des statistiques
      const statNumbers = document.querySelectorAll('.stat-number');
      
      function animateStats() {
        statNumbers.forEach(stat => {
          const target = parseFloat(stat.getAttribute('data-target'));
          const duration = 2000; // 2 secondes
          const step = target / (duration / 16); // 60fps
          let current = 0;
          
          const timer = setInterval(() => {
            current += step;
            if (current >= target) {
              current = target;
              clearInterval(timer);
            }
            
            if (stat.getAttribute('data-target') === '4.8') {
              stat.textContent = current.toFixed(1);
            } else {
              stat.textContent = Math.floor(current).toLocaleString();
            }
          }, 16);
        });
      }
      
      // Observer pour déclencher l'animation quand la section est visible
      const statsSection = document.querySelector('.stats');
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animateStats();
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.5 });
      
      observer.observe(statsSection);

      // CHATBOT ULTRA-COMPLET
      const chatbotToggle = document.getElementById('chatbotToggle');
      const chatbotWindow = document.getElementById('chatbotWindow');
      const chatbotClose = document.getElementById('chatbotClose');
      const chatbotMessages = document.getElementById('chatbotMessages');
      const chatbotInput = document.getElementById('chatbotInput');
      const chatbotSend = document.getElementById('chatbotSend');
      const quickReplies = document.querySelectorAll('.quick-reply');

      // BASE DE CONNAISSANCES COMPLÈTE
      const knowledgeBase = {
        // === SALUTATIONS ===
        'bonjour': {
          response: `Bonjour ! 👋 Je suis ravi de vous accueillir sur ReUseMe, la plateforme d'échange responsable. Comment puis-je vous aider aujourd'hui ?`,
          keywords: ['bonjour', 'salut', 'hello', 'coucou', 'hey', 'bonsoir']
        },
        'merci': {
          response: `Je vous en prie ! 😊 N'hésitez pas si vous avez d'autres questions. Ensemble, rendons la consommation plus responsable !`,
          keywords: ['merci', 'thanks', 'thank you', 'merci beaucoup']
        },
        'au revoir': {
          response: `Au revoir ! À bientôt sur ReUseMe 👋\nN'oubliez pas : chaque échange compte pour la planète ! 🌍`,
          keywords: ['au revoir', 'bye', 'goodbye', 'à plus', 'ciao']
        },

        // === FONCTIONNEMENT GÉNÉRAL ===
        'fonctionnement': {
          response: `**ReUseMe, comment ça marche ?** 🌱

🔄 **Échanger responsablement :**
• Vendez vos objets inutilisés
• Achetez des articles de seconde main de qualité
• Échangez avec une communauté engagée

📱 **Processus simple :**
1. **Inscription gratuite** en 2 minutes
2. **Publication** de vos annonces
3. **Mise en relation** avec d'autres membres
4. **Échange sécurisé**

💚 **Impact écologique :** 
Chaque transaction réduit les déchets et favorise l'économie circulaire !`,
          keywords: ['fonctionnement', 'comment ça marche', 'comment marche', 'principe', 'comment fonctionne']
        },

        // === VENTE D'OBJETS ===
        'vendre': {
          response: `**Comment vendre un objet sur ReUseMe ?** 🛍️

📋 **Étapes simples :**
1. Cliquez sur **"Vendre"** dans le menu
2. Prenez des **photos claires** sous plusieurs angles
3. Rédigez une **description honnête** et détaillée
4. Fixez un **prix équitable**
5. **Publiez** votre annonce

💡 **Conseils pro :**
• Photos de qualité = +70% de chances de vente
• Description détaillée = confiance accrue
• Prix juste = vente rapide

⏱️ **Temps moyen :** Moins de 5 minutes pour publier !`,
          keywords: ['vendre', 'vendre objet', 'comment vendre', 'mettre en vente', 'publication', 'vendre un produit']
        },

        // === ACHAT ===
        'acheter': {
          response: `**Comment acheter sur ReUseMe ?** 🛒

🛍️ **Processus d'achat :**
1. **Parcourez** nos catégories
2. **Trouvez** l'objet qui vous plaît
3. **Contactez** le vendeur via le chat
4. **Convenez** des modalités
5. **Finalisez** l'échange

🔍 **Conseils :**
• Vérifiez les avis des vendeurs
• Posez des questions sur l'état de l'objet
• Rencontrez-vous dans des lieux publics

💰 **Paiement :** Direct avec le vendeur, sécurisé par notre système`,
          keywords: ['acheter', 'comment acheter', 'acheter objet', 'procédure achat', 'comment commander']
        },

        // === PROGRAMME FIDÉLITÉ ===
        'fidélité': {
          response: `**Notre Programme Fidélité Éco-Responsable** 🌟

💰 **1 dt dépensé = 1 point fidélité**

🎁 **Utilisez vos points :**
• **Réductions** sur vos prochains achats
• **Produits éco-responsables** exclusifs
• **Services premium**

🌳 **Option solidaire :**
• **Convertir vos points** en dons pour des associations environnementales

📊 **Suivi en temps réel :**
Visualisez votre impact écologique et vos économies !

🔢 **Seuils de récompenses :**
• 100 points : -10% sur votre prochain achat
• 500 points : Produit éco-responsable offert
• 1000 points : Cadeau surprise + plantation d'arbre en votre nom`,
          keywords: ['fidélité', 'points', 'programme fidélité', 'récompenses', 'points fidélité', 'cumuler points']
        },

        // === PLANTATION D'ARBRES ===
        'arbres': {
          response: `**Chaque Achat Plante un Arbre !** 🌳

🌱 **Notre engagement écologique :**
• **1 achat = 1 arbre planté**
• Collaboration avec des **programmes de reforestation**
• Impact **mesurable et transparent**

📈 **Notre impact actuel :**
• **+42,000 arbres** plantés
• **+125 tonnes de CO₂** compensées
• Communauté de **+12,500 membres** engagés

🌍 **Zones de plantation :**
• Forêts méditerranéennes
• Zones déboisées de Tunisie
• Projets de reforestation locaux

💚 **Votre contribution compte :**
Chaque échange sur ReUseMe créé un impact positif !`,
          keywords: ['arbre', 'plantation', 'écologie', 'environnement', 'reforestation', 'co2', 'impact écologique']
        },

        // === CATÉGORIES ===
        'catégories': {
          response: `**Nos Catégories d'Objets** 🏷️

🏠 **Maison & Déco**
• Meubles, canapés, tables
• Décoration, vaisselle, luminaires
• Électroménager, ustensiles de cuisine
• Objets pour embellir votre intérieur

👕 **Vêtements & Mode**
• Vêtements éthiques seconde main
• Accessoires mode durable
• Chaussures, sacs, bijoux
• Pour toute la famille

💻 **Électroniques**
• Smartphones, ordinateurs, tablettes
• Accessoires tech, câbles, chargeurs
• Électronique reconditionnée
• Jeux vidéo, consoles

🎮 **Loisirs & Culture**
• Livres, BD, magazines
• Instruments de musique
• Équipement sportif
• Jeux de société, collections

🎯 **Explorez nos catégories via le menu "Produits" !**`,
          keywords: ['catégorie', 'catégories', 'types', 'quoi vendre', 'produits', 'articles']
        },

        // === CONTACT ===
        'contact': {
          response: `**Contactez Notre Équipe** 📞

📧 **Email :** contact@reuseme.com
📞 **Téléphone :** +216 56 257 894
📍 **Adresse :** 123 Rue de liberté, Monastir, Tunisie

🕒 **Horaires :**
• Lundi-Vendredi : 9h-18h
• Samedi : 9h-13h
• Dimanche : Fermé

💬 **Support :**
Réponse sous 24h maximum !

🌐 **Réseaux sociaux :**
Suivez-nous pour des actualités et conseils !`,
          keywords: ['contact', 'contacter', 'support', 'aide', 'téléphone', 'email', 'adresse', 'coordonnées']
        },

        // === PRIX ET COÛTS ===
        'prix': {
          response: `**Tarifs et Coûts** 💰

🎉 **Inscription gratuite !**
📦 **Publication d'annonces : Gratuite**
🤝 **Commission : 5%** sur les ventes réussies

💳 **Paiements sécurisés :**
• Paiement en ligne sécurisé
• Protection acheteur/vendeur
• Transactions transparentes

💰 **Exemple concret :**
• Objet vendu à **50 dt**
• Commission : **2.5 dt**
• **Vous recevez : 47.5 dt**

📊 **Aucun frais caché !**`,
          keywords: ['prix', 'coût', 'tarif', 'commission', 'frais', 'combien coûte', 'frais de vente']
        },

        // === LIVRAISON ===
        'livraison': {
          response: `**Options de Livraison** 🚚

📦 **Modes de livraison :**
• **Retrait en main propre** (recommandé)
• **Livraison locale** (selon disponibilité)
• **Points relais** (partenariats en cours)

📍 **Zone de service :**
• **Tunisie entière**
• Livraison internationale en projet

⏱️ **Délais :**
• Accord direct entre acheteur et vendeur
• Flexibilité selon vos disponibilités

💡 **Conseils :**
• Rencontrez-vous dans des lieux publics
• Vérifiez l'objet avant paiement
• Échangez pendant les heures de jour`,
          keywords: ['livraison', 'livrer', 'expédition', 'retrait', 'main propre', 'délai', 'frais de port']
        },

        // === SÉCURITÉ ===
        'sécurité': {
          response: `**Sécurité des Transactions** 🔒

🛡️ **Protections :**
• **Système de notation** des membres
• **Commentaires vérifiés**
• **Profils authentifiés**
• **Support modération** active

💡 **Conseils sécurité :**
• **Rencontrez-vous** dans des lieux publics
• **Vérifiez les avis** des membres
• **Utilisez le chat intégré** pour communiquer
• **Signalez** tout comportement suspect

🚨 **Support :** Notre équipe modère toutes les activités !

📞 **En cas de problème :** Contactez-nous immédiatement !`,
          keywords: ['sécurité', 'sûr', 'confiance', 'protégé', 'arnaque', 'risque', 'sécurisé']
        },

        // === INSCRIPTION ===
        'inscription': {
          response: `**Comment s'inscrire ?** 📝

🎯 **Processus simple :**
1. Cliquez sur **"S'inscrire"**
2. Remplissez le **formulaire** (2 minutes)
3. **Confirmez** votre email
4. **Complétez** votre profil

✅ **Avantages :**
• **Accès complet** à la plateforme
• **Publication illimitée** d'annonces
• **Accès au programme** de fidélité
• **Support prioritaire**

⏱️ **Temps :** Moins de 3 minutes !`,
          keywords: ['inscription', 's inscrire', 'créer compte', 'enregistrement', 'devenir membre']
        },

        // === CONSEILS VENTE ===
        'conseils vente': {
          response: `**Conseils pour Bien Vendre** 💡

📸 **Photos de qualité :**
• **Éclairage naturel**
• **Plusieurs angles**
• **Fond neutre**
• **Détails importants**

📝 **Description efficace :**
• **État réel** de l'objet
• **Dimensions et mesures**
• **Marque et modèle**
• **Histoire** de l'objet

💰 **Prix juste :**
• **Recherchez** les prix similaires
• **Justifiez** votre prix
• **Négociation** possible

🚀 **Boostez votre annonce :**
• **Répondez rapidement** aux messages
• **Mettez à jour** régulièrement
• **Partagez** sur les réseaux`,
          keywords: ['conseils vente', 'comment bien vendre', 'augmenter ventes', 'photos', 'description', 'prix']
        },

        // === STATISTIQUES ===
        'statistiques': {
          response: `**ReUseMe en Chiffres** 📊

👥 **Communauté :**
• **12,500 membres** actifs
• **+500 nouvelles inscriptions** par mois
• **92% de satisfaction**

🔄 **Échanges :**
• **37,800 échanges** réalisés
• **Taux de réussite : 94%**
• **+8,000 objets** disponibles

🌍 **Impact écologique :**
• **42 tonnes de CO₂** économisées
• **+42,000 arbres** plantés
• **Equivalent de 85 voitures** retirées de la route

⭐ **Satisfaction :**
• **Note moyenne : 4.8/5**
• **97% des membres** nous recommandent`,
          keywords: ['statistiques', 'chiffres', 'données', 'impact', 'membres', 'échanges']
        },

        // === RÉCLAMATIONS ===
        'réclamation': {
          response: `**Service Réclamation** ⚠️

📋 **Comment signaler un problème :**
1. **Contactez d'abord** l'autre membre
2. Si non résolu, **contactez notre support**
3. **Fournissez** les preuves (captures, photos)
4. **Notre équipe** intervient sous 48h

🛡️ **Protections :**
• **Médiation** en cas de conflit
• **Suspension** des comptes problématiques
• **Remboursement** si applicable

📞 **Contact urgent :** +216 56 257 894

⏱️ **Délai de traitement :** 24-48 heures`,
          keywords: ['réclamation', 'problème', 'litige', 'conflit', 'signalement', 'arnaque', 'problème achat']
        },

        // === FORUM ===
        'forum': {
          response: `**Forum Communautaire** 💬

🎯 **Discutez et échangez :**
• **Conseils** entre membres
• **Retours d'expérience**
• **Questions techniques**
• **Événements locaux**

📚 **Sections :**
• **Conseils d'achat/vente**
• **Écologie et développement durable**
• **Rencontres entre membres**
• **Suggestions d'amélioration**

👥 **Communauté bienveillante :**
• **Entraide** entre membres
• **Partage** de bonnes pratiques
• **Réseautage** local

🔒 **Modéré 24h/24** pour votre sécurité !`,
          keywords: ['forum', 'communauté', 'discussion', 'échange', 'conseils communauté']
        },

        // === APPLICATION MOBILE ===
        'application': {
          response: `**Application Mobile** 📱

📲 **Disponible sur :**
• **iOS** (App Store)
• **Android** (Google Play)

⭐ **Fonctionnalités :**
• **Notifications** en temps réel
• **Chat intégré** optimisé
• **Recherche avancée**
• **Gestion simplifiée** des annonces

🚀 **Avantages :**
• **Publication rapide** depuis votre mobile
• **Photos directement** depuis l'appareil
• **Géolocalisation** des annonces proches
• **Mode hors-ligne** partiel

🔒 **Sécurité renforcée** sur mobile !`,
          keywords: ['application', 'appli', 'mobile', 'télécharger', 'iOS', 'android', 'app store']
        },

        // === PARTENARIATS ===
        'partenariats': {
          response: `**Partenariats et Collaborations** 🤝

🌱 **Avec des associations environnementales :**
• **Programmes de reforestation**
• **Sensibilisation écologique**
• **Événements de nettoyage**

🏢 **Entreprises partenaires :**
• **Éco-responsables**
• **Commerce local**
• **Artisans tunisiens**

🎯 **Objectifs :**
• **Développer l'économie circulaire**
• **Soutenir le commerce local**
• **Sensibiliser à l'écologie**

💼 **Devenir partenaire :** contact@reuseme.com`,
          keywords: ['partenariat', 'collaboration', 'partenaire', 'association', 'entreprise partenaire']
        },

        // === ÉVÉNEMENTS ===
        'événements': {
          response: `**Événements ReUseMe** 🎉

📅 **Prochains événements :**
• **Marché d'échange local** - Chaque samedi
• **Atelier réparation** - Premier dimanche du mois
• **Collecte solidaire** - En continu

📍 **Lieux :**
• **Monastir** (siège)
• **Tunis** (événements mensuels)
• **Sousse** (en projet)

🎯 **Objectifs :**
• **Rencontres** entre membres
• **Sensibilisation** écologique
• **Échanges directs**

📢 **Infos :** Suivez nos réseaux sociaux !`,
          keywords: ['événement', 'évènement', 'rencontre', 'marché', 'atelier', 'collecte']
        }
      };

      // Fonction pour trouver la meilleure réponse
      function findBestResponse(userMessage) {
        const lowerMessage = userMessage.toLowerCase();
        
        // Recherche par mots-clés dans la base de connaissances
        for (const [topic, data] of Object.entries(knowledgeBase)) {
          for (const keyword of data.keywords) {
            if (lowerMessage.includes(keyword)) {
              return data.response;
            }
          }
        }
        
        // Réponses contextuelles intelligentes supplémentaires
        if (lowerMessage.includes('quoi') && lowerMessage.includes('vendre')) {
          return `**Idées d'objets à vendre :** 💡

🏠 **Maison :** Meubles, électroménager, décoration, vaisselle
👕 **Vêtements :** Vêtements de marque, chaussures, accessoires, sacs
💻 **Électronique :** Smartphones, ordinateurs, tablettes, jeux vidéo
🎮 **Loisirs :** Livres, instruments, équipement sportif, collections
🎨 **Artisanat :** Créations locales, objets artisanaux

💡 **Conseil :** Les objets en bon état et bien photographiés se vendent le mieux !`;
        }
        
        if (lowerMessage.includes('gagner') || lowerMessage.includes('argent')) {
          return `**Gagner de l'argent avec ReUseMe :** 💰

🔄 **Vendez ce que vous n'utilisez plus :**
• Objets qui prennent la poussière
• Vêtements jamais portés
• Électronique obsolète
• Cadeaux non utilisés

📈 **Stratégies gagnantes :**
• Prix juste = vente rapide
• Photos qualité = confiance
• Description honnête = retour positif
• Réponse rapide = satisfaction client

🌱 **Bonus :** Vous faites un geste écologique en même temps !`;
        }

        if (lowerMessage.includes('débutant') || lowerMessage.includes('première fois')) {
          return `**Bienvenue débutant !** 🎯

Voici comment commencer :

1. **Explorez** la plateforme sans inscription
2. **Inscrivez-vous** gratuitement (3 minutes)
3. **Parcourez** les catégories qui vous intéressent
4. **Posez vos questions** - la communauté est bienveillante !

💡 **Premiers pas recommandés :**
• Commencez par un petit achat pour tester
• Lisez les avis des vendeurs
• N'hésitez pas à demander de l'aide

Bienvenue dans la communauté ReUseMe ! 🌱`;
        }

        // Réponse par défaut intelligente
        const defaultResponses = [
          `Je suis spécialisé dans les questions sur ReUseMe ! Posez-moi une question sur :
• La vente d'objets 🛍️
• L'achat responsable 🛒
• Notre programme fidélité 🌟
• La plantation d'arbres 🌳
• Nos catégories 🏷️
• La sécurité des transactions 🔒
• Comment nous contacter 📞`,

          `En tant qu'assistant ReUseMe, je peux vous aider avec tout ce qui concerne notre plateforme d'échange responsable. Quelle est votre question précise ? 😊`,

          `Je me concentre sur ReUseMe : échanges responsables, programme fidélité, impact écologique, communauté engagée. Comment puis-je vous assister aujourd'hui ? 🌱`,

          `Je peux vous renseigner sur : l'inscription, la vente, l'achat, le programme fidélité, la plantation d'arbres, la sécurité, et bien plus ! Dites-moi ce qui vous intéresse 🤔`
        ];
        
        return defaultResponses[Math.floor(Math.random() * defaultResponses.length)];
      }

      // Fonction pour ajouter un message
      function addMessage(text, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
        
        // Formater le texte avec des sauts de ligne
        const formattedText = text.replace(/\n/g, '<br>');
        messageDiv.innerHTML = formattedText;
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
      }

      // Fonction pour envoyer un message
      function sendMessage() {
        const message = chatbotInput.value.trim();
        if (message) {
          addMessage(message, true);
          chatbotInput.value = '';
          
          // Indicateur de frappe
          showTypingIndicator();
          
          // Réponse après un délai réaliste
          setTimeout(() => {
            hideTypingIndicator();
            const response = findBestResponse(message);
            addMessage(response);
          }, 800 + Math.random() * 800); // Délai variable pour plus de naturel
        }
      }

      // Indicateur de frappe
      function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'typing-indicator';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = `
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        `;
        chatbotMessages.appendChild(typingDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
      }

      function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
          typingIndicator.remove();
        }
      }

      // Événements
      chatbotToggle.addEventListener('click', () => {
        chatbotWindow.style.display = 'flex';
        chatbotInput.focus();
      });

      chatbotClose.addEventListener('click', () => {
        chatbotWindow.style.display = 'none';
      });

      chatbotSend.addEventListener('click', sendMessage);

      chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
          sendMessage();
        }
      });

      // Réponses rapides
      quickReplies.forEach(reply => {
        reply.addEventListener('click', () => {
          const question = reply.getAttribute('data-question');
          addMessage(question, true);
          
          showTypingIndicator();
          setTimeout(() => {
            hideTypingIndicator();
            const response = findBestResponse(question);
            addMessage(response);
          }, 600);
        });
      });

      // Message de bienvenue automatique après 3 secondes
      setTimeout(() => {
        if (!chatbotWindow.style.display || chatbotWindow.style.display === 'none') {
          chatbotToggle.style.animation = 'pulse 2s infinite';
          setTimeout(() => {
            chatbotToggle.style.animation = '';
          }, 6000);
        }
      }, 3000);

      // Fermer le chatbot en cliquant à l'extérieur
      document.addEventListener('click', (e) => {
        if (!chatbotWindow.contains(e.target) && !chatbotToggle.contains(e.target)) {
          chatbotWindow.style.display = 'none';
        }
      });
    });
  </script>
</body>
</html>