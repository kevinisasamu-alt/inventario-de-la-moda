<?php

if (session_status() == PHP_SESSION_NONE) session_start(); ?>

<!-- Botón para abrir el sidebar -->
<button class="menu-btn" onclick="w3_open()">☰</button>

<!-- Sidebar -->
<div class="w3-sidebar w3-bar-block w3-card w3-animate-left" style="display:none; width:280px;" id="mySidebar">
 
  
  <!-- Header del sidebar -->
  <div class="w3-container w3-dark-grey w3-padding-16" style="position: relative;">
    <button class="w3-button w3-right w3-text-white w3-hover-red" onclick="w3_close()" style="position: absolute; top: 8px; right: 8px; padding: 4px 8px; font-size: 16px; border-radius: 50%;">
      <i class="fas fa-times"></i>
    </button>
    <h4 class="w3-center w3-text-white" style="margin-right: 30px;">Menú Principal</h4>
  </div>
  
  <a href="index.php" class="w3-bar-item w3-button w3-hover-blue">
    <i class="fas fa-home" style="margin-right:10px;"></i>Inicio
  </a>

  <?php if (isset($_SESSION['usuario'])): ?>
    <!-- Sección de Gestión Principal -->
    <div class="w3-container w3-padding-8" style="background: rgba(52, 152, 219, 0.1); margin: 10px; border-radius: 8px; border-left: 4px solid #3498db;">
      <h6 class="w3-text-white" style="margin: 0; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
        <i class="fas fa-cogs" style="margin-right: 8px;"></i>Gestión Principal
      </h6>
    </div>

    <a href="productos.php" class="w3-bar-item w3-button w3-hover-blue menu-item">
      <i class="fas fa-box" style="margin-right:12px;"></i>
      <span>Inventario de Productos</span>
      <i class="fas fa-chevron-right menu-arrow"></i>
    </a>

    <a href="registrouser.php" class="w3-bar-item w3-button w3-hover-blue menu-item">
      <i class="fas fa-user-plus" style="margin-right:12px;"></i>
      <span>Gestión de Usuarios</span>
      <i class="fas fa-chevron-right menu-arrow"></i>
    </a>

    <a href="despachos.php" class="w3-bar-item w3-button w3-hover-blue menu-item">
      <i class="bi bi-truck" style="margin-right:12px;"></i>
      <span>Despachar Productos</span>
      <i class="fas fa-chevron-right menu-arrow"></i>
    </a>

    <!-- Dropdown para Administración -->
    <div class="w3-dropdown-hover">
      <button class="w3-button w3-hover-blue w3-left-align dropdown-toggle menu-item" style="width:100%; text-align:left;">
        <i class="fas fa-tools" style="margin-right:12px;"></i>
        <span>Administración</span>
        <i class="fas fa-chevron-down dropdown-arrow"></i>
      </button>
      <div class="w3-dropdown-content w3-bar-block w3-card-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border: 2px solid #3498db;">
        <a href="registroprod.php" class="w3-bar-item w3-button w3-hover-blue">
          <i class="fas fa-plus-circle" style="margin-right: 8px;"></i>Registrar Productos
        </a>
      
        <a href="ver_productos.php" class="w3-bar-item w3-button w3-hover-blue">
          <i class="fas fa-search" style="margin-right: 8px;"></i>Consultar Inventario
        </a>
        <a href="usuarios.php" class="w3-bar-item w3-button w3-hover-blue">
          <i class="fas fa-users" style="margin-right: 8px;"></i>Gestionar Usuarios
        </a>
      </div>
    </div>
  <?php endif; ?>

  <!-- Separador visual -->
  <div class="w3-container w3-light-grey w3-padding-8">
    <h6 class="w3-center w3-text-dark-grey">Categorías de Productos</h6>
  </div>

  <!-- Menú de Accesorios -->
  <div class="w3-dropdown-hover">
    <button class="w3-button w3-hover-orange w3-left-align dropdown-toggle" style="width:100%; text-align:left;">
      <i class="fas fa-gem" style="margin-right:10px;"></i>Accesorios
      <i class="fas fa-chevron-down dropdown-arrow" style="margin-left:10px; transition: transform 0.3s ease;"></i>
    </button>
    <div class="w3-dropdown-content w3-bar-block w3-card-4" style="background-color: #fff3cd;">
      <a href="collares_ydijes.php" class="w3-bar-item w3-button w3-hover-orange">Collares y Dijes</a>
      <a href="pulseras.php" class="w3-bar-item w3-button w3-hover-orange">Pulseras</a>
      <a href="anillos.php" class="w3-bar-item w3-button w3-hover-orange">Anillos</a>
   </div>
  </div>

  <!-- Menú de Prendas -->
  <div class="w3-dropdown-hover">
    <button class="w3-button w3-hover-green w3-left-align dropdown-toggle" style="width:100%; text-align:left;">
      <i class="fas fa-tshirt" style="margin-right:10px;"></i>Prendas
      <i class="fas fa-chevron-down dropdown-arrow" style="margin-left:10px; transition: transform 0.3s ease;"></i>
    </button>
    <div class="w3-dropdown-content w3-bar-block w3-card-4" style="background-color: #d1ecf1;">
      <a href="superiores.php" class="w3-bar-item w3-button w3-hover-green">Superiores</a>
      <a href="inferiores.php" class="w3-bar-item w3-button w3-hover-green">Inferiores</a>

    </div>
  </div>

  <!-- Menú de Calzado -->
  <div class="w3-dropdown-hover">
    <button class="w3-button w3-hover-purple w3-left-align dropdown-toggle" style="width:100%; text-align:left;">
      <i class="fas fa-shoe-prints" style="margin-right:10px;"></i>Calzado
      <i class="fas fa-chevron-down dropdown-arrow" style="margin-left:10px; transition: transform 0.3s ease;"></i>
    </button>
    <div class="w3-dropdown-content w3-bar-block w3-card-4" style="background-color: #e2e3e5;">
      <a href="zapatos.php" class="w3-bar-item w3-button w3-hover-purple">Zapatos</a>
      <a href="sneakers.php" class="w3-bar-item w3-button w3-hover-purple">Sneakers</a>
      <a href="botas.php" class="w3-bar-item w3-button w3-hover-purple">Botas</a>
   
    </div>
  </div>

  <!-- Footer del sidebar -->
  <div class="w3-container w3-dark-grey w3-padding-16 w3-margin-top">
    <p class="w3-center w3-text-white w3-small">Sistema de Inventario</p>
  </div>
</div>

<!-- Overlay para cerrar el sidebar cuando se hace clic fuera -->
<div class="w3-overlay w3-animate-opacity" onclick="w3_close()" style="cursor:pointer" id="myOverlay"></div>

<script>
  function w3_open() {
    document.getElementById("mySidebar").style.display = "block";
    document.getElementById("myOverlay").style.display = "block";
    document.querySelector(".menu-btn").style.display = "none";
  }

  function w3_close() {
    document.getElementById("mySidebar").style.display = "none";
    document.getElementById("myOverlay").style.display = "none";
    document.querySelector(".menu-btn").style.display = "block";
  }

  // Cerrar sidebar con ESC
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
      w3_close();
    }
  });

  // Mejorar funcionalidad de dropdowns
  document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.w3-dropdown-hover');
    const sidebarHeader = document.querySelector('.w3-sidebar .w3-container.w3-dark-grey');
    
    dropdowns.forEach(dropdown => {
      const button = dropdown.querySelector('.dropdown-toggle');
      const content = dropdown.querySelector('.w3-dropdown-content');
      const arrow = dropdown.querySelector('.dropdown-arrow');
      const options = dropdown.querySelectorAll('.w3-dropdown-content .w3-button');
      
      // Añadir evento click para dispositivos móviles
      button.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Cerrar otros dropdowns abiertos
        dropdowns.forEach(other => {
          if (other !== dropdown) {
            other.classList.remove('active');
            const otherContent = other.querySelector('.w3-dropdown-content');
            const otherArrow = other.querySelector('.dropdown-arrow');
            const otherOptions = other.querySelectorAll('.w3-dropdown-content .w3-button');
            
            otherContent.style.display = 'none';
            otherArrow.style.transform = 'translateY(-50%) rotate(0deg)';
            
            // Resetear animaciones de otras opciones
            otherOptions.forEach(option => {
              option.style.transform = 'translateX(-20px)';
              option.style.opacity = '0';
            });
          }
        });
        
        // Toggle del dropdown actual
        const isActive = dropdown.classList.contains('active');
        
        if (isActive) {
          dropdown.classList.remove('active');
          content.style.display = 'none';
          arrow.style.transform = 'translateY(-50%) rotate(0deg)';
          
          // Resetear animaciones
          options.forEach(option => {
            option.style.transform = 'translateX(-20px)';
            option.style.opacity = '0';
          });
          
          // Header permanece visible
        } else {
          dropdown.classList.add('active');
          content.style.display = 'block';
          arrow.style.transform = 'translateY(-50%) rotate(180deg)';
          
          // Mostrar opciones sin animación
          options.forEach((option) => {
            option.style.transform = 'translateX(0)';
            option.style.opacity = '1';
          });
          
          // Header permanece visible para evitar parpadeo
        }
      });
      
      // Efectos hover para desktop deshabilitados para evitar parpadeo
      // Todas las animaciones de hover han sido removidas
    });
    
    // Cerrar dropdowns al hacer clic fuera
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.w3-dropdown-hover')) {
        dropdowns.forEach(dropdown => {
          dropdown.classList.remove('active');
          const content = dropdown.querySelector('.w3-dropdown-content');
          const arrow = dropdown.querySelector('.dropdown-arrow');
          const options = dropdown.querySelectorAll('.w3-dropdown-content .w3-button');
          
          content.style.display = 'none';
          arrow.style.transform = 'translateY(-50%) rotate(0deg)';
          
          // Resetear animaciones
          options.forEach(option => {
            option.style.transform = 'translateX(-20px)';
            option.style.opacity = '0';
          });
        });
        
        // Header permanece visible
      }
    });
  });
</script>

<style>
/* Estilos generales del sidebar */
.menu-btn {
  position: fixed;
  top: 20px;
  left: 20px;
  z-index: 1000;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 12px 18px;
  font-size: 18px;
  cursor: pointer;
  border-radius: 25px;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
  transition: all 0.3s ease;
  font-weight: 600;
}

.menu-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

/* Sidebar principal */
.w3-sidebar {
  z-index: 1001;
  background: linear-gradient(180deg, #2c3e50 0%, #34495e 50%, #2c3e50 100%);
  box-shadow: 5px 0 25px rgba(0,0,0,0.3);
  border-right: 3px solid #3498db;
}

/* Header del sidebar */
.w3-sidebar .w3-container.w3-dark-grey {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-bottom: 3px solid #3498db;
  position: relative;
  overflow: hidden;
  transition: all 0.3s ease;
}

/* Header permanece visible - animaciones removidas */
.w3-dropdown-hover:hover .w3-sidebar .w3-container.w3-dark-grey,
.w3-dropdown-hover.active .w3-sidebar .w3-container.w3-dark-grey {
  /* Animaciones removidas para evitar parpadeo */
}

.w3-sidebar .w3-container.w3-dark-grey::before {
  /* Animación shine removida para evitar parpadeo */
  display: none;
}

/* Animación shine completamente removida */
.w3-dropdown-hover:hover .w3-sidebar .w3-container.w3-dark-grey::before,
.w3-dropdown-hover.active .w3-sidebar .w3-container.w3-dark-grey::before {
  display: none;
}

/* Keyframe shine removido */
/* @keyframes shine {
  0% { left: -100%; }
  100% { left: 100%; }
} */

.w3-sidebar .w3-container.w3-dark-grey h4 {
  text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
  font-weight: 700;
  letter-spacing: 1px;
  transition: all 0.3s ease;
}

/* Texto del header permanece visible */
.w3-dropdown-hover:hover .w3-sidebar .w3-container.w3-dark-grey h4,
.w3-dropdown-hover.active .w3-sidebar .w3-container.w3-dark-grey h4 {
  /* Animaciones removidas */
}

/* Botones del sidebar */
.w3-sidebar .w3-button {
  background: transparent;
  color: #ecf0f1;
  border: none;
  padding: 15px 20px;
  margin: 2px 0;
  transition: all 0.3s ease;
  border-radius: 0;
  position: relative;
  overflow: hidden;
  font-weight: 500;
  letter-spacing: 0.5px;
}

/* Estilos para los elementos del menú principal */
.menu-item {
  background: linear-gradient(135deg, rgba(52, 73, 94, 0.8), rgba(44, 62, 80, 0.8));
  border: 1px solid rgba(52, 152, 219, 0.3);
  border-radius: 8px;
  margin: 8px 10px;
  padding: 16px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  position: relative;
  overflow: hidden;
}

.menu-item:hover {
  background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(41, 128, 185, 0.9));
  transform: translateX(8px);
  box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
  border-color: #3498db;
}

.menu-item span {
  flex-grow: 1;
  font-weight: 600;
  font-size: 0.95rem;
}

.menu-arrow {
  font-size: 12px;
  color: #bdc3c7;
  transition: all 0.3s ease;
  opacity: 0;
}

.menu-item:hover .menu-arrow {
  opacity: 1;
  color: white;
  transform: translateX(5px);
}

.w3-sidebar .w3-button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
  transition: left 0.5s;
}

.w3-sidebar .w3-button:hover::before {
  left: 100%;
}

.w3-sidebar .w3-button:hover {
  background: linear-gradient(90deg, rgba(52, 152, 219, 0.8), rgba(52, 152, 219, 0.6));
  color: white;
  transform: translateX(10px);
  box-shadow: inset 0 0 20px rgba(52, 152, 219, 0.3);
}

/* Separador de categorías */
.w3-sidebar .w3-container.w3-light-grey {
  background: linear-gradient(90deg, #34495e, #2c3e50);
  border: 1px solid #3498db;
  border-radius: 15px;
  margin: 15px 10px;
}

.w3-sidebar .w3-container.w3-light-grey h6 {
  color: #3498db;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

/* Dropdowns de categorías */
.w3-dropdown-hover .w3-button {
  background: linear-gradient(135deg, rgba(52, 73, 94, 0.9), rgba(44, 62, 80, 0.9));
  border: 1px solid #3498db;
  border-radius: 8px;
  margin: 5px 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.2);
  position: relative;
}

.w3-dropdown-hover .w3-button:hover {
  background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(41, 128, 185, 0.9));
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
}

/* Estilos específicos para el botón de administración */
.w3-dropdown-hover .dropdown-toggle.menu-item {
  background: linear-gradient(135deg, rgba(52, 73, 94, 0.8), rgba(44, 62, 80, 0.8)) !important;
  border: 1px solid rgba(52, 152, 219, 0.3) !important;
  border-radius: 8px !important;
  margin: 8px 10px !important;
  padding: 16px 20px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
  position: relative !important;
  overflow: hidden !important;
  transition: none !important;
}

.w3-dropdown-hover .dropdown-toggle.menu-item:hover {
  background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(41, 128, 185, 0.9)) !important;
  transform: none !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
  border-color: #3498db !important;
}

/* Evitar conflictos de hover en el dropdown de administración */
.w3-dropdown-hover:hover .dropdown-toggle.menu-item {
  background: linear-gradient(135deg, rgba(52, 152, 219, 0.9), rgba(41, 128, 185, 0.9)) !important;
  transform: none !important;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15) !important;
  border-color: #3498db !important;
}

/* Estilos específicos para el botón de calzado sin animaciones */
.w3-dropdown-hover .w3-button.w3-hover-purple {
  transition: none !important;
}

.w3-dropdown-hover .w3-button.w3-hover-purple:hover {
  transform: none !important;
}

/* Estilos para las flechas desplegables */
.dropdown-arrow {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #3498db;
  font-size: 14px;
  transition: all 0.3s ease;
  pointer-events: none;
}

.w3-dropdown-hover:hover .dropdown-arrow {
  /* Animación de rotación removida para evitar parpadeo */
  color: #ecf0f1;
}

/* Flecha específica para el botón de administración */
.dropdown-toggle.menu-item .dropdown-arrow {
  position: static !important;
  transform: none !important;
  margin-left: auto !important;
  pointer-events: none !important;
}

.w3-dropdown-hover:hover .dropdown-toggle.menu-item .dropdown-arrow {
  transform: rotate(180deg) !important;
  color: white !important;
}

/* Contenido de dropdowns */
.w3-dropdown-content {
  min-width: 200px;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 5px 25px rgba(0,0,0,0.3);
  border: 2px solid #3498db;
  /* Animaciones de entrada removidas */
  padding: 10px 0;
}

.w3-dropdown-hover:hover .w3-dropdown-content {
  /* Animaciones removidas */
}

.w3-dropdown-content .w3-button {
  background: rgba(255,255,255,0.95);
  color: #2c3e50;
  border: none;
  margin: 0;
  padding: 15px 25px;
  transition: all 0.3s ease;
  font-weight: 500;
  position: relative;
  overflow: hidden;
  display: block;
  width: 100%;
  text-align: left;
  border-radius: 0;
  border-bottom: 1px solid rgba(52, 152, 219, 0.1);
  /* Animaciones removidas para evitar parpadeo */
  transform: translateX(0);
  opacity: 1;
}

/* Animaciones escalonadas removidas */
/* .w3-dropdown-content .w3-button:nth-child(1) { animation-delay: 0.1s; }
.w3-dropdown-content .w3-button:nth-child(2) { animation-delay: 0.2s; }
.w3-dropdown-content .w3-button:nth-child(3) { animation-delay: 0.3s; }
.w3-dropdown-content .w3-button:nth-child(4) { animation-delay: 0.4s; }
.w3-dropdown-content .w3-button:nth-child(5) { animation-delay: 0.5s; } */

/* Animación slideInLeft removida */
/* @keyframes slideInLeft {
  from {
    transform: translateX(-20px);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
} */

/* Efecto de brillo en hover */
.w3-dropdown-content .w3-button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(52, 152, 219, 0.1), transparent);
  transition: left 0.5s;
}

.w3-dropdown-content .w3-button:hover::before {
  left: 100%;
}

/* Hover de cada opción */
.w3-dropdown-content .w3-button:hover {
  background: linear-gradient(90deg, #3498db, #2980b9);
  color: white;
  transform: translateX(8px) scale(1.02);
  box-shadow: inset 0 0 15px rgba(52, 152, 219, 0.3);
  border-left: 4px solid #e74c3c;
}

/* Última opción sin borde inferior */
.w3-dropdown-content .w3-button:last-child {
  border-bottom: none;
}

/* Efecto de separación entre opciones */
.w3-dropdown-content .w3-button + .w3-button {
  margin-top: 2px;
}

/* Indicador visual de hover */
.w3-dropdown-content .w3-button::after {
  content: '→';
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #bdc3c7;
  font-size: 16px;
  transition: all 0.3s ease;
  opacity: 0;
}

.w3-dropdown-content .w3-button:hover::after {
  opacity: 1;
  color: white;
  transform: translateY(-50%) translateX(5px);
}

/* Indicador visual de que es desplegable */
.dropdown-toggle::after {
  content: '';
  position: absolute;
  right: 45px;
  top: 50%;
  transform: translateY(-50%);
  width: 0;
  height: 0;
  border-left: 4px solid transparent;
  border-right: 4px solid transparent;
  border-top: 4px solid #3498db;
  transition: all 0.3s ease;
}

.w3-dropdown-hover:hover .dropdown-toggle::after {
  border-top-color: #ecf0f1;
  transform: translateY(-50%) rotate(180deg);
}

/* Colores específicos para cada categoría */
.w3-hover-orange:hover {
  background: linear-gradient(135deg, #e67e22, #d35400) !important;
  color: white !important;
  box-shadow: 0 4px 15px rgba(230, 126, 34, 0.4) !important;
}

.w3-hover-green:hover {
  background: linear-gradient(135deg, #27ae60, #229954) !important;
  color: white !important;
  box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4) !important;
}

.w3-hover-purple:hover {
  background: linear-gradient(135deg, #9b59b6, #8e44ad) !important;
  color: white !important;
  box-shadow: 0 4px 15px rgba(155, 89, 182, 0.4) !important;
}

.w3-hover-blue:hover {
  background: linear-gradient(135deg, #3498db, #2980b9) !important;
  color: white !important;
  box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4) !important;
}

/* Footer del sidebar */
.w3-sidebar .w3-container.w3-dark-grey:last-child {
  background: linear-gradient(135deg, #2c3e50, #34495e);
  border-top: 3px solid #3498db;
  border-radius: 0 0 0 10px;
}

.w3-sidebar .w3-container.w3-dark-grey:last-child p {
  color: #bdc3c7;
  font-style: italic;
  text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
}

/* Overlay */
.w3-overlay {
  background-color: rgba(0,0,0,0.6);
  backdrop-filter: blur(3px);
}

/* Iconos */
.w3-sidebar .fa {
  margin-right: 12px;
  width: 20px;
  text-align: center;
  font-size: 16px;
}

/* Responsive */
@media (max-width: 768px) {
  .w3-sidebar {
    width: 100% !important;
  }
  
  .menu-btn {
    top: 10px;
    left: 10px;
    padding: 10px 15px;
    font-size: 16px;
  }
}

/* Scrollbar personalizado */
.w3-sidebar::-webkit-scrollbar {
  width: 8px;
}

.w3-sidebar::-webkit-scrollbar-track {
  background: rgba(255,255,255,0.1);
  border-radius: 4px;
}

.w3-sidebar::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, #3498db, #2980b9);
  border-radius: 4px;
}

.w3-sidebar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, #2980b9, #3498db);
}
</style>