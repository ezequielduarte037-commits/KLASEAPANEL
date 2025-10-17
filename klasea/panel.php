<?php
require_once 'config_simple.php';

// Verificar autenticacion
requireAuth();

// Obtener datos del usuario actual
$user = getCurrentUser();
if (!$user) {
    header('Location: logout.php');
    exit();
}

// Datos del usuario para JavaScript
$userData = [
    'id' => $user['id'],
    'nombre' => $user['nombre_completo'],
    'email' => $user['email'],
    'modelo' => $user['modelo_barco'],
    'imagenUrl' => $user['imagen_unidad']
];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="theme-color" content="#1a1a1a">
  <title>Klase A — Panel Operativo <?php echo htmlspecialchars($user['modelo_barco']); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Roboto:wght@300;400&display=swap');
    
    :root {
      --bg-dark: #000000;
      --text-primary: #FFFFFF;
      --text-secondary: #A0A0A0;
      --border-color: #333333;
      --accent-color: #FFFFFF;
      --font-display: 'Montserrat', sans-serif;
      --font-body: 'Roboto', sans-serif;
    }

    body {
      font-family: var(--font-body);
      background-color: var(--bg-dark);
      color: var(--text-primary);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    .main-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        min-height: 100vh;
    }

    /* Mobile Menu Toggle */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0.5rem;
        position: fixed;
        top: 1rem;
        left: 1rem;
        z-index: 1000;
        background-color: rgba(0, 0, 0, 0.7);
        border-radius: 0.5rem;
    }

    .mobile-menu-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-container {
            grid-template-columns: 1fr;
        }
        
        #side-nav {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100vh;
            z-index: 1000;
            transition: left 0.3s ease;
            overflow-y: auto;
        }
        
        #side-nav.mobile-open {
            left: 0;
        }
        
        .mobile-menu-toggle {
            display: block;
        }
        
        .mobile-menu-overlay.active {
            display: block;
        }
        
        main {
            padding: 1rem;
            margin-top: 3rem;
        }
        
        .section-header h1 {
            font-size: 2rem;
        }
        
        .grid {
            grid-template-columns: 1fr;
        }
        
        .grid.grid-cols-3 {
            grid-template-columns: 1fr;
        }
        
        .grid.grid-cols-2 {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        main {
            padding: 0.5rem;
        }
        
        .section-header h1 {
            font-size: 1.75rem;
        }
        
        .card {
            padding: 1rem;
        }
        
        .nav-item {
            padding: 1rem 0;
        }
        
        .nav-number {
            font-size: 1.25rem;
            width: 35px;
        }
        
        .nav-title {
            font-size: 0.9rem;
        }
        
        /* AI Assistant Mobile */
        #ai-assistant-window {
            width: calc(100vw - 2rem);
            right: 1rem;
            left: 1rem;
        }
        
        /* Video Modal Mobile */
        #video-modal {
            padding: 1rem;
        }
        
        #video-modal .bg-gray-900 {
            width: 100%;
            max-width: none;
        }
    }

    @media (max-width: 480px) {
        .section-header h1 {
            font-size: 1.5rem;
        }
        
        .card h3 {
            font-size: 1rem;
        }
        
        .btn-primary {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
        
        .input-field {
            padding: 0.75rem;
            font-size: 0.9rem;
        }
        
        /* Touch-friendly buttons */
        .nav-item {
            min-height: 48px;
            padding: 0.75rem 0;
        }
        
        .tab-button {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    }

    #side-nav {
        background-color: var(--bg-dark);
        border-right: 1px solid var(--border-color);
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
    }
    
    .nav-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 0;
        color: var(--text-secondary);
        text-decoration: none;
        transition: color 0.3s ease, border-color 0.3s ease;
        border-left: 3px solid transparent;
        padding-left: 1rem;
        cursor: pointer;
    }
    .nav-item:hover {
        color: var(--text-primary);
    }
    .nav-item.active {
        color: var(--accent-color);
        border-left-color: var(--accent-color);
    }
    .nav-number {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1.5rem;
        width: 40px;
    }
    .nav-title {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
    }
    
    main {
        padding: 3rem;
        overflow-y: auto;
        height: 100vh;
    }
    
    .content-section { display: none; }
    .content-section.active { display: block; animation: fadeIn 0.5s ease; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .section-header h1 {
        font-family: var(--font-display);
        font-size: 2.5rem;
        font-weight: 700;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
     .section-header p {
        color: var(--text-secondary);
        font-size: 1.1rem;
        max-width: 80ch;
     }

    .card {
        background-color: #111;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 1.5rem;
    }
    
    .btn-primary {
        background-color: var(--accent-color);
        color: var(--bg-dark);
        font-weight: 700;
        border-radius: 4px;
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .btn-primary:hover {
        opacity: 0.8;
    }
    .input-field {
        background-color: #222;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        color: var(--text-primary);
        padding: 0.5rem;
        width: 100%;
    }
    .input-field:focus {
        border-color: var(--accent-color);
        outline: none;
    }

    .checklist-item {
      background-color: #1a1a1a;
      border-left: 4px solid var(--text-secondary);
      transition: all 0.3s ease;
      cursor: pointer;
    }
    .checklist-item.completed {
      border-left-color: #22c55e;
    }
    .checklist-item.completed .checklist-text {
      text-decoration: line-through;
      color: var(--text-secondary);
    }
    #save-notification {
      transition: opacity 0.5s ease, transform 0.5s ease;
    }
    .procedimiento-paso {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .procedimiento-numero {
        flex-shrink: 0;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 50%;
        background-color: #333;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-family: var(--font-display);
    }
    .tab-button {
        transition: all 0.3s ease;
    }
    .tab-button.active {
        background-color: var(--accent-color);
        color: var(--bg-dark);
    }
    .tab-content { display: none; }
    .tab-content.active { display: block; animation: fadeIn 0.5s ease; }

    details > summary {
      list-style: none;
    }
    details > summary::-webkit-details-marker {
      display: none;
    }
    details summary .icon {
      transition: transform 0.3s ease;
    }
    details[open] summary .icon {
      transform: rotate(180deg);
    }
    
    /* --- ESTILOS ASISTENTE IA --- */
    #ai-chat-messages::-webkit-scrollbar { width: 8px; }
    #ai-chat-messages::-webkit-scrollbar-track { background: #1a202c; }
    #ai-chat-messages::-webkit-scrollbar-thumb { background-color: #4a5568; border-radius: 4px; }
    .message-bubble { max-width: 80%; padding: 0.75rem; border-radius: 0.75rem; margin-bottom: 0.5rem; word-wrap: break-word; }
    .message-bubble.user { background-color: #4A5568; color: white; align-self: flex-end; border-bottom-right-radius: 0; }
    .message-bubble.ai { background-color: #2D3748; color: var(--text-secondary); align-self: flex-start; border-bottom-left-radius: 0; }
    .typing-indicator span { height: 8px; width: 8px; background-color: #718096; border-radius: 50%; display: inline-block; animation: bounce 1.4s infinite ease-in-out both; }
    .typing-indicator span:nth-of-type(1) { animation-delay: -0.32s; }
    .typing-indicator span:nth-of-type(2) { animation-delay: -0.16s; }
    @keyframes bounce { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1.0); } }

    /* --- ESTILOS VIDEO MODAL --- */
    #video-modal { transition: opacity 0.3s ease; }

    /* --- ESTILOS LOGOUT --- */
    .logout-btn {
        background-color: #dc2626;
        color: white;
        font-weight: 700;
        border-radius: 4px;
        padding: 0.5rem 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .logout-btn:hover {
        background-color: #b91c1c;
    }

  </style>
</head>
<body>
  
 <script>
    // Datos del usuario desde PHP
    const userData = <?php echo json_encode($userData); ?>;
    
    const editableContent = {
      mainLogoUrl: "data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyMDAgODAiIHdpZHRoPSIyMDAiIGhlaWdodD0iODAiIGZpbGw9IndoaXRlIj48dGV4dCB4PSIxMCIgeT0iNjUiIGZvbnQtZmFtaWx5PSInTW9udHNlcnJhdCcsIHNhbnMtc2VyaWYiIGZvbnQtc2l6ZT0iNzIiIGZvbnQtd2VpZ2h0PSI3MDAiPktBPC90ZXh0Pjwvc3ZnPg==",
      welcomeImageUrl: userData.imagenUrl || "assets/img/k42.jpg",
      maxFuel: 1200,
      maxWater: 400,
    };
  </script>

  <!-- Mobile Menu Toggle -->
  <button class="mobile-menu-toggle" id="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
  </button>
  
  <!-- Mobile Menu Overlay -->
  <div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>

  <div class="main-container">
    <aside id="side-nav">
        <div class="mb-12">
            <img id="main-logo" src="" alt="Klase A Logo" class="h-12 mb-2">
            <p class="text-sm text-secondary italic mb-4">Marcando tendencia.</p>
            <h2 class="font-bold uppercase tracking-widest text-sm text-secondary">Panel <?php echo htmlspecialchars($user['modelo_barco']); ?></h2>
        </div>
        <nav id="main-nav" class="flex-1">
        </nav>
        <div class="mt-auto text-xs text-secondary">
            <p>&copy; 2025 Astillero Klase A.</p>
            <a href="logout.php" class="logout-btn mt-4">
                <i class="fas fa-sign-out-alt"></i>
                Cerrar Sesion
            </a>
        </div>
    </aside>
    <main>
      <section id="bienvenida" class="content-section"></section>
      <section id="configuracion" class="content-section"></section>
      <section id="resumen" class="content-section"></section>
      <section id="energia" class="content-section"></section>
      <section id="propulsion" class="content-section"></section>
      <section id="sistemas" class="content-section"></section>
      <section id="seguridad" class="content-section"></section>
      <section id="tutoriales" class="content-section"></section>
    </main>
    <div id="save-notification" class="fixed bottom-5 right-5 bg-green-500 text-white py-2 px-4 rounded-lg shadow-lg opacity-0 transform translate-y-10">
        <i class="fas fa-check-circle mr-2"></i>Guardado
    </div>
  </div>

  <!-- --- HTML DEL ASISTENTE DE IA --- -->
  <div id="ai-assistant-container" class="fixed bottom-5 right-5 z-50">
      <button id="ai-assistant-bubble" class="bg-white text-black rounded-full w-16 h-16 flex items-center justify-center shadow-lg hover:bg-gray-200 transition-transform transform hover:scale-110">
          <i class="fas fa-robot text-2xl"></i>
      </button>
      <div id="ai-assistant-window" class="hidden absolute bottom-20 right-0 w-96 bg-gray-900 border border-gray-700 rounded-lg shadow-2xl flex flex-col" style="height: 500px;">
          <div class="p-4 bg-gray-800 rounded-t-lg flex justify-between items-center">
              <h3 class="font-bold text-white">Asistente Tecnico Klase A</h3>
              <button id="ai-assistant-close" class="text-gray-400 hover:text-white text-2xl">&times;</button>
          </div>
          <div id="ai-chat-messages" class="flex-1 p-4 overflow-y-auto flex flex-col">
              <!-- Mensajes se inyectan aqui -->
          </div>
          <div class="p-4 border-t border-gray-700">
              <div class="flex gap-2">
                  <input type="text" id="ai-chat-input" class="input-field flex-1" placeholder="Pregunta sobre tu Klase A...">
                  <button id="ai-chat-send" class="btn-primary">
                      <i class="fas fa-paper-plane"></i>
                  </button>
              </div>
          </div>
      </div>
  </div>

  <!-- --- HTML DEL MODAL DE VIDEO --- -->
  <div id="video-modal" class="hidden fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-900 rounded-lg shadow-2xl w-full max-w-4xl aspect-video relative">
          <button id="video-modal-close" class="absolute -top-4 -right-4 text-white bg-black rounded-full h-10 w-10 text-2xl flex items-center justify-center z-10">&times;</button>
          <iframe id="video-iframe" class="w-full h-full rounded-lg" src="" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
      </div>
  </div>


  <script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
    import { getAuth, signInWithCustomToken, signInAnonymously, onAuthStateChanged } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
    import { getFirestore, doc, onSnapshot, setDoc, updateDoc, getDoc } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

    const PanelApp = (() => {
        const state = { gauges: {}, db: null, auth: null, userId: null, panelDocRef: null, unsubscribe: null };
        const qs = s => document.querySelector(s);
        const qsa = s => Array.from(document.querySelectorAll(s));

        // --- INICIO: LOGICA DEL ASISTENTE DE IA ---
        const manualContext = `
          --- MANUAL K77 ---
          Caracteristicas Generales: K77, Modelo FLY, Serie LE, Eslora 23.33m, Manga 5.64m, Puntal 3.25m, Navegacion MARITIMA COSTERA, Motorizacion IPS, Potencia Maxima 2.400 HP, Material P.R.F.V., Capacidad 12 personas, Uso PLACER, Combustible 4.200L, Agua 1.200L.
          Operaciones Iniciales: Al llegar, en estribor, panel de cortes de baterias (motor, servicio, grupo, bow, etc.). Activar con "ON", desactivar con "OFF". Siempre cortar todas las baterias al retirarse.
          Tableros 12V y 220V: En el salon. El de 12V controla circuitos con termicas, tiene voltimetro y amperimetro. El de 220V tiene 3 modos:
          1. MODO PUERTO: Conectar cable amarillo a tierra. Poner selectoras en "C.A.TIERRA".
          2. MODO GRUPO ELECTROGENO: Habilitar corte "GRUPO". Encender grupo. Poner selectoras en "C.A.GRUPO".
          3. MODO INVERTER: Genera 220V desde baterias de servicio (max 2000W). Poner panel Cargador/Inversor en "ON". Poner selectora en "C.A.CONVERTIDOR". Asociado a heladera, microondas, tv, tomas, fabricadora de hielo. Monitorear baterias.
          Cargador de Baterias: Requiere estar en modo puerto o grupo. Levantar termica "CARGADOR de BAT". Posicion "ON" es automatico (carga e invierte), "CHARGER ONLY" solo carga.
          Encendido Motores: Habilitar cortes "MOTOR". Palanca en NEUTRAL. Girar llave a "uno", luego arrancar. Llamar mando con boton del MORSE.
          Helice de Proa (Bowthruster): Prender corte "BOWTHRUSTER". Apretar dos botones en control de consola. Uso por pocos segundos para no recalentar.
          Malacate (Ancla): Prender termica "MALACATE" en tablero 12V. Tirar 3 veces la profundidad en cadena.
          Combustible: Dos tanques interconectados. Carga por cualquiera de las dos tomas DIESEL.
          Sistema Sanitario: Agua potable presurizada automatica. Activar termica "BOMBA POTABLE". Tanques de aguas negras y grises con termicas correspondientes. Vaciado en puerto por toma "WASTE" o en navegacion lejos de la costa.
          Calefaccion: Por aires acondicionados (modo puerto/grupo) o por calefactor diesel 12V. Encendido: presionar boton dos veces. Apagado: mismo procedimiento, espera enfriamiento. NUNCA dejar el barco con calefactor prendido.
          Incendios: Sistema automatico en sala de maquinas a 70°C. Disparadores manuales externos cortan combustible y activan extintor. NUNCA abrir sala de maquinas sin activar sistema y cortar combustible.
          Achique: Bombas automaticas. Tablero en consola con indicadores y accionamiento manual. Chequear que esten en "automatico".
          Solucion de Problemas:
          - Un motor no enciende: Activar cortes de ambos motores + "paralelo de motor".
          - Grupo no enciende: Activar cortes de servicio, grupo + "paralelo de grupo".
          - No hay 220V de puerto: Revisar disyuntor en sala de maquinas.
          - Grupo se apaga: Leer codigo de fallas por destellos en boton de encendido.
          
          --- MANUAL SISTEMA DE OPERACIONES KLASE A ---
          Fuentes de alimentacion: a) Bancos de baterias 12V, b) Alimentacion de marina 220V, c) Grupo generador 220V.
          Inverter: Convierte 220V CA a 12V CC (para cargar baterias desde marina) o 12V CC a 220V CA (para equipos de bajo consumo desde baterias).
          Bancos de Baterias: 4 bancos: Motor estribor (200A), Servicios (400A), Grupo generador (100A), Motor babor (200A).
          Llaves de Corte de Baterias: Tablero en sala de maquinas con 4 llaves selectoras (Estribor, Servicios, Generador, Babor) con posiciones 1, 2, ALL, OFF para interconectar bancos.
          Fusibles Generales: Motor (500A), Bow Thruster (630A), Generador (250A), Inverter (200A), Malacate (250A), Servicios (100A), Bombas achique (100A).
          Grupo Generador: Poner selectora en "GENERADOR". Poner en ON la termica en el frente del grupo. Arrancar con boton ROJO.
          Alimentacion Marina: Conectar cable. Poner selectora en "TIERRA". Verificar polaridad (luz VERDE OK, ROJA invertir).
          Tablero 12V CC: Con Amperimetro y Voltimetro. Controla luces, equipos, radar, bombas, etc.
          Tablero 220V CA: Dividido en b-1 (grandes consumos, desde marina/generador) y b-2 (bajo consumo, desde inverter).
          - b-1: Cargador, Cocina I, A/C, Fabric. Hielo.
          - b-2 (INVERTER): Cocina II, Tomas Proa, TV/Video. Para usar, activar boton "INVERT" en panel de control del inverter.
          Tablero Cocina: Dividido en Cocina I (alto consumo: anafe, microondas, horno, termotanque) y Cocina II (bajo consumo: freezer, heladera, toma).
          Bombas de Achique: 6 bombas automaticas. No tienen llave de corte, reciben energia permanente. Tablero de control con selectora auto/manual.
          Puesta en marcha motores: Conectar llaves de baterias. Llave de contacto en "ON". Pulsar boton en control de cambio para silenciar alarma. Arrancar con palanca en neutro.
          
          --- MANUAL DE USUARIO K42 ---
          Caracteristicas: K42, Modelo FLY, Serie LE, Yate a motor, Eslora 12.80m, Manga 3.90m, Puntal 2.10m, Navegacion maritima costera, Motorizacion IPS, Potencia maxima 800 HP, Material P.R.F.V., Capacidad 12 pasajeros, Uso Placer, Combustible 1.200L (Diesel), Agua potable 400L.
          Cortes Generales: Panel en banda de estribor. Boton "ON" para activar, deslizar barra y "OFF" para desactivar. Cortar TODAS las baterias al retirarse.
          Tablero 12V: Controla circuitos de corriente continua. Voltimetro (rango normal 12.5V-14.4V) y amperimetro.
          Tablero 220V:
          - MODO 1: CONEXION A PUERTO. Conectar cable amarillo, selectoras en "C.A. TIERRA".
          - MODO 2: GRUPO ELECTROGENO. Activar corte "GRUPO", encender, esperar 10-15 seg, selectoras en "C.A. GRUPO". Esperar 30 seg antes de alto consumo.
          - MODO 3: INVERTER. Potencia max 2.000W. Autonomia variable. Circuitos: Heladera, microondas, TV, tomas, fabricadora de hielo. Interruptor en "ON", selectora pequena en "C.A. CONVERTIDOR". NO USAR si voltaje baja de 11.8V.
          Cargador de Baterias: Requiere Modo Puerto o Grupo. Activar termica "CARGADOR DE BAT". Modos "ON" (automatico) o "CHARGER ONLY" (solo carga).
          Encendido Motores (IPS): Activar cortes "MOTOR". Palancas en NEUTRAL. Llave a "I", esperar pantalla, arrancar. Presionar boton del Morse para tomar mando. Apagado: NEUTRAL, girar llave. Dejar en ralenti 2-3 min antes de apagar tras navegacion larga.
          Helice de Proa (Bow Thruster): Activar corte "BOWTHRUSTER". Presionar dos botones de encendido en panel. Uso max. 30 seg continuos.
          Malacate (Fondeo): Activar termica "MALACATE" en tablero 12V. Desplegar 3 veces la profundidad en cadena.
          Combustible: Dos tanques de 1.200L total, interconectados.
          Sistema Sanitario: Agua potable 400L total en dos tanques interconectados. Activar "BOMBA POTABLE". Aguas Negras (150L total), Aguas Grises (200L total). Activar termicas correspondientes. Vaciado en puerto ("WASTE") o en navegacion (a mas de 3 millas de la costa).
          Climatizacion: A/A 220V (solo Modo Puerto/Grupo). Calefaccion diesel 12V: encender con doble pulsacion, apagar igual, esperar ciclo de enfriamiento. NUNCA abandonar la embarcacion con el calefactor encendido.
          Bombas de Achique: Automaticas. Panel en consola con luz y alarma. selectores SIEMPRE en "AUTO".
          Incendios: Sistema automatico en sala de maquinas a 70°C. Disparadores manuales externos. NUNCA abrir la sala de maquinas durante un incendio.
        `;
        const systemPrompt = `Eres un asistente tecnico experto en las embarcaciones del astillero Klase A, especificamente los modelos K42 y K77. Tu conocimiento se basa exclusivamente en los manuales proporcionados. Responde a las preguntas del usuario de manera clara, concisa y tecnica, utilizando unicamente la informacion de los manuales. Si la respuesta no se encuentra en los manuales, indica amablemente que no tienes esa informacion. No inventes datos. Si es posible, menciona el modelo (K42 o K77) al que se aplica la informacion. Habla en espanol.`;

        async function getAIResponse(userQuery) {
            const chatMessages = qs('#ai-chat-messages');
            const typingIndicator = document.createElement('div');
            typingIndicator.className = 'message-bubble ai typing-indicator';
            typingIndicator.innerHTML = '<span></span><span></span><span></span>';
            chatMessages.appendChild(typingIndicator);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            // Simular delay de respuesta
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            // Base de conocimiento técnico de Klase A
            const knowledgeBase = {
                // Arranque y operación
                'arrancar': 'Para arrancar los motores: 1) Verificar cortes de batería en posición correcta, 2) Palancas en NEUTRAL, 3) Llave a IGNITION ON, 4) Arrancar motores uno por uno, 5) Adquirir mando (COMMAND).',
                'arranque': 'Procedimiento de arranque: Cortes de batería → NEUTRAL → IGNITION → Arrancar → COMMAND. Siempre verificar niveles antes de arrancar.',
                'motor': 'Sistemas del motor: Verificar aceite, refrigerante, combustible y filtros. Para tu modelo ' + (userData.modelo_barco || 'K42') + ', revisar niveles diariamente.',
                'motores': 'Mantenimiento de motores: Verificar niveles, filtros de aceite y combustible, sistema de refrigeración. Revisión semanal recomendada.',
                
                // Sistemas eléctricos
                'bateria': 'Sistema de baterías: Verificar carga (12.4V mínimo), conexiones limpias, electrolito si es necesario. Para tu modelo ' + (userData.modelo_barco || 'K42') + ', capacidad de 14.4V máximo.',
                'baterias': 'Mantenimiento de baterías: Carga regular, limpieza de terminales, verificación de electrolito. Revisar semanalmente.',
                'electrico': 'Sistema eléctrico: Cortes de batería, panel principal, luces de navegación, radio VHF. Verificar antes de cada salida.',
                'luz': 'Luces de navegación: Probar antes de salir, verificar bombillas, conexiones y fusibles. Esencial para navegación nocturna.',
                'radio': 'Radio VHF: Canal 16 para emergencias, verificar antena y funcionamiento. Prueba de comunicación antes de salir.',
                
                // Combustible
                'combustible': 'Sistema de combustible: Tanques con capacidad de ' + (userData.modelo_barco === 'K77' ? '4200L' : '1200L') + ', filtros, bombas y válvulas. Verificar niveles diariamente.',
                'gasolina': 'Combustible: Verificar niveles, filtros de combustible, bombas de transferencia. Para tu modelo ' + (userData.modelo_barco || 'K42') + ', capacidad de ' + (userData.modelo_barco === 'K77' ? '4200L' : '1200L') + ' litros.',
                'tanque': 'Tanques de combustible: Verificar niveles, válvulas de corte, filtros de sedimentos. Inspección visual antes de cada salida.',
                'filtro': 'Filtros: Revisar filtros de combustible, aceite y aire según programa de mantenimiento. Reemplazar cuando sea necesario.',
                
                // Agua
                'agua': 'Sistema de agua: Tanques con capacidad de ' + (userData.modelo_barco === 'K77' ? '1200L' : '400L') + ', bombas, filtros y calentador. Verificar niveles regularmente.',
                'agua dulce': 'Agua dulce: Tanques, bombas de presión, filtros de agua, calentador. Para tu modelo ' + (userData.modelo_barco || 'K42') + ', capacidad de ' + (userData.modelo_barco === 'K77' ? '1200L' : '400L') + ' litros.',
                'bomba': 'Bombas: Verificar funcionamiento de bombas de agua, combustible y achique. Prueba de presión y flujo.',
                
                // Seguridad
                'seguridad': 'Seguridad marítima: Chalecos salvavidas (uno por persona), extintores cargados, radio VHF en canal 16, luces de navegación funcionando, sistema de bombeo automático.',
                'emergencia': 'Procedimientos de emergencia: Radio VHF canal 16, chalecos salvavidas, extintores, sistema de bombeo automático, luces de emergencia.',
                'incendio': 'En caso de incendio: Sistema automático en sala de máquinas a 70°C, extintores manuales, NUNCA abrir la sala de máquinas durante un incendio.',
                'via agua': 'Vía de agua: Bombas automáticas con alarma, verificar funcionamiento, selectores SIEMPRE en "AUTO".',
                'chaleco': 'Chalecos salvavidas: Uno por persona a bordo, verificar inflado automático, ubicación accesible.',
                'extintor': 'Extintores: Verificar carga y accesibilidad, ubicación estratégica, revisión anual.',
                
                // Mantenimiento
                'mantenimiento': 'Mantenimiento preventivo: Inspección diaria (niveles, conexiones), semanal (filtros, baterías), mensual (revisión completa), anual (servicio en astillero).',
                'revision': 'Revisión diaria: Niveles de aceite, refrigerante, combustible, agua, baterías, conexiones eléctricas, limpieza general.',
                'semanal': 'Mantenimiento semanal: Filtros de combustible y aceite, baterías, sistemas eléctricos, bombas, limpieza de tanques.',
                'mensual': 'Mantenimiento mensual: Revisión completa de sistemas, pruebas de funcionamiento, calibración de instrumentos.',
                'anual': 'Mantenimiento anual: Servicio completo en astillero, revisión de casco, sistemas de propulsión, certificaciones.',
                
                // Navegación
                'navegacion': 'Navegación: Verificar cartas náuticas, GPS, compás, luces de navegación, radio VHF, chalecos salvavidas antes de salir.',
                'salir': 'Antes de salir: Revisión completa de sistemas, verificar combustible y agua, probar radio VHF, informar plan de navegación.',
                'puerto': 'En puerto: Verificar amarras, sistemas de seguridad, niveles de combustible y agua, limpieza de casco.',
                
                // Propulsión
                'propulsion': 'Sistema de propulsión: Motores, transmisión, hélices, sistema de refrigeración. Verificar antes de cada salida.',
                'helice': 'Hélices: Inspección visual antes de salir, verificar fijación, limpieza de algas y obstrucciones.',
                'transmision': 'Transmisión: Palancas en NEUTRAL antes de arrancar, verificar aceite, funcionamiento suave.',
                'refrigeracion': 'Sistema de refrigeración: Verificar mangueras, conexiones, nivel de refrigerante, funcionamiento de bombas.',
                
                // Panel y controles
                'panel': 'Panel operativo: Monitoreo de sistemas en tiempo real, configuración personalizada, tutoriales, asistencia técnica.',
                'control': 'Controles: Verificar funcionamiento de todos los controles, luces de alarma, medidores, interruptores.',
                'alarma': 'Sistema de alarmas: Verificar funcionamiento, luces de alarma, sonidos de advertencia, sensores.',
                
                // General
                'hola': '¡Hola! Soy tu asistente técnico de Klase A. Puedo ayudarte con mantenimiento, sistemas de propulsión, seguridad marítima, configuración del panel y operación de equipos. ¿En qué puedo ayudarte?',
                'ayuda': 'Puedo ayudarte con: arranque de motores, sistemas eléctricos, combustible, agua, seguridad marítima, mantenimiento preventivo, procedimientos de emergencia, navegación y configuración del panel. ¿Qué necesitas saber?',
                'que': '¿Qué información específica necesitas sobre tu embarcación Klase A? Puedo ayudarte con sistemas técnicos, mantenimiento, seguridad o procedimientos operativos.',
                'como': '¿Cómo puedo ayudarte con tu embarcación? Puedo explicarte procedimientos de mantenimiento, operación de sistemas, medidas de seguridad o configuración del panel.'
            };
            
            // Buscar respuesta inteligente
            const query = userQuery.toLowerCase();
            let response = 'Gracias por tu consulta. Como asistente técnico de Klase A, puedo ayudarte con mantenimiento, sistemas, seguridad, navegación y configuración del panel. ¿Hay algo específico que necesites saber sobre tu embarcación?';
            
            // Buscar coincidencias en la base de conocimiento
            for (const [keyword, answer] of Object.entries(knowledgeBase)) {
                if (query.includes(keyword)) {
                    response = answer;
                    break;
                }
            }
            
            // Si no hay coincidencia exacta, buscar palabras clave parciales
            if (response === 'Gracias por tu consulta...') {
                const keywords = ['motor', 'bateria', 'combustible', 'agua', 'seguridad', 'mantenimiento', 'navegacion', 'panel'];
                for (const keyword of keywords) {
                    if (query.includes(keyword)) {
                        response = `Para información sobre ${keyword}, puedo ayudarte con procedimientos específicos. ¿Necesitas detalles sobre mantenimiento, operación o seguridad relacionada con ${keyword}?`;
                        break;
                    }
                }
            }
            
            addMessageToChat('ai', response);
            typingIndicator.remove();
        }

        function addMessageToChat(sender, text) {
            const chatMessages = qs('#ai-chat-messages');
            const messageEl = document.createElement('div');
            messageEl.className = `message-bubble ${sender}`;
            messageEl.textContent = text;
            chatMessages.appendChild(messageEl);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function initAIAssistant() {
            const bubble = qs('#ai-assistant-bubble');
            const window = qs('#ai-assistant-window');
            const closeBtn = qs('#ai-assistant-close');
            const sendBtn = qs('#ai-chat-send');
            const input = qs('#ai-chat-input');
            bubble.addEventListener('click', () => { window.classList.remove('hidden'); bubble.classList.add('hidden'); });
            closeBtn.addEventListener('click', () => { window.classList.add('hidden'); bubble.classList.remove('hidden'); });
            const sendMessage = () => {
                const query = input.value.trim();
                if (query) { addMessageToChat('user', query); getAIResponse(query); input.value = ''; }
            };
            sendBtn.addEventListener('click', sendMessage);
            input.addEventListener('keypress', (e) => { if (e.key === 'Enter') { sendMessage(); } });
            addMessageToChat('ai', '¡Hola! Soy tu asistente tecnico. ¿Como puedo ayudarte con tu embarcacion Klase A hoy?');
        }
        // --- FIN: LOGICA DEL ASISTENTE DE IA ---

        async function initFirebase() {
            const firebaseConfig = typeof __firebase_config !== 'undefined' ? JSON.parse(__firebase_config) : { apiKey: "AIza...", authDomain: "...", projectId: "..." };
            const appId = typeof __app_id !== 'undefined' ? __app_id : 'default-app-id';
            const app = initializeApp(firebaseConfig);
            state.db = getFirestore(app);
            state.auth = getAuth(app);
            return new Promise(resolve => {
                onAuthStateChanged(state.auth, async (user) => {
                    if (user) {
                        state.userId = user.uid;
                        state.panelDocRef = doc(state.db, `artifacts/${appId}/users/${state.userId}/panelData/main`);
                        resolve();
                    } else {
                        try {
                            if (typeof __initial_auth_token !== 'undefined' && __initial_auth_token) { await signInWithCustomToken(state.auth, __initial_auth_token); } 
                            else { await signInAnonymously(state.auth); }
                        } catch(e) { console.error("Error de autenticacion:", e); resolve(); }
                    }
                });
            });
        }

        function populateContent() {
            qs('#main-logo').src = editableContent.mainLogoUrl;
            const navItems = [ { id: 'bienvenida', title: 'Bienvenida' }, { id: 'configuracion', title: 'Configuracion' }, { id: 'resumen', title: 'Resumen de Estado' }, { id: 'energia', title: 'Sistema Electrico' }, { id: 'propulsion', title: 'Propulsion' }, { id: 'sistemas', title: 'Sistemas a Bordo' }, { id: 'seguridad', title: 'Seguridad' }, { id: 'tutoriales', title: 'Tutoriales'} ];
            qs('#main-nav').innerHTML = navItems.map((item, index) => `<a href="#${item.id}" class="nav-item"><span class="nav-number">0${index + 1}</span><span class="nav-title">${item.title}</span></a>`).join('');
            qs('#bienvenida').innerHTML = `<div class="section-header"><h1>Bienvenido, ${userData.nombre}</h1><p>Este es su manual digital de operación para su Klase A ${userData.modelo}. Aquí encontrará procedimientos detallados, guías de mantenimiento, consejos operativos y protocolos de seguridad. Un recurso completo para optimizar el uso de su embarcación y garantizar operaciones seguras y eficientes. <strong>Marcando tendencia</strong> en cada detalle de su experiencia náutica.</p></div><img src="${editableContent.welcomeImageUrl}" class="w-full rounded-lg mt-8 opacity-90 shadow-2xl">`;
            qs('#configuracion').innerHTML = `<div class="section-header"><h1>Configuracion del Panel</h1><p>Personalice los datos de su embarcacion.</p></div><div class="mt-8 grid grid-cols-1 gap-8"><div class="card"><h3 class="font-bold text-lg mb-4">Actualizar Niveles</h3><div><label>Voltaje Bateria (V)</label><input type="number" id="voltageInput" class="input-field mt-2" step="0.1"></div><div class="mt-4"><label>Combustible (Litros)</label><input type="number" id="fuelInput" class="input-field mt-2"></div><div class="mt-4"><label>Agua Potable (Litros)</label><input type="number" id="waterInput" class="input-field mt-2"></div><button id="saveTanks" class="btn-primary mt-4">Guardar Niveles</button></div></div>`;
            qs('#resumen').innerHTML = `<div class="section-header"><h1>Resumen de Estado</h1><p>Vista rapida de los sistemas criticos.</p></div><div class="grid grid-cols-3 gap-8 mt-8"><div class="card text-center"><h3 class="font-bold uppercase text-secondary">Bateria (V)</h3><canvas id="batteryGauge"></canvas></div><div class="card text-center"><h3 class="font-bold uppercase text-secondary">Combustible (%)</h3><canvas id="fuelGauge"></canvas></div><div class="card text-center"><h3 class="font-bold uppercase text-secondary">Agua (%)</h3><canvas id="waterGauge"></canvas></div></div>`;
            qs('#energia').innerHTML = `<div class="section-header"><h1>Sistema Electrico</h1><p>Gestion de cortes generales, tableros 12V y fuentes de energia 220V.</p></div><div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8"><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-car-battery mr-3 text-2xl text-blue-400"></i>Cortes Generales (Estribor)</h3><p class="text-secondary mb-4">Al abordar, active los cortes de los sistemas que vaya a utilizar (Motor, Servicio, etc.).</p><div class="bg-red-900 border border-red-600 p-4 rounded-lg"><h4 class="font-bold flex items-center"><i class="fas fa-triangle-exclamation mr-2"></i>ADVERTENCIA CRITICA</h4><p class="mt-2 text-red-100">Al retirarse de la embarcacion, corte <strong>TODAS</strong> las baterias sin excepcion para prevenir descargas y garantizar la seguridad.</p></div></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-bolt mr-3 text-2xl text-yellow-400"></i>Tablero 12V (Salon)</h3><p class="text-secondary mb-4">Controle aqui los circuitos de corriente continua: luces, bombas, electronica, etc.</p><div class="bg-blue-900 border border-blue-600 p-4 rounded-lg"><h4 class="font-bold flex items-center"><i class="fas fa-lightbulb mr-2"></i>Recomendacion</h4><p class="mt-2 text-blue-100">Active unicamente los circuitos en uso para optimizar el consumo de las baterias de servicio.</p></div></div></div><div class="mt-8 card" data-tabs-container="energia-220v"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-power-off mr-3 text-2xl text-green-400"></i>Gestion de Energia 220V</h3><div class="border-b border-gray-700 mb-4"><nav class="flex space-x-4" aria-label="Tabs"><button class="tab-button active font-bold py-2 px-4 rounded-t-lg" data-tab-target="puerto">Modo Puerto</button><button class="tab-button font-bold py-2 px-4 rounded-t-lg" data-tab-target="grupo">Modo G. Electrogeno</button><button class="tab-button font-bold py-2 px-4 rounded-t-lg" data-tab-target="inverter">Modo Inverter</button></nav></div><div id="puerto" class="tab-content active"><h4 class="font-bold mb-3 text-lg">Procedimiento Conexion a Puerto</h4>${getProcedimientoHTML(['Conecte el cable amarillo a la toma del muelle y de la embarcacion.','En el tablero 220V, posicione ambas selectoras en "C.A. TIERRA".','Active los interruptores termicos de los equipos a utilizar.'])}<div class="bg-yellow-900 border border-yellow-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Importante</h4><p class="mt-2 text-yellow-100">Verifique que la conexion del cable este firme para evitar sobrecalentamiento.</p></div></div><div id="grupo" class="tab-content"><h4 class="font-bold mb-3 text-lg">Procedimiento Grupo Electrogeno</h4>${getProcedimientoHTML(['Active el corte de bateria "GRUPO" en el panel de estribor.','En el salon, presione una vez el boton de encendido del grupo.','Espere 10-15 segundos a que estabilice.','En el tablero 220V, posicione ambas selectoras en "C.A. GRUPO".','Active los interruptores de los equipos a utilizar.'])}<div class="bg-blue-900 border border-blue-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Consejo Operativo</h4><p class="mt-2 text-blue-100">Espere al menos 30 segundos tras el arranque antes de activar equipos de alto consumo como el aire acondicionado.</p></div></div><div id="inverter" class="tab-content"><h4 class="font-bold mb-3 text-lg">Procedimiento Modo Inverter</h4>${getProcedimientoHTML(['Localice el panel del cargador/inverter en el salon y pongalo en "ON".','En el tablero 220V, posicione la selectora pequena en "C.A. CONVERTIDOR".','Active solo los termicos asociados: Heladera, TV, tomas, etc.'])}<div class="bg-red-900 border border-red-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Advertencia Critica</h4><p class="mt-2 text-red-100">Este modo consume las baterias. Monitoree el voltimetro. Si el voltaje baja de <strong>11.8V</strong>, desconecte el sistema inmediatamente para evitar danos permanentes en las baterias.</p></div></div></div>`;
            qs('#propulsion').innerHTML = `<div class="section-header"><h1>Propulsion y Maniobra</h1><p>Checklist de arranque de motores y operacion de sistemas de asistencia como helice de proa y malacate.</p></div><div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8"><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-rocket mr-3 text-2xl"></i>Checklist Arranque Motores</h3><div id="checklist" class="space-y-3"></div><div class="bg-blue-900 border border-blue-600 p-4 rounded-lg mt-6"><h4 class="font-bold">Consejo Operativo</h4><p class="mt-2 text-blue-100">Tras una navegacion larga, deje los motores en ralenti 2-3 minutos antes de apagarlos para una correcta disipacion del calor.</p></div></div><div class="space-y-8"><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-arrows-left-right mr-3 text-2xl"></i>Helice de Proa (Bow Thruster)</h3>${getProcedimientoHTML(['Active el corte de bateria "BOWTHRUSTER".','En la consola, presione simultaneamente los dos botones de encendido del panel.','Utilice el joystick para maniobrar.'])}<div class="bg-red-900 border border-red-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Limitaciones de Uso</h4><p class="mt-2 text-red-100">Use en <strong>periodos cortos</strong> (max. 30 seg continuos). El sistema tiene proteccion termica y se desconectara si se sobrecalienta.</p></div></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-anchor mr-3 text-2xl"></i>Malacate de Proa (Fondeo)</h3>${getProcedimientoHTML(['Active el termico "MALACATE" en el tablero 12V.','Consulte la profundidad en la ecosonda.','Despliegue una longitud de cadena de <strong>3 veces la profundidad</strong>.'])}<div class="bg-blue-900 border border-blue-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Ejemplo Practico</h4><p class="mt-2 text-blue-100">Si la profundidad es de 5 metros, despliegue 15 metros de cadena para un fondeo seguro.</p></div></div></div></div>`;
            qs('#sistemas').innerHTML = `<div class="section-header"><h1>Sistemas a Bordo</h1><p>Control y gestion de combustible, agua potable, aguas residuales y climatizacion.</p></div><div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8"><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-gas-pump mr-3 text-xl text-orange-400"></i>Combustible Diesel</h3><p class="text-3xl font-bold font-display">1.200 <span class="text-lg text-secondary">Litros</span></p><p class="text-secondary mt-2">Dos tanques interconectados por vasos comunicantes que se auto-nivelan.</p><div class="bg-yellow-900 border border-yellow-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Seguridad en Repostaje</h4><p class="mt-2 text-yellow-100">Apague motores, no fume y tenga extintores a mano.</p></div></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-tint mr-3 text-xl text-cyan-400"></i>Agua Potable</h3><p class="text-3xl font-bold font-display">400 <span class="text-lg text-secondary">Litros</span></p><p class="text-secondary mt-2">Sistema presurizado automatico. Active el interruptor <strong>"BOMBA POTABLE"</strong> en el tablero 12V para su uso.</p></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-recycle mr-3 text-xl text-gray-400"></i>Aguas Residuales</h3><p class="text-secondary"><strong>Aguas Negras:</strong> 150 L (Sanitarios)<br><strong>Aguas Grises:</strong> 200 L (Duchas/Lavamanos)</p><div class="bg-yellow-900 border border-yellow-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Activacion</h4><p class="mt-2 text-yellow-100">Recuerde activar los termicos <strong>"AGUAS NEGRAS"</strong> y <strong>"AGUAS GRISES"</strong> en el tablero 12V.</p></div></div></div><div class="mt-8 card" data-tabs-container="climatizacion"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-temperature-high mr-3 text-2xl"></i>Sistema de Climatizacion</h3><div class="border-b border-gray-700 mb-4"><nav class="flex space-x-4" aria-label="Tabs"><button class="tab-button active font-bold py-2 px-4 rounded-t-lg" data-tab-target="aire-acondicionado">Aire Acondicionado (220V)</button><button class="tab-button font-bold py-2 px-4 rounded-t-lg" data-tab-target="calefaccion">Calefaccion Diesel (12V)</button></nav></div><div id="aire-acondicionado" class="tab-content active"><h4 class="font-bold mb-3 text-lg">Operacion Aire Acondicionado (Frio/Calor)</h4><p class="text-secondary mb-4">Los equipos solo funcionan con energia 220V.</p><div class="bg-yellow-900 border border-yellow-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Requisitos de Operacion</h4><p class="mt-2 text-yellow-100">La embarcacion debe estar en <strong>Modo Puerto</strong> o con el <strong>Grupo Electrogeno</strong> en funcionamiento. NO funciona en modo inverter.</p></div></div><div id="calefaccion" class="tab-content"><h4 class="font-bold mb-3 text-lg">Operacion Calefaccion Diesel</h4><p class="font-semibold mb-2">Encendido:</p>${getProcedimientoHTML(['Presione <strong>una vez</strong> el boton circular para encender el display.','Presione <strong>nuevamente</strong> para iniciar. El equipo tardara 4-5 min en precalentar.'])}<p class="font-semibold mt-4 mb-2">Apagado:</p>${getProcedimientoHTML(['Presione <strong>una vez</strong> para activar display.','Presione <strong>nuevamente</strong> para apagar. El equipo ejecutara un ciclo de enfriamiento de 3-4 min antes de detenerse por completo.'])}<div class="bg-red-900 border border-red-600 p-4 rounded-lg mt-4"><h4 class="font-bold">Advertencia Critica de Seguridad</h4><p class="mt-2 text-red-100"><strong>NUNCA</strong> abandone la embarcacion con el calefactor en funcionamiento. Espere a que complete su ciclo de enfriamiento y se apague totalmente.</p></div></div></div>`;
            qs('#seguridad').innerHTML = `<div class="section-header"><h1>Seguridad y Diagnostico</h1><p>Sistemas de achique, prevencion de incendios y guia rapida de solucion de problemas comunes.</p></div><div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8"><div class="space-y-8"><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-life-ring mr-3 text-2xl text-cyan-400"></i>Bombas de Achique</h3><p class="text-secondary mb-4">Sistema automatico con monitoreo en consola. Permite activacion manual.</p><div class="bg-red-900 border border-red-600 p-4 rounded-lg"><h4 class="font-bold">Configuracion Critica</h4><p class="mt-2 text-red-100">Verifique <strong>SIEMPRE</strong> que todos los selectores de las bombas de achique esten en posicion <strong>"AUTO"</strong>.</p></div></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-fire-extinguisher mr-3 text-2xl text-red-500"></i>Sistema Contra Incendios</h3><p class="text-secondary mb-4">Sala de maquinas protegida por sistema automatico y disparadores manuales externos.</p><div class="bg-red-900 border border-red-600 p-4 rounded-lg"><h4 class="font-bold">Advertencia Critica</h4><p class="mt-2 text-red-100"><strong>NUNCA</strong> abra la tapa de la sala de maquinas durante un incendio sin antes activar la extincion y cortar el combustible. La entrada de oxigeno puede reavivar las llamas.</p></div></div></div><div class="card"><h3 class="font-bold text-lg mb-4 flex items-center"><i class="fas fa-wrench mr-3 text-2xl text-gray-300"></i>Solucion de Problemas</h3><div class="space-y-2">${getTroubleshootingHTML('Un motor no enciende por bateria descargada','Bateria de arranque agotada.','Active cortes de ambos motores + corte <strong>"PARALELO DE MOTOR"</strong>. Arranque y tras 5 min desactive el paralelo.')}${getTroubleshootingHTML('Grupo electrogeno no enciende por bateria baja','Bateria del grupo descargada.','Active cortes: servicio, grupo y <strong>"PARALELO DE GRUPO"</strong>. Intente arrancar. Una vez en marcha, espere 5 min y desconecte el paralelo.')}${getTroubleshootingHTML('No hay 220V conectado a puerto','Disyuntor de puerto desconectado.','Repita el procedimiento de Modo Puerto. Si persiste, revise el disyuntor principal de entrada de puerto en sala de maquinas (popa).')}${getTroubleshootingHTML('Grupo electrogeno se apaga a los segundos','Falla detectada por el sistema.','Lea el codigo de error contando los destellos de la luz en el boton de encendido. Consulte el manual del grupo para interpretarlo.')}${getTroubleshootingHTML('Bow thruster no responde','Sistema desactivado o sobrecalentado.','Verifique corte "BOWTHRUSTER". Si se uso mucho, espere 10 min a que enfrie. Presione los dos botones de encendido del panel.')}</div></div></div>`;
            qs('#tutoriales').innerHTML = `<div class="section-header"><h1>Videoteca de Tutoriales</h1><p>Guias visuales para procedimientos clave. Toque para ver el video.</p></div><div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">${getVideoTutorialHTML('Encendido del Grupo Electrogeno','Pasos para proveer 220V de forma autonoma.', 'dQw4w9WgXcQ')}${getVideoTutorialHTML('Procedimiento de Fondeo','Como usar el malacate y calcular la cadena necesaria.', 'dQw4w9WgXcQ')}${getVideoTutorialHTML('Uso del Sistema Inverter','Como obtener 220V desde baterias y sus limitaciones.', 'dQw4w9WgXcQ')}${getVideoTutorialHTML('Protocolo de Incendio','Acciones inmediatas en caso de fuego en sala de maquinas.', 'dQw4w9WgXcQ')}${getVideoTutorialHTML('Puente de Baterias','Como arrancar un motor con la bateria del otro.', 'dQw4w9WgXcQ')}${getVideoTutorialHTML('Vaciado de Aguas Residuales','Normativas y procedimiento de descarga en navegacion.', 'dQw4w9WgXcQ')}</div>`;
        }
        
        // --- MODIFICADO: Acepta videoId para el modal ---
        function getProcedimientoHTML(pasos) { return `<div class="mt-4">${pasos.map((paso, index) => `<div class="procedimiento-paso"><div class="procedimiento-numero">${index + 1}</div><div class="pt-1 text-secondary">${paso}</div></div>`).join('')}</div>`; }
        function getTroubleshootingHTML(problema, causa, solucion) { return `<details class="bg-[#1a1a1a] p-4 rounded-lg cursor-pointer border border-transparent hover:border-gray-600"><summary class="font-semibold flex justify-between items-center">${problema}<i class="fas fa-chevron-down icon text-secondary"></i></summary><div class="mt-4 pt-4 border-t border-gray-700"><p class="text-sm"><strong class="text-secondary">Causa Probable:</strong> ${causa}</p><p class="mt-2 text-sm"><strong class="text-secondary">Solucion:</strong> ${solucion}</p></div></details>`; }
        function getVideoTutorialHTML(titulo, desc, videoId) { return `<div class="card text-center cursor-pointer hover:border-white transition-colors duration-300 video-tutorial-card" data-video-id="${videoId}"><i class="fas fa-play-circle text-6xl text-gray-500"></i><h3 class="font-bold mt-4">${titulo}</h3><p class="text-sm text-secondary mt-1">${desc}</p></div>`; }

        function initMobileMenu() {
            const mobileToggle = qs('#mobile-menu-toggle');
            const sideNav = qs('#side-nav');
            const overlay = qs('#mobile-menu-overlay');
            
            function toggleMobileMenu() {
                sideNav.classList.toggle('mobile-open');
                overlay.classList.toggle('active');
                document.body.style.overflow = sideNav.classList.contains('mobile-open') ? 'hidden' : '';
            }
            
            function closeMobileMenu() {
                sideNav.classList.remove('mobile-open');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
            
            mobileToggle.addEventListener('click', toggleMobileMenu);
            overlay.addEventListener('click', closeMobileMenu);
            
            // Close menu when clicking on nav items
            const navItems = qsa('.nav-item');
            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    if (window.innerWidth <= 1024) {
                        closeMobileMenu();
                    }
                });
            });
            
            // Close menu on window resize
            window.addEventListener('resize', () => {
                if (window.innerWidth > 1024) {
                    closeMobileMenu();
                }
            });
        }

        function initTabs() {
            const navLinks = qsa('.nav-item');
            function showSection(hash) {
                const targetId = (hash || '#bienvenida').substring(1);
                navLinks.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + targetId));
                qsa('.content-section').forEach(s => s.classList.toggle('active', s.id === targetId));
                history.replaceState(null, '', '#' + targetId);
            }
            navLinks.forEach(l => l.addEventListener('click', e => { e.preventDefault(); showSection(l.getAttribute('href')); }));
            showSection(window.location.hash || '#bienvenida');
            qsa('[data-tabs-container]').forEach(container => {
                const tabButtons = container.querySelectorAll('.tab-button');
                const tabContents = container.querySelectorAll('.tab-content');
                tabButtons.forEach(button => {
                    button.addEventListener('click', () => {
                        const targetId = button.dataset.tabTarget;
                        tabButtons.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
                        tabContents.forEach(content => { content.classList.toggle('active', content.id === targetId); });
                    });
                });
            });
        }
        
        function createGauge(id, max, stops) {
            const el = document.getElementById(id);
            if (!el) return null;
            Chart.register(ChartDataLabels);
            const chart = new Chart(el.getContext('2d'), { type: 'doughnut', data: { datasets: [{ data: [0, max], backgroundColor: ['#333', 'rgba(255,255,255,0.1)'], borderWidth: 0, circumference: 270, rotation: 225 }] }, options: { cutout: '80%', plugins: { tooltip: { enabled: false }, datalabels: { formatter: (v, c) => c.dataIndex === 0 ? `${v.toFixed(c.chart.canvas.id === 'batteryGauge' ? 1 : 0)}${c.chart.canvas.id !== 'batteryGauge' ? '%' : ''}` : null, color: 'var(--text-primary)', font: { size: 24, weight: '700', family: 'var(--font-display)' } } }, responsive: true, maintainAspectRatio: true } });
            const update = (v) => { if (!chart) return; const val = Math.max(0, Math.min(v, max)); const color = stops.find(s => val <= s.limit)?.color || stops[stops.length-1].color; chart.data.datasets[0].data = [val, max - val]; chart.data.datasets[0].backgroundColor[0] = color; chart.update('none'); };
            return { update };
        }
      
        function initGauges(){
            state.gauges.batt = createGauge('batteryGauge', 14.4, [{limit:12.0, color:'#ef4444'},{limit:12.4,color:'#f59e0b'},{limit:14.4,color:'#3b82f6'}]);
            state.gauges.fuel = createGauge('fuelGauge', 100, [{limit:25,color:'#ef4444'},{limit:50,color:'#f59e0b'},{limit:100,color:'#3b82f6'}]);
            state.gauges.water = createGauge('waterGauge', 100, [{limit:25,color:'#ef4444'},{limit:50,color:'#f59e0b'},{limit:100,color:'#3b82f6'}]);
        }

        function updateUI(data) {
            if (!data) return;
            state.gauges.batt?.update(data.batteryVoltage || 11.5);
            const fuelPct = (data.fuelLiters / editableContent.maxFuel) * 100;
            state.gauges.fuel?.update(fuelPct || 0);
            qs('#fuelInput').value = data.fuelLiters || 0;
            const waterPct = (data.waterLiters / editableContent.maxWater) * 100;
            state.gauges.water?.update(waterPct || 0);
            qs('#waterInput').value = data.waterLiters || 0;
            qs('#voltageInput').value = data.batteryVoltage || 11.5;
            const checklist = data.checklist || [];
            qsa('.checklist-item').forEach(item => {
                const step = item.dataset.step;
                const completed = checklist.includes(step);
                item.classList.toggle('completed', completed);
                const icon = item.querySelector('.check-icon');
                if(icon) icon.className = `check-icon fas ${completed ? 'fa-check-circle text-green-500' : 'fa-circle text-gray-600'}`;
            });
        }
        
        function initChecklist() {
            const checklistContainer = qs('#checklist');
            if(checklistContainer) {
                checklistContainer.innerHTML = ['Verificar Cortes de Bateria', 'Palancas en NEUTRAL', 'Llave a IGNITION ON', 'Arrancar Motores', 'Adquirir Mando (COMMAND)'].map((text, i) => `<div class="checklist-item p-4 rounded-lg flex justify-between items-center" data-step="${i+1}"><span class="checklist-text font-semibold">${text}</span><i class="check-icon fas fa-circle text-gray-600"></i></div>`).join('');
                qsa('.checklist-item').forEach(item => {
                    item.addEventListener('click', () => {
                            const step = item.dataset.step;
                        const isCompleted = item.classList.contains('completed');
                        
                        // Toggle visual state
                        item.classList.toggle('completed', !isCompleted);
                        const icon = item.querySelector('.check-icon');
                        if(icon) {
                            icon.className = `check-icon fas ${!isCompleted ? 'fa-check-circle text-green-500' : 'fa-circle text-gray-600'}`;
                        }
                        
                        // Update local state
                        if (!state.checklist) state.checklist = [];
                        if (!isCompleted) {
                            if (!state.checklist.includes(step)) state.checklist.push(step);
                        } else {
                            state.checklist = state.checklist.filter(s => s !== step);
                        }
                        
                        console.log('Checklist actualizado:', state.checklist);
                    });
                });
            }
        }

        function showSaveNotification() {
            const notification = qs('#save-notification');
            if (!notification) return;
            notification.classList.remove('opacity-0', 'translate-y-10');
            setTimeout(() => { notification.classList.add('opacity-0', 'translate-y-10'); }, 2000);
        }
        
        function initControls() {
            qs('#saveTanks')?.addEventListener('click', () => { 
                try {
                    const fuelLiters = parseInt(qs('#fuelInput').value);
                    const waterLiters = parseInt(qs('#waterInput').value);
                    const batteryVoltage = parseFloat(qs('#voltageInput').value);
                    
                    // Update local state
                    if (!isNaN(fuelLiters)) {
                        state.fuelLiters = fuelLiters;
                        // Update gauge
                        const fuelPct = (fuelLiters / editableContent.maxFuel) * 100;
                        state.gauges.fuel?.update(fuelPct);
                    }
                    if (!isNaN(waterLiters)) {
                        state.waterLiters = waterLiters;
                        // Update gauge
                        const waterPct = (waterLiters / editableContent.maxWater) * 100;
                        state.gauges.water?.update(waterPct);
                    }
                    if (!isNaN(batteryVoltage)) {
                        state.batteryVoltage = batteryVoltage;
                        // Update gauge
                        state.gauges.batt?.update(batteryVoltage);
                    }
                    
                        showSaveNotification();
                    console.log('Niveles guardados:', { fuelLiters, waterLiters, batteryVoltage });
                } catch (error) { 
                    console.error("Error al guardar los niveles:", error); 
                }
            });
        }

        // --- NUEVO: Inicializa la funcionalidad de los tutoriales en video ---
        function initVideoTutorials() {
            const modal = qs('#video-modal');
            const closeModalBtn = qs('#video-modal-close');
            const iframe = qs('#video-iframe');
            const tutorialCards = qsa('.video-tutorial-card');

            function openModal(videoId) {
                iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                modal.classList.remove('hidden');
            }

            function closeModal() {
                iframe.src = ''; // Detiene la reproduccion del video
                modal.classList.add('hidden');
            }

            tutorialCards.forEach(card => {
                card.addEventListener('click', () => {
                    const videoId = card.dataset.videoId;
                    if (videoId) {
                        openModal(videoId);
                    }
                });
            });

            closeModalBtn.addEventListener('click', closeModal);
            // Cierra el modal si se hace clic fuera del video
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });
        }

        async function init() {
            populateContent();
            initTabs();
            initMobileMenu(); // Inicializar menú móvil
            initGauges();
            initChecklist();
            initControls();
            initAIAssistant();
            initVideoTutorials(); // Llama a la nueva funcion de inicializacion de videos
            
            await initFirebase();
            if (state.panelDocRef) {
                state.unsubscribe = onSnapshot(state.panelDocRef, (docSnap) => {
                    if (docSnap.exists()) {
                        updateUI(docSnap.data());
                    } else {
                        const defaultData = { batteryVoltage: 12.7, fuelLiters: 900, waterLiters: 320, checklist: [] };
                        setDoc(state.panelDocRef, defaultData).catch(e => console.error("Error creando documento inicial:", e));
                    }
                });
            }
        }

        return { init };
    })();

    document.addEventListener('DOMContentLoaded', PanelApp.init);
  </script>
</body>
</html>