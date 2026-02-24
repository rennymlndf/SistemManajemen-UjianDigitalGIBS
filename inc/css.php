<link rel="icon" type="image/png" href="../assets/images/icon.png" />
<link href="../assets/bootstrap-5.3.6/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/fontawesome/css/all.min.css" rel="stylesheet">
<link href="../assets/adminkit/static/css/app.css" rel="stylesheet">
<link href="../assets/adminkit/static/css/adminlte-sidebar.css" rel="stylesheet">
<link href="../assets/datatables/datatables.css" rel="stylesheet">
<style>
  #toast-container {
    position: fixed !important;
    bottom: 1rem;
    right: 1rem;
    left: auto !important;
    z-index: 9999;
  }
  .fa-beat, .fa-bounce, .fa-fade, .fa-beat-fade, .fa-flip, .fa-pulse, .fa-shake, .fa-spin, .fa-spin-pulse
{
  animation-duration: 2s;
  animation-iteration-count: infinite;
}
.table-wrapper {
            overflow-x: auto; /* Enable horizontal scrolling */
            -webkit-overflow-scrolling: touch; /* Smooth scrolling for mobile */
        }
        table th, table td {
    text-align: left !important;
}
.blinking {
  animation: blink 1s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0; }
}
li.sidebar-item.submenu > a.sidebar-link {
  background: transparent !important;
  border-bottom: 1px solid rgba(0,0,0,0.05);
  color: #6c757d; /* Secondary text color */
}

li.sidebar-item.submenu > a.sidebar-link:hover {
    color: #e65100;
}
</style>
</style>
<!-- Google Fonts: Poppins for a modern, clean look -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* Modern GIBS Branding & Interactive Styles */
:root {
    --font-family-sans-serif: 'Poppins', sans-serif;
    --primary-color: #0d6efd;
    --secondary-color: #6c757d;
    --gibs-orange: #fd810d; /* Based on login pita */
    --gibs-blue: #1a4d80;
    --glass-bg: rgba(255, 255, 255, 0.85);
    --glass-border: 1px solid rgba(255, 255, 255, 0.18);
    --card-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    --hover-lift: translateY(-5px);
    --transition-fast: 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

body {
    font-family: var(--font-family-sans-serif);
    background: #f0f2f5 url('../assets/images/bglogin.webp') no-repeat center center fixed;
    background-size: cover;
}

/* Overlay for body content to ensure text readability over image */
body::before {
    content: "";
    position: fixed;
    top: 0; 
    left: 0;
    width: 100%; 
    height: 100%;
    background: rgba(244, 246, 249, 0.92); /* High opacity overlay */
    z-index: -1;
}

/* Glassmorphism Card Style */
.card {
    background: var(--glass-bg);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: var(--glass-border);
    border-radius: 20px;
    box-shadow: var(--card-shadow);
    transition: all var(--transition-fast);
}

.card:hover {
    transform: var(--hover-lift);
    box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.15);
}

.card-header {
    background-color: rgba(255,255,255,0.4);
    border-bottom: 1px solid rgba(0,0,0,0.03);
    padding: 1.5rem;
    border-radius: 20px 20px 0 0 !important;
}

.card-title {
    font-weight: 700;
    color: #333;
}


/* Modern Buttons */
.btn {
    border-radius: 50px;
    padding: 0.6rem 1.5rem;
    font-weight: 500;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    font-size: 0.85rem;
    box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11), 0 1px 3px rgba(0, 0, 0, 0.08);
    transition: all 0.3s;
}

.btn-primary {
    background-color: var(--gibs-blue);
    border-color: var(--gibs-blue);
}

.btn-primary:hover {
    background-color: #153d66;
    transform: translateY(-2px);
    box-shadow: 0 7px 14px rgba(50, 50, 93, 0.1), 0 3px 6px rgba(0, 0, 0, 0.08);
}

.btn-secondary {
    background-color: var(--gibs-orange);
    border-color: var(--gibs-orange);
    color: #fff;
}

.btn-secondary:hover {
    background-color: #e06b00;
    color: #fff;
    transform: translateY(-2px);
}

/* Footer Styling */
.footer {
    background: rgba(255, 255, 255, 0.9) !important;
    backdrop-filter: blur(10px);
    border-top: 1px solid rgba(0,0,0,0.05);
}

.footer-text {
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
}

/* Table Enhancements */
.table {
    border-collapse: separate;
    border-spacing: 0 8px; /* Gap between rows */
}

.table thead th {
    border-bottom: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.8rem;
    color: #8898aa;
    padding: 1rem;
}

.table tbody tr {
    background-color: #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    transition: transform 0.2s;
}

.table tbody tr:hover {
    transform: scale(1.01);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    z-index: 10;
    position: relative;
}

.table td {
    border: none;
    vertical-align: middle;
    padding: 1rem;
}

.table td:first-child {
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;
}

.table td:last-child {
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
}
</style>

