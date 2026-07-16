<section id="hero" class="d-flex align-items-center">
  <div class="container">
    <h1><?php echo reemplazarCaracteresHTML($data['Section_1']['Titulo']); ?></h1>
    <h2><?php echo reemplazarCaracteresHTML($data['Section_1']['Subtitulo']); ?></h2>
  </div>
</section>

<main id="main">

  <section id="why-us" class="why-us">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 d-flex align-items-stretch">
          <div class="content">
            <h3><?php echo $data['Section_2']['Titulo']; ?></h3>
            <p><?php echo $data['Section_2']['Contenido']; ?></p>
          </div>
        </div>
        <div class="col-lg-8 d-flex align-items-stretch">
          <div class="icon-boxes d-flex flex-column justify-content-center">
            <div class="row">
              <?php foreach ($data['Section_2']['Elementos'] as $elems) { ?>
                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box mt-4 mt-xl-0">
                    <i class="<?php echo $elems['Icon']; ?>"></i>
                    <h4><?php echo reemplazarCaracteresHTML($elems['Texto']); ?></h4>
                    <p><?php echo reemplazarCaracteresHTML($elems['Contenido']); ?></p>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="elegirnos" class="about">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch position-relative">
          <a href="<?php echo $data['Section_3']['Video']; ?>" class="glightbox play-btn mb-4"></a>
        </div>
        <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
          <h3><?php echo $data['Section_3']['Titulo']; ?></h3>
          <p><?php echo $data['Section_3']['Contenido']; ?></p>
          <?php foreach ($data['Section_3']['Elementos'] as $elems) { ?>
            <div class="icon-box">
              <div class="icon"><i class="<?php echo $elems['Icon']; ?>"></i></div>
              <h4 class="title"><a href=""><?php echo reemplazarCaracteresHTML($elems['Texto']); ?></a></h4>
              <p class="description"><?php echo reemplazarCaracteresHTML($elems['Contenido']); ?></p>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </section>

  <section id="servicios" class="departments">
    <div class="container">
      <div class="section-title">
        <h2><?php echo $data['Section_4']['Titulo']; ?></h2>
        <p><?php echo $data['Section_4']['Contenido']; ?></p>
      </div>
      <div class="row gy-4">
        <div class="col-lg-3">
          <ul class="nav nav-tabs flex-column">
            <?php
            $count  = 1;
            $active = 'active show';
            foreach ($data['Section_4']['Elementos'] as $elems) {
              echo '<li class="nav-item"><a class="nav-link '.$active.'" data-bs-toggle="tab" href="#tab-'.$count.'">'.$elems['Tab'].'</a></li>';
              //
              $count++;
              $active = '';
            } ?>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="tab-content">
            <?php
            $count  = 1;
            $active = 'active show';
            foreach ($data['Section_4']['Elementos'] as $elems) {
              echo '
              <div class="tab-pane '.$active.'" id="tab-'.$count.'">
                <div class="row gy-4">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>'.reemplazarCaracteresHTML($elems['Titulo']).'</h3>
                    <p class="fst-italic">'.reemplazarCaracteresHTML($elems['Subtitulo']).'</p>
                    '.reemplazarCaracteresHTML($elems['Contenido']).'
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="'.$BASE.'/assets/img/'.$elems['IMG'].'" alt="'.$elems['Titulo'].'" class="img-fluid">
                  </div>
                </div>
              </div>';
              //
              $count++;
              $active = '';
            } ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="counts" class="counts">
    <div class="container">
      <div class="row">
        <?php foreach ($data['Section_5']['Elementos'] as $elems) { ?>
          <div class="col-lg-3 col-md-6 mt-5 mt-md-0">
            <div class="count-box">
              <i class="<?php echo $elems['Icon']; ?>"></i>
              <span data-purecounter-start="0" data-purecounter-end="<?php echo $elems['Counter']; ?>" data-purecounter-duration="1" class="purecounter"></span>
              <p><?php echo reemplazarCaracteresHTML($elems['Texto']); ?></p>
            </div>
          </div>
        <?php } ?>
      </div>
    </div>
  </section>

  <section id="acerca" class="about">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-5 col-lg-6 video-box d-flex justify-content-center align-items-stretch position-relative"></div>
        <div class="col-xl-7 col-lg-6 icon-boxes d-flex flex-column align-items-stretch justify-content-center py-5 px-lg-5">
          <h3><?php echo $data['Section_6']['Titulo']; ?></h3>
          <p><?php echo $data['Section_6']['Contenido_1']; ?></p>
          <p><?php echo $data['Section_6']['Contenido_2']; ?></p>
        </div>
      </div>
    </div>
  </section>

  <section id="testimonios" class="testimonials">
    <div class="container">
      <div class="section-title">
        <h2><?php echo $data['Section_7']['Titulo']; ?></h2>
        <p><?php echo $data['Section_7']['Contenido']; ?></p>
      </div>
      <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper-wrapper">
          <?php foreach ($data['Section_7']['Elementos'] as $elems) { ?>
            <div class="swiper-slide">
              <div class="testimonial-wrap">
                <div class="testimonial-item">
                  <img src="<?php echo $BASE.'/assets/img/testimonials/'.$elems['IMG']; ?>" class="testimonial-img" alt="">
                  <h3><?php echo $elems['Nombre']; ?></h3>
                  <h4><?php echo $elems['Puesto']; ?></h4>
                  <p>
                    <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                    <?php echo $elems['Contenido']; ?>
                    <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                  </p>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <section id="faq" class="faq section-bg">
    <div class="container">
      <div class="section-title">
        <h2><?php echo $data['Section_8']['Titulo']; ?></h2>
        <p><?php echo $data['Section_8']['Contenido']; ?></p>
      </div>
      <div class="faq-list">
        <ul>
          <?php
          //Vars
          $delay  = 0;
          $show   = 'show';
          $class1 = 'collapse';
          //recorro
          foreach ($data['Section_8']['Elementos'] as $elems) {
            $delay++;
            $datoaos = $delay * 100;
            echo '
            <li data-aos="fade-up" data-aos-delay="'.$datoaos.'">
              <i class="bx bx-help-circle icon-help"></i> <a data-bs-toggle="collapse" data-bs-target="#faq-list-'.$delay.'" class="'.$class1.'">'.$elems['Titulo'].' <i class="bx bx-chevron-down icon-show"></i><i class="bx bx-chevron-up icon-close"></i></a>
              <div id="faq-list-'.$delay.'" class="collapse '.$show.'" data-bs-parent=".faq-list">
                <p>'.$elems['Contenido'].'</p>
              </div>
            </li>';
            $show   = '';
            $class1 = 'collapsed';
          } ?>
        </ul>
      </div>
    </div>
  </section>

  <section id="contacto" class="contact">
    <div class="container">
      <div class="section-title">
        <h2><?php echo $data['Section_9']['Titulo']; ?></h2>
        <p><?php echo $data['Section_9']['Contenido']; ?></p>
      </div>
    </div>
    <div>
      <iframe style="border:0; width: 100%; height: 350px;" src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d3331.5207177994926!2d-70.53555697431204!3d-33.38357667341599!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sAvenida%20Las%20Condes%20N%C2%B0%2010465%2C%20Edificio%20Estoril%2C%20Oficina%20045%20A!5e0!3m2!1ses!2scl!4v1781273027603!5m2!1ses!2scl" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="container">
      <div class="row mt-5">
        <div class="col-lg-4">
          <div class="info">
            <div class="address">
              <i class="bi bi-geo-alt"></i>
              <h4>Dirección:</h4>
              <p><?php if(isset($data['SiteData']['Direccion1'])&&$data['SiteData']['Direccion1']!=''){ echo $data['SiteData']['Direccion1']; } ?></p>
            </div>
            <div class="email">
              <i class="bi bi-envelope"></i>
              <h4>Email:</h4>
              <p><a href="mailto:<?php echo $data['SiteData']['Email']; ?>"><?php echo $data['SiteData']['Email']; ?></a></p>
            </div>
            <div class="phone">
              <i class="bi bi-phone"></i>
              <h4>Teléfonos:</h4>
              <p>
                <?php
                if(isset($data['SiteData']['FonoCall1'])&&$data['SiteData']['FonoCall1']!=''){
                    echo '<a href="tel:'.$data['SiteData']['FonoCall1'].'" class="mb-2">'.$data['SiteData']['FonoPrint1'].'</a>';
                }
                if(isset($data['SiteData']['FonoCall2'])&&$data['SiteData']['FonoCall2']!=''){
                    echo ' | ';
                    echo '<a href="tel:'.$data['SiteData']['FonoCall2'].'" class="mb-2">'.$data['SiteData']['FonoPrint2'].'</a>';
                } ?>
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-8 mt-5 mt-lg-0">
          <form id="FormSendData" name="FormSendData" autocomplete="off" method="POST" action="" role="form" novalidate enctype="multipart/form-data" class="php-email-form">
            <div class="row">
              <div class="col-md-6 form-group">              <input type="text"  name="name"  class="form-control" id="form_name"  placeholder="Nombre / Empresa" required></div>
              <div class="col-md-6 form-group mt-3 mt-md-0"> <input type="email" name="email" class="form-control" id="form_email" placeholder="Su Email"         required></div>
            </div>
            <div class="form-group mt-3">
              <textarea class="form-control" name="message" id="form_message" rows="5" placeholder="Mensaje" required></textarea>
            </div>
            <div class="my-3">
              <div id="loadingMessage" class="loading">Enviando</div>
              <div id="errorMessage"   class="error-message">Mensaje no enviado</div>
              <div id="sendMessage"    class="sent-message">Su mensaje ha sido enviado</div>
            </div>
            <div class="text-center"><button type="submit">Solicitar Contacto</button></div>
          </form>
        </div>
      </div>
    </div>
  </section>

</main>

<style>
  #hero {  background: url("<?php echo $BASE.'/assets/img/'.$data['Section_1']['IMG']; ?>") top center;}
  .about .video-box {background: url("<?php echo $BASE.'/assets/img/'.$data['Section_3']['IMG']; ?>") center center no-repeat;}
  .departments .details ul li {color: #777777;}
</style>

<script>
  /*********************************************************************/
  /*                      FORMULARIO DE BUSQUEDA                       */
  /*********************************************************************/
  /******************************************/
  $("#FormSendData").submit(function(e) {
    //Validaciones
    var errors = new Array();
    errors[0] = ValidateDataForms('form_name', 'El Nombre', true);
    errors[1] = ValidateDataForms('form_email', 'El Email', true);
    errors[2] = ValidateDataForms('form_message', 'El Mensaje', true);
    //Filtro eliminando los vacios
    var filter = errors.filter(function (el) {
      return el != null;
    });
    //ejecuto
    //Si hay errores se muestran
    if (Array.isArray(filter) && filter.length > 0) {
      alert(filter.join("\n"));
    //Si todo esta correcto
    }else{
      //Ejecucion normal
      e.preventDefault();
      //Cargo el loader
      $('#loadingMessage').show();
      //Ejecuto
      let Metodo      = 'POST';
      let Direccion   = '<?php echo $BASE.'/sendMail'; ?>';
      let Informacion = $("#FormSendData").serialize();
      const Options     = {
        ClearForm:'FormSendData',
        closeObject:'#loadingMessage',
        showObject:'#sendMessage',
      };
      //Se envian los datos al formulario
      SendDataForms(Metodo, Direccion, Informacion, Options);
    }
  });
  /******************************************/
  //Se validan los inputs
  function ValidateDataForms(Element, Name, Require) {
    //Elemento a validar
    let elemVal    = $("#"+Element).val();
    //Largo del texto
    let elemLength = elemVal.length;
    //Si elemento es obligatorio
    if(Require === true && elemLength===0){
      return Name+' no puede estar en blanco';
    }
  }
  /**********************************************************/
  //Se ejecuta formulario
  function SendDataForms(Metodo, Direccion, Informacion, Options) {
    //log
    console.log('SendDataForms: ingreso');
    //consulto los datos
    $.ajax({
      method: Metodo,
      url: Direccion,
      data: Informacion,
    }).done(function(data, textStatus, jqXHR) {
      //Se ejecutan las opciones
      SendDataOptions(Options, jqXHR);
    }).fail(function(jqXHR, textStatus, errorThrown) {
      //Se ejecutan los errores
      SendDataErrors(Options, jqXHR, textStatus, errorThrown);
    });
  }
  /**********************************************************/
  //Se ejecutan las opciones
  function SendDataOptions(Options, jqXHR) {
    //log
    console.log('SendDataForms: ok');
    //Limpia el formulario
    if(typeof Options.ClearForm !== 'undefined' && Options.ClearForm != null && Options.ClearForm!=''){document.getElementById(Options.ClearForm).reset();}
    //Se oculta el objeto
    if(typeof Options.closeObject !== 'undefined' && Options.closeObject != null && Options.closeObject!=''){$(Options.closeObject).hide();}
    //Se muestra el objeto
    if(typeof Options.showObject !== 'undefined' && Options.showObject != null && Options.showObject!=''){$(Options.showObject).show();}
  }
  /**********************************************************/
  //Se ejecutan las opciones
  function SendDataErrors(Options, jqXHR, textStatus, errorThrown) {
    //log
    console.log('SendDataForms: error');
    //Se oculta el objeto
    if(typeof Options.closeObject !== 'undefined' && Options.closeObject != null && Options.closeObject!=''){$(Options.closeObject).hide();}
    //Se muestra el objeto
    if(typeof Options.showObject !== 'undefined' && Options.showObject != null && Options.showObject!=''){$(Options.showObject).show();}
    /******************************/
    // Se verifica la respuesta
    if (jqXHR.responseText) {
      //variable
      let message = '';
      var jsonData = JSON.parse(jqXHR.responseText);
      //se verifica si resultado es un array
      if(Array.isArray(jsonData.message)===true){
        for (var i = 0; i < jsonData.message.length; i++) {
          var counter = jsonData.message[i];
          message += counter.message + '<br>';
        }
      //si no lo es solo se muestra
      }else{
        message = jsonData.message;
      }
      /******************************/
      //se muestra el mensaje
      alert(message);
    }else {
      // jqXHR.responseText is not JSON data
      alert('No existen datos.');
    }
  }

</script>

<?php
/**
 * Reemplaza entidades HTML comunes por sus caracteres reales.
 *
 * @param string $texto
 * @return string
 */
function reemplazarCaracteresHTML($texto) {
    $buscar = ['&lt;', '&gt;'];
    $reemplazar = ['<', '>'];

    return str_replace($buscar, $reemplazar, $texto);
}
?>
