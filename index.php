<?php
session_start();
require_once './acciones/conexion.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Uñas - Estética</title>
  <meta
    name="description"
    content="Un emprendimiento dedicado a satisfacer la estetica de las chicas en sus uñas." />
  <meta name="keywords" content="" />

  <!-- Favicons -->
  <link href="" rel="icon" />
  <link href="" rel="apple-touch-icon" />

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
    rel="stylesheet" />

  <!-- Vendor CSS Files -->
  <link
    href="assets/vendor/bootstrap/css/bootstrap.min.css"
    rel="stylesheet" />
  <link
    href="assets/vendor/bootstrap-icons/bootstrap-icons.css"
    rel="stylesheet" />
  <link href="assets/vendor/aos/aos.css" rel="stylesheet" />
  <link
    href="assets/vendor/glightbox/css/glightbox.min.css"
    rel="stylesheet" />
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />
  <!-- Splide CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">

  <!-- Splide JS -->
  <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.css" />
  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

</head>

<body class="index-page">
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div
      class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">Nail studio</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="menu2">Inicio</a></li>
          <li><a href="#about">Acerca</a></li>
          <li><a href="#services">Servicios</a></li>
          <li><a href="#portfolio">Diseño</a></li>
          <li><a href="#team">Equipo</a></li>
          <li><a href="#contact">Contacto</a></li>
          <?php if (isset($_SESSION['usuario_id'])) { ?>
            <li><button type="button" style="padding: 8px 10px;" class="btnCerrarSesion" id="btnCerrarSesion">
                <i class="fas fa-sign-out-alt"></i>
              </button></li>
          <?php } ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <video id="video" width="100%" height="100%" autoplay muted loop>
        <source src="./assets/videos/unas_fondo.mp4" type="video/mp4" />
        Your browser does not support the video tag.
      </video>

      <div
        class="container text-center"
        data-aos="fade-up"
        data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h2>Bienvenida a Nail Studio</h2>
            <p>
              En Nail Studio, transformamos tus manos en obras de arte. Nos especializamos en diseños innovadores y cuidados personalizados, siempre utilizando productos de alta calidad.
            </p>
            <a href="#about" class="btn-get-started">Comienza tu experiencia</a>
          </div>
        </div>
    </section>
    <!-- /Hero Section -->

    <section id="about" class="about section">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 position-relative d-flex align-items-center order-lg-last" data-aos="fade-up" data-aos-delay="200">
            <img src="assets/img/Imagen1.jpg" class="img-fluid flex-shrink-0" alt="Diseños de uñas personalizados" />
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <h3>Sobre Nosotros</h3>
            <p>
              Nail Studio es más que un salón de belleza: es un espacio dedicado al cuidado y expresión artística de tus uñas. Nuestro equipo de expertas se enfoca en ofrecer servicios personalizados para resaltar tu estilo y confianza.
            </p>
            <ul>
              <li>
                <i class="bi bi-brush"></i>
                <div>
                  <h5>Misión</h5>
                  <p>
                    Brindar servicios de manicura de alta calidad, con atención personalizada y un ambiente relajante, para realzar la belleza y bienestar de cada cliente.
                    Nos comprometemos a utilizar productos de primera línea, técnicas innovadoras y un enfoque profesional,
                    asegurando que cada visita sea una experiencia única y satisfactoria.
                  </p>
                </div>
              </li>
              <li>
                <i class="bi bi-graph-up"></i>
                <div>
                  <h5>Visión</h5>
                  <p>
                    Ser el estudio de uñas reconocido por nuestra excelencia, creatividad y
                    compromiso con la salud de las uñas. Aspiramos a expandirnos ofreciendo un servicio accesible y exclusivo, estableciendo un estándar
                    de calidad en el cuidado y diseño de uñas para clientes de todas las edades y estilos.
                  </p>
                </div>
              </li>
              <li>

              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>



    <!-- Services Section -->
    <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Servicios</h2>
        <p>
          En Nail Studio ofrecemos una amplia variedad de servicios para embellecer y cuidar tus uñas.
        </p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6" data-aos="fade-in" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-activity"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Manicure Clásico</h3>
              </a>
              <p>
                Limpieza y cuidado de uñas con hidratación profunda para un look elegante y natural.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-broadcast"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Acrílico y Gelish</h3>
              </a>
              <p>
                Extensiones acrílicas y esmaltado en gel para uñas duraderas y resistentes.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-easel"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Diseños Personalizados</h3>
              </a>
              <p>
                Lleva tus uñas al siguiente nivel con diseños artísticos únicos, adaptados a cada ocasión.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-bounding-box-circles"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Pedicure Spa</h3>
              </a>
              <p>
                Relájate con un pedicure completo que incluye exfoliación y masaje.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-calendar4-week"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Mantenimiento de Uñas</h3>
              </a>
              <p>
                Prolonga la vida de tus uñas con nuestros servicios de relleno y retoque.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-chat-square-text"></i>
              </div>
              <a href="service-details.html" class="stretched-link">
                <h3>Asesoría y Cuidado</h3>
              </a>
              <p>
                Recibe consejos personalizados para mantener tus uñas saludables y radiantes en todo momento.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>




    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nuestros Diseños</h2>
        <p>
          Explora nuestros mejores trabajos: diseños personalizados, uñas acrílicas y arte que reflejan estilo y perfección.
        </p>
      </div>
      <!-- End Section Title -->

      <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">

            <li data-filter="*" class="filter-active">
              <div class="filter-item">
                <img src="assets/img/formas.jpg" alt="">
                Todos
              </div>
            </li>

            <li data-filter=".filter-acrylic">
              <div class="filter-item">
                <img src="assets/img/ualmendra.jpg" alt="">
                Almendrada
              </div>
            </li>

            <li data-filter=".redonda">
              <div class="filter-item">
                <img src="assets/img/uredodnda.webp" alt="">
                Redonda
              </div>
            </li>

            <li data-filter=".filter-gel">
              <div class="filter-item">
                <img src="assets/img/ucuadrada.jpg" alt="">
                Cuadrada
              </div>
            </li>

            <li data-filter=".picuda">
              <div class="filter-item">
                <img src="assets/img/upicuda.jpg" alt="">
                Picuda
              </div>
            </li>

            <li data-filter=".filter-nail-art">
              <div class="filter-item">
                <img src="assets/img/uovalada.jpg" alt="">
                Ovalada
              </div>
            </li>
          </ul>

          <!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">


            <?php
            $sql = "SELECT * FROM productos";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();

            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($resultados) > 0) {
              foreach ($resultados as $card) {
            ?>
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?php echo htmlspecialchars($card['CATEGORIA']); ?>">
                  <div class="portfolio-content h-100">

                    <img src="data:image/jpg;base64,<?php echo base64_encode($card['IMAGEN']); ?>" class="img-fluid" alt="Diseño Acrílico Rosa" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#imageModal" />

                    <div class="portfolio-info">
                      <h4><?php echo htmlspecialchars($card['NOMBRE']); ?></h4>
                      <p><?php echo htmlspecialchars($card['DESCRIPCION']); ?></p>
                      <p style="color: black;" class="mt-3">Precio: <span class="fw-bold">$<?php echo htmlspecialchars($card['PRECIO']); ?></span></p>
                      <div class="boton-session w-100 d-flex justify-content-end">

                        <?php
                        if (isset($_SESSION['usuario_id'])) {
                        ?>
                          <a href="" class="btn btn-lg" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal" style="font-size: 1rem;background-color: pink;padding:8px 10px;align-items: end;">Agendar Cita</a>

                        <?php
                        } else {
                        ?>
                          <a href="./Privacidad.html" class="btn btn-lg" class="btn btn-primary" style="font-size: 1rem;background-color: pink;padding:8px 10px;align-items: end;">Agendar Cita</a>
                        <?php
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>


                <!-- Modal -->
                <div class="modal fade modal-lg" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-transparent border-0">
                      <!-- Encabezado del modal -->
                      <div class="modal-header border-0">
                        <button type="button" class="btn-close bg-white" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <!-- Cuerpo del modal -->
                      <div class="modal-body border-0">
                        <img src="data:image/jpg;base64,<?php echo base64_encode($card['IMAGEN']); ?>" class="img-fluid" alt="Descripción de la imagen">
                      </div>
                    </div>
                  </div>
                </div>



                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h1 class="modal-title modalT fs-5" id="exampleModalLabel">Agenda tu cita</h1>
                        <button type="button" class="btn-close btn-cl" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form id="formCita">
                          <div class="mb-3">
                            <label for="fecha" class="col-form-label">Fecha</label>
                            <input type="date" class="form-control" id="fecha" name="fecha" required>
                          </div>
                          <div class="mb-3">
                            <label for="hora" class="col-form-label">Hora</label>
                            <select name="hora" id="hora" class="form-select" required>
                              <option disabled selected>Selecciona la hora</option>
                              <optgroup label="Mañana">
                                <option value="10:00 am">10:00 am</option>
                                <option value="11:00 am">11:00 am</option>
                              </optgroup>
                              <optgroup label="Tarde">
                                <option value="12:00 pm">12:00 pm</option>
                                <option value="01:00 pm">01:00 pm</option>
                                <option value="02:00 pm">02:00 pm</option>
                              </optgroup>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label for="descripcion" class="col-form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
                          </div>
                          <input type="hidden" value="<?php echo htmlspecialchars($card['ID']); ?>" name="idServicio" id="idServicio">
                        </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-cerr" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" id="agendarCita" class="btn btn-primary btn-ag">Agendar</button>
                      </div>
                    </div>
                  </div>
                </div>

            <?php
              }
            } else {
              echo "No se encontraron diseños";
            }
            ?>



          </div>
          <br>
          <!-- End Portfolio Container -->
          <div class="add">
            <img title="Dar click aquí para cargar la imagen " src="assets/img/plus.png" alt="" onclick="add_diseño()">
            <h4>Agrega la imagen de tu diseño y agenda tu cita</h4>
          </div>
          <hr>
        </div>
      </div>
    </section>

    <!-- /Services Section -->
    <!-- Call To Action Section -->
    <section
      id="call-to-action"
      class="call-to-action section dark-background">
      <img src="assets/img/unas.webp" alt="Fondo elegante de salón de uñas" />

      <div class="container">
        <div class="row" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-9 text-center text-xl-start">
            <h3>Mis citas agendadas</h3>
            <p>
              Observa todas las citas que has agendado y asegúrate de no perderte ninguna.
              ¿Necesitas una nueva? ¡Concientete y agenda tu próxima cita ahora! Tus uñas lo merecen.
            </p>
          </div>
          <div class="col-xl-3 cta-btn-container text-center">
            <a class="cta-btn align-middle" href="./Historial.html">Mis citas</a>
          </div>
        </div>
      </div>
    </section>
    <!-- /Call To Action Section -->
    <!-- /Portfolio Section -->


    <!-- Team Section -->
    <!-- <section id="team" class="team section">
      
      <div class="container section-title" data-aos="fade-up">
        <h2>Equipo</h2>
        <p>
          Conoce nuestro equipo
        </p>
      </div>
     

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member d-flex align-items-start">
              <div class="pic">
                <img
                  src="assets/img/team/team-1.jpg"
                  class="img-fluid"
                  alt="" />
              </div>
              <div class="member-info">
                <h4>Walter White</h4>
                <span>Chief Executive Officer</span>
                <p>
                  Explicabo voluptatem mollitia et repellat qui dolorum quasi
                </p>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div>
       

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="team-member d-flex align-items-start">
              <div class="pic">
                <img
                  src="assets/img/team/team-2.jpg"
                  class="img-fluid"
                  alt="" />
              </div>
              <div class="member-info">
                <h4>Sarah Jhonson</h4>
                <span>Product Manager</span>
                <p>
                  Aut maiores voluptates amet et quis praesentium qui senda
                  para
                </p>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div>
          

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="team-member d-flex align-items-start">
              <div class="pic">
                <img
                  src="assets/img/team/team-3.jpg"
                  class="img-fluid"
                  alt="" />
              </div>
              <div class="member-info">
                <h4>William Anderson</h4>
                <span>CTO</span>
                <p>
                  Quisquam facilis cum velit laborum corrupti fuga rerum quia
                </p>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div>
         

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="team-member d-flex align-items-start">
              <div class="pic">
                <img
                  src="assets/img/team/team-4.jpg"
                  class="img-fluid"
                  alt="" />
              </div>
              <div class="member-info">
                <h4>Amanda Jepson</h4>
                <span>Accountant</span>
                <p>
                  Dolorum tempora officiis odit laborum officiis et et
                  accusamus
                </p>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div>
         
        </div>
      </div>
    </section> -->
    <!-- /Team Section -->


    <section class="container p-4">
      <div class="container section-title" data-aos="fade-up">
        <h2>Comentarios Sobre Esta Web</h2>
      </div>
      <div id="splide" class="splide">
        <div class="splide__track mx-5">
          <ul class="splide__list justify-content-center">
            <?php
            $sqlCom = "SELECT * FROM comentarios";
            $stmtCom = $conexion->prepare($sqlCom);
            $stmtCom->execute();

            $cardCom = $stmtCom->fetchAll(PDO::FETCH_ASSOC);

            if (count($cardCom) > 0) {
              foreach ($cardCom as $cardC) {

            ?>
                <li class="splide__slide" style="display: flex;justify-content: center;align-items: start;flex-direction: column;padding: 10px;">
                  <p><?php echo htmlspecialchars($cardC['COMENTARIO']); ?></p>
                  <h6><?php echo htmlspecialchars(date("Y-m-d", strtotime($cardC['FECHA_CREACION']))); ?></h6>
                </li>
            <?php
              }
            }else{
              ?>
             <h4>Aún no hay comentarios de esta web</h4>
              <?php 
            }
            ?>
          </ul>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Ubicación y contacto</h2>

      </div>
      <!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
          <iframe style="border: 0; width: 100%; height: 270px" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14137.241561860646!2d-102.10132905206059!3d22.240317287124405!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x842a0051d6a88c9b%3A0x4016978679c5230!2sReal%20de%20Asientos%2C%20Ags.!5e1!3m2!1ses!2smx!4v1732469982070!5m2!1ses!2smx" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <!-- End Google Maps -->

        <div class="row gy-4">
          <div class="col-lg-4">
            <div
              class="info-item d-flex"
              data-aos="fade-up"
              data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>A108 Adam Street, New York, NY 535022</p>
              </div>
            </div>
            <!-- End Info Item -->

            <div
              class="info-item d-flex"
              data-aos="fade-up"
              data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>+1 5589 55488 55</p>
              </div>
            </div>
            <!-- End Info Item -->

            <div
              class="info-item d-flex"
              data-aos="fade-up"
              data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>info@example.com</p>
              </div>
            </div>
            <!-- End Info Item -->
          </div>

          <div class="col-lg-8">
            <form
              id="formMessage"
              class="php-email-form"
              data-aos="fade-up"
              data-aos-delay="200">
              <div class="row gy-4">
                <div class="col-md-12">
                  <h3 class="text-center">Envianos tu opinión sobre este sitio web y nuestro servicio</h3>
                </div>
                <div class="col-md-12">
                  <textarea
                    class="form-control"
                    name="comentario"
                    id="comentario"
                    rows="6"
                    style="border: 2px solid #000;"
                    placeholder="Mensaje"></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <button type="button" class="sendMessage" id="sendMessage">Enviar Mensaje</button>
                </div>
              </div>
            </form>
          </div>
          <!-- End Contact Form -->
        </div>
      </div>
    </section>
    <!-- /Contact Section -->
  </main>

  <footer id="footer" class="footer dark-background">
    <div class="container text-center">
      <h3 class="sitename">Studio Nails</h3>
      <p>
        Realza tu belleza con nuestras exclusivas técnicas y diseños. Porque cada uña cuenta su propia historia.
      </p>

      <!-- Redes Sociales -->
      <div class="social-links d-flex justify-content-center">
        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" aria-label="Skype"><i class="bi bi-skype"></i></a>
        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
      </div>

      <!-- Derechos y Créditos -->
      <div class="container">
        <div class="copyright">
          <span>&copy; </span><strong class="px-1 sitename">Studio Nails</strong>
          <span>Todos los derechos reservados</span>
        </div>
        <div class="credits">
          Diseñado con amor por <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a
    href="#"
    id="scroll-top"
    class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/driver.js@1.0.1/dist/driver.js.iife.js"></script>
  <!-- Main JS File -->
  <script src="./assets/js/main.js"></script>
  <script src="./js/cita.js"></script>
  <script src="js/pages.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      new Splide('#splide', {
        pagination: false,
        type: 'loop', // Hace que el carrusel sea infinito
        perPage: 3, // Número de diapositivas visibles
        perMove: 1, // Número de diapositivas que avanza
        gap: '1rem', // Espacio entre diapositivas
        autoplay: true, // Desplazamiento automático
        interval: 5000, // Tiempo entre desplazamientos automáticos (ms)
        pauseOnHover: true, // Pausa al pasar el mouse sobre el carrusel
        breakpoints: { // Configuración responsiva
          992:{
            perPage:2
          },
          768: {
            perPage: 1
          }, // 2 diapositivas en pantallas medianas
          480: {
            perPage: 1,
            arrows: false
          }, // 1 diapositiva en pantallas pequeñas
        },
      }).mount(); // Monta el carrusel
    });
    document.getElementById("sendMessage").addEventListener("click", () => {
      const formMessage = new FormData(document.getElementById("formMessage"));

      fetch("./acciones/sendMessage.php", {
          method: "POST",
          body: formMessage,
        })
        .then((response) => response.text())
        .then((data) => {
          console.log(data)
          switch (data) {
            case 'success':
              Swal.fire({
                title: "ENVIADO CORRECTAMENTE",
                text: "Tu mensaje fue enviado exitosamente.",
                icon: "success",
              }).then((result) => {
                if (result.isConfirmed) {
                  location.reload();
                }
              });
              break;
            case 'errorP':
              Swal.fire({
                title: "CAMPOS SIN COMPLETAR",
                text: "El campo del mensaje aun está incompleto.",
                icon: "warning",
              })
              break;

            default:
              break;
          }
        });
    });
  </script>
</body>

</html>