<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class main extends ControllerWeb {

    /******************************************************************************/
    //Constructor
    public function __construct(){
        /*=========== Se instancian los datos ===========*/
        $mailSender    = new MailSender();
        /*=========== Se instancian los datos ===========*/
        parent::__construct($mailSender);
    }

    /******************************************************************************/
    /*                                  VISTAS                                    */
    /******************************************************************************/
    /******************************************************************************/
    //Vista - Index
    public function index($f3){

        /******************************/
        //Header
        $Section_1 = [
            'IMG'       => 'hero-bg.jpg',
            'Titulo'    => 'StepClean – Soluciones Profesionales de Higiene y Sanitización',
            'Subtitulo' => 'Expertos en limpieza de calzado y aseo industrial para sectores críticos: alimenticio y farmacéutico.',
        ];
        /******************************/
        //Fichas header
        $Section_2 = [
            'Titulo'    => '¿Por que elegirnos?',
            'Contenido' => 'En StepClean garantizamos la máxima calidad en cada servicio, alineándonos con las normativas más exigentes del mercado. Desde la sanitización profunda de calzado hasta la limpieza especializada de plantas productivas, ofrecemos soluciones integrales que protegen la salud de las personas y la inocuidad de los procesos.',
            'Elementos'   => [
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Cumplimiento Normativo',         'Contenido' => 'Operamos con estrictos estándares de calidad para garantizar procesos seguros y auditables.',],
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Tecnología de Especialidad',     'Contenido' => 'Utilizamos tecnología avanzada y productos autorizados para una limpieza segura y eficaz.',],
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Personal Altamente Capacitado',  'Contenido' => 'Personal capacitado en GMP y POES para garantizar un servicio seguro y estandarizado.',],
            ],
        ];
        /******************************/
        //¿Por qué elegirnos?
        $Section_3 = [
            'IMG'       => 'about.jpg',
            'Video'     => '#',
            'Titulo'    => '¿Por qué elegir StepClean?',
            'Contenido' => '¿Por qué somos el aliado estratégico que tu industria necesita?',
            'Elementos'   => [
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Cumplimiento Normativo (ISO 9001 - Gestión de Calidad)',    'Contenido' => 'Operamos bajo estrictos protocolos de calidad alineados con estándares internacionales. Cada proceso está diseñado para satisfacer las auditorías más rigurosas, garantizando la inocuidad de tus operaciones.',],
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Tecnología de Especialidad (Sanitización Avanzada)',        'Contenido' => 'Utilizamos equipos de última generación y productos químicos autorizados, asegurando la eliminación de microorganismos y residuos sin dañar las superficies ni los materiales.',],
                ['Icon' => 'bx bx-receipt', 'Texto' => 'Personal Altamente Capacitado (Trazabilidad Operacional)',  'Contenido' => 'Nuestro equipo está entrenado en Buenas Prácticas de Manufactura (GMP) y procedimientos operativos estandarizados (POES), garantizando un servicio repetible, seguro y documentado.',],
            ],
        ];
        /******************************/
        //Servicios
        $Section_4 = [
            'Titulo'    => 'Nuestros Servicios',
            'Contenido' => 'asd',
            'Elementos' => [
                [
                    'Tab'       => 'Limpieza de Calzado',
                    'Titulo'    => 'Limpieza y Sanitización de Calzado (Core Business)',
                    'Subtitulo' => 'StepClean nació con un objetivo claro: transformar la limpieza del calzado en un acto de salud y prevención. No solo eliminamos la suciedad visible, sino que desinfectamos a profundidad, erradicando hongos, bacterias y malos olores.',
                    'IMG'       => 'departments-1.jpg',
                    'Contenido' => '
                        <p><strong>Beneficios clave:</strong></p>
                        <ul>
                            <li>Extensión de la vida útil del calzado.</li>
                            <li>Reducción de riesgos de infecciones podales.</li>
                            <li>Mejora de la imagen y el bienestar del personal.</li>
                        </ul>
                    ',
                ],
                [
                    'Tab'       => 'Aseo Industrial Alimenticio',
                    'Titulo'    => 'Aseo Industrial para el Sector Alimenticio',
                    'Subtitulo' => '
                        “Limpieza que garantiza la inocuidad de tus productos.”<br><br>
                        En la industria alimenticia, la limpieza es un requisito sanitario fundamental. El <strong>Reglamento Sanitario de los Alimentos (Decreto N° 977)</strong> y las <strong>Buenas Prácticas de Manufactura (BPM)</strong> exigen programas de limpieza y desinfección sistemáticos y documentados.
                    ',
                    'IMG'       => 'departments-2.jpg',
                    'Contenido' => '
                        <p><strong>Servicios especializados:</strong></p>
                        <ul>
                            <li>Sanitización de maquinaria de procesamiento (CIP).</li>
                            <li>Desinfección de superficies en contacto con alimentos.</li>
                            <li>Control de biofilm y alérgenos cruzados.</li>
                            <li>Procedimientos estandarizados validados para auditorías.</li>
                        </ul>
                        <p>Marcas de confianza: Nuestros protocolos están alineados con las exigencias de la <strong>ISO 22000</strong> (Sistemas de Gestión de Inocuidad Alimentaria), asegurando la integridad de tu cadena productiva.</p>
                    ',
                ],
                [
                    'Tab'       => 'Aseo Industrial Farmacéutico',
                    'Titulo'    => 'Aseo Industrial para el Sector Farmacéutico',
                    'Subtitulo' => '
                        “Controles rigurosos para entornos críticos.”<br><br>
                        En la manufactura farmacéutica, la contaminación cruzada es inaceptable. Las normas GMP (Buenas Prácticas de Manufactura) exigen una limpieza validada y registros estrictos que aseguren la eliminación de trazas de principios activos.
                    ',
                    'IMG'       => 'departments-3.jpg',
                    'Contenido' => '
                        <p><strong>Servicios especializados:</strong></p>
                        <ul>
                            <li>Limpieza de equipos de producción bajo estrictas normas GMP.</li>
                            <li>Descontaminación de áreas estériles y salas blancas.</li>
                            <li>Uso de detergentes especializados y agua purificada.</li>
                            <li>Procesos de limpieza validados para prevenir la contaminación cruzada.</li>
                        </ul>
                        <p>Certificaciones: Nuestros procedimientos están diseñados para cumplir con los estrictos requisitos de la OMS y los estándares de la industria farmacéutica, protegiendo tanto la integridad del medicamento como la salud del paciente.</p>
                    ',
                ],
            ],
        ];
        /******************************/
        //Counters
        $Section_5 = [
            'Elementos'   => [
                ['Icon' => 'fas fa-user-md',  'Counter' => '5',  'Texto' => 'Clientes',],
                ['Icon' => 'far fa-hospital', 'Counter' => '15', 'Texto' => 'Lavados',],
                ['Icon' => 'fas fa-flask',    'Counter' => '25', 'Texto' => 'Zapatillas',],
                ['Icon' => 'fas fa-award',    'Counter' => '35', 'Texto' => 'Etc',],
            ],
        ];
        /******************************/
        //Acerca de Nosotros
        $Section_6 = [
            'Titulo'      => 'Acerca de Nosotros',
            'Contenido_1' => 'En StepClean, entendemos que la limpieza va más allá de la estética. Es un pilar fundamental para la seguridad operacional y la salud pública. Por eso, hemos desarrollado metodologías exclusivas que combinan tecnología de punta con un profundo conocimiento de las normativas sanitarias.',
            'Contenido_2' => 'Nos diferenciamos por nuestra capacidad de adaptación: diseñamos programas de limpieza a la medida de cada industria, integrando protocolos de calidad que pueden ser auditados en todo momento. Desde una pequeña planta de alimentos hasta una gran farmacéutica, nuestro objetivo es ser un socio confiable que eleva los estándares de higiene y protección.',
        ];
        /******************************/
        //Testimonios
        $Section_7 = [
            'Titulo'    => '¿Por qué elegir StepClean?',
            'Contenido' => '¿Por qué somos el aliado estratégico que tu industria necesita?',
            'Elementos'   => [
                ['IMG' => 'testimonials-1.jpg', 'Nombre' => 'Gerente de Operaciones',    'Puesto' => 'Industria Alimenticia',    'Contenido' => 'La implementación del programa de sanitización de StepClean en nuestra línea de producción fue impecable. No solo mejoraron nuestros indicadores de inocuidad, sino que los protocolos que nos entregaron nos ayudaron a pasar auditorías clave sin observaciones.',],
                ['IMG' => 'testimonials-2.jpg', 'Nombre' => 'Jefe de Mantención',        'Puesto' => 'Laboratorio Farmacéutico', 'Contenido' => 'La limpieza de nuestros equipos era un punto crítico. StepClean demostró un nivel de profesionalismo y validación de procesos que pocos proveedores tienen. Se convirtieron en un aliado estratégico para nuestras operaciones.',],
                ['IMG' => 'testimonials-3.jpg', 'Nombre' => 'Prevencionista de Riesgos', 'Puesto' => 'Empresa Minera',           'Contenido' => 'El servicio de limpieza de calzado de seguridad ha reducido drásticamente las consultas dermatológicas en nuestra faena. Los trabajadores valoran tener sus zapatos limpios y sin mal olor.',],
            ],
        ];
        /******************************/
        //Preguntas Frecuentes
        $Section_8 = [
            'Titulo'    => 'Preguntas Frecuentes (FAQ)',
            'Contenido' => 'ASD',
            'Elementos'   => [
                ['Titulo' => '¿Qué normativas respaldan sus servicios de limpieza industrial?', 'Contenido' => 'Todos nuestros procedimientos para la industria alimenticia se alinean con el Decreto N° 977 (Reglamento Sanitario de los Alimentos) y la norma ISO 22000. Para el sector farmacéutico, cumplimos con las Buenas Prácticas de Manufactura (GMP) establecidas por la OMS y la Norma Técnica N°127 del ISP de Chile.',],
                ['Titulo' => '¿Cuentan con programas de limpieza validados?',                   'Contenido' => 'Sí. En el caso de la industria farmacéutica, desarrollamos procesos de limpieza validados que garantizan la eliminación de residuos de principios activos, evitando la contaminación cruzada. Para la industria alimenticia, diseñamos POES (Procedimientos Operativos Estandarizados de Sanitización).',],
                ['Titulo' => '¿Qué tipo de calzado pueden limpiar?',                            'Contenido' => 'Todo tipo de calzado: desde zapatillas urbanas y zapatos de vestir hasta botas de seguridad industriales, zapatos quirúrgicos y calzado corporativo. Nuestro proceso es delicado con los materiales pero agresivo con la suciedad y los microorganismos.',],
                ['Titulo' => '¿Tienen cobertura a nivel nacional?',                             'Contenido' => 'Actualmente operamos en las principales ciudades del país con un sistema de logística eficiente que asegura tiempos de respuesta rápidos, tanto para servicios de calzado como para cuadrillas de aseo industrial.',],
            ],
        ];
        /******************************/
        //contacto
        $Section_9 = [
            'Titulo'    => '¿Listo para elevar los estándares de higiene de tu empresa?',
            'Contenido' => 'Solicita una asesoría personalizada. Nuestro equipo evaluará tus necesidades y te presentará un plan de acción alineado a tus objetivos operacionales y presupuesto.',
        ];

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'SiteData'    => $this->SiteData(),
            'Section_1'   => $Section_1,
            'Section_2'   => $Section_2,
            'Section_3'   => $Section_3,
            'Section_4'   => $Section_4,
            'Section_5'   => $Section_5,
            'Section_6'   => $Section_6,
            'Section_7'   => $Section_7,
            'Section_8'   => $Section_8,
            'Section_9'   => $Section_9,
            'Footer'      => $this->Footer(),
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/header.php');
        echo $view->render('../'.$this->returnRutaVista(__DIR__, 'app').'/main-Home.php');
        echo $view->render('../app/templates/footer.php');
    }

    /******************************************************************************/
    //Envio de correo por SMTP (solo un correo, con uno o varios receptores)
    public function sendMail($f3){
        /************************************************/
        //Se crea cadena de mensaje
        $Cadena  = '';
        if (!empty($_POST['Nombre'])) {      $Cadena .= 'Nombre completo: '.htmlspecialchars($_POST['Nombre'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Cargo'])) {       $Cadena .= '<br/>Cargo:'.htmlspecialchars($_POST['Cargo'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Empresa'])) {     $Cadena .= '<br/>Empresa:'.htmlspecialchars($_POST['Empresa'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Industria'])) {   $Cadena .= '<br/>Industria:'.htmlspecialchars($_POST['Industria'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Telefono'])) {    $Cadena .= '<br/>Teléfono:'.htmlspecialchars($_POST['Telefono'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Email'])) {       $Cadena .= '<br/>Email corporativo:'.htmlspecialchars($_POST['Email'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Proyectos'])) {   $Cadena .= '<br/>Proyectos:'.htmlspecialchars($_POST['Proyectos'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Duracion'])) {    $Cadena .= '<br/>Duración:'.htmlspecialchars($_POST['Duracion'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Desafios'])) {    $Cadena .= '<br/>Desafíos:'.htmlspecialchars($_POST['Desafios'], ENT_QUOTES, 'UTF-8');}

        /************************************************/
        //se genera el POST
        $arrData = [
            'Hacia'   => 'contacto@deimoscorp.cl',
            'Asunto'  => 'Contacto Web',
            'Mensaje' => $Cadena,
        ];
        /******************************/
        //Se genera la query
        $query = [
            'data'      => 'Asunto,Hacia,Mensaje',
            'template'  => 1,
            'Post'      => $arrData,
        ];
        /******************************/
        //Datos del correo
        $UserData = [
            'Sistema_IMGLogo'   => '',
            'Sistema_Direccion' => ConfigAPP::SOFTWARE['Direccion1'],
            'Sistema_Email'     => ConfigAPP::SOFTWARE['Email'],
            'Social_X'          => ConfigAPP::SOFTWARE['LinkTwitter'],
            'Social_Facebook'   => ConfigAPP::SOFTWARE['LinkFacebook'],
            'Social_Instagram'  => ConfigAPP::SOFTWARE['LinkInstagram'],
            'Social_Linkedin'   => ConfigAPP::SOFTWARE['LinkLinkedin'],
            'baseUrl'           => $f3->get('BASE')
        ];

        //Ejecuto la query
        echo $this->Base_SMTPMail($f3, $query, $UserData);
    }

    /******************************************************************************/
    //Pagina de error
    public function error404($f3){

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Página de error',
            'PageDescription' => 'Página de error',
            'PageAuthor'      => ConfigAPP::SOFTWARE['SoftwareName'],
            'PageKeywords'    => ConfigAPP::SOFTWARE['SoftwareName'],
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/error404.php'); // pagina
    }

    /******************************************************************************/
    //Pagina de error
    public function SiteData(){

        /******************************/
        //Se agregan datos
        $SiteData = [
            /************ Datos basicos del sitio ************/
            'Titulo'              => ConfigAPP::SOFTWARE['Titulo'],
            'SoftName'            => ConfigAPP::SOFTWARE['SoftName'],
            'Slogan'              => ConfigAPP::SOFTWARE['Slogan'],
            'Descripcion'         => ConfigAPP::SOFTWARE['Descripcion'],
            'Autor'               => ConfigAPP::SOFTWARE['Autor'],
            'Keywords'            => ConfigAPP::SOFTWARE['Keywords'],
            'URL'                 => ConfigAPP::SOFTWARE['URL'],
            'Domain'              => ConfigAPP::SOFTWARE['Domain'],
            'Preview'             => ConfigAPP::SOFTWARE['Preview'],
            'Direccion'           => ConfigAPP::SOFTWARE['Direccion'],
            'Direccion1'          => ConfigAPP::SOFTWARE['Direccion1'],
            'Direccion2'          => ConfigAPP::SOFTWARE['Direccion2'],
            'FonoPrint1'          => ConfigAPP::SOFTWARE['FonoPrint1'],
            'FonoPrint2'          => ConfigAPP::SOFTWARE['FonoPrint2'],
            'FonoCall1'           => ConfigAPP::SOFTWARE['FonoCall1'],
            'FonoCall2'           => ConfigAPP::SOFTWARE['FonoCall2'],
            'Email'               => ConfigAPP::SOFTWARE['Email'],

            /************ Redes sociales ************/
            'LinkTwitter'         => ConfigAPP::SOFTWARE['LinkTwitter'],
            'LinkFacebook'        => ConfigAPP::SOFTWARE['LinkFacebook'],
            'LinkLinkedin'        => ConfigAPP::SOFTWARE['LinkLinkedin'],
            'LinkInstagram'       => ConfigAPP::SOFTWARE['LinkInstagram'],
            'LinkYoutube'         => ConfigAPP::SOFTWARE['LinkYoutube'],

            /************ Enlaces columna 1 ************/
            'Col1_Title'          => ConfigAPP::SOFTWARE['Col1_Title'],
            'Col1_Link1_Title'    => ConfigAPP::SOFTWARE['Col1_Link1_Title'],
            'Col1_Link1_Link'     => ConfigAPP::SOFTWARE['Col1_Link1_Link'],
            'Col1_Link2_Title'    => ConfigAPP::SOFTWARE['Col1_Link2_Title'],
            'Col1_Link2_Link'     => ConfigAPP::SOFTWARE['Col1_Link2_Link'],
            'Col1_Link3_Title'    => ConfigAPP::SOFTWARE['Col1_Link3_Title'],
            'Col1_Link3_Link'     => ConfigAPP::SOFTWARE['Col1_Link3_Link'],
            'Col1_Link4_Title'    => ConfigAPP::SOFTWARE['Col1_Link4_Title'],
            'Col1_Link4_Link'     => ConfigAPP::SOFTWARE['Col1_Link4_Link'],
            'Col1_Link5_Title'    => ConfigAPP::SOFTWARE['Col1_Link5_Title'],
            'Col1_Link5_Link'     => ConfigAPP::SOFTWARE['Col1_Link5_Link'],
            'Col1_Link6_Title'    => ConfigAPP::SOFTWARE['Col1_Link6_Title'],
            'Col1_Link6_Link'     => ConfigAPP::SOFTWARE['Col1_Link6_Link'],
            /************ Enlaces columna 2 ************/
            'Col2_Title'          => ConfigAPP::SOFTWARE['Col2_Title'],
            'Col2_Link1_Title'    => ConfigAPP::SOFTWARE['Col2_Link1_Title'],
            'Col2_Link1_Link'     => ConfigAPP::SOFTWARE['Col2_Link1_Link'],
            'Col2_Link2_Title'    => ConfigAPP::SOFTWARE['Col2_Link2_Title'],
            'Col2_Link2_Link'     => ConfigAPP::SOFTWARE['Col2_Link2_Link'],
            'Col2_Link3_Title'    => ConfigAPP::SOFTWARE['Col2_Link3_Title'],
            'Col2_Link3_Link'     => ConfigAPP::SOFTWARE['Col2_Link3_Link'],
            'Col2_Link4_Title'    => ConfigAPP::SOFTWARE['Col2_Link4_Title'],
            'Col2_Link4_Link'     => ConfigAPP::SOFTWARE['Col2_Link4_Link'],
            'Col2_Link5_Title'    => ConfigAPP::SOFTWARE['Col2_Link5_Title'],
            'Col2_Link5_Link'     => ConfigAPP::SOFTWARE['Col2_Link5_Link'],
            'Col2_Link6_Title'    => ConfigAPP::SOFTWARE['Col2_Link6_Title'],
            'Col2_Link6_Link'     => ConfigAPP::SOFTWARE['Col2_Link6_Link'],

        ];

        //Devuelvo datos
        return $SiteData;
    }

    /******************************************************************************/
    //Pagina de error
    public function Hero(){

        /******************************/
        //Se agregan datos
        $Hero = [
            'Items'  => [
                [
                    'IMG'       => 'carousel-1.jpeg',
                    'Titulo'    => 'El Control Total de su Recurso Hídrico, Sin Complicaciones',
                    'Subtitulo' => 'Telemetría Inteligente: Cumplimiento DGA y Gestión Hídrica con Cero Mantenimiento.',
                    'Butons'    => [
                        ['Modal' => '', 'Link' => 'solicitud', 'Texto' => 'Solicitar Asesoría', 'class' => 'btn btn-primary py-3 px-5 animated slideInRight',],
                    ],
                ],
                [
                    'IMG'       => 'carousel-2.jpeg',
                    'Titulo'    => 'Liderando la Transformación Digital del Agua',
                    'Subtitulo' => 'Telemetría de Alta Precisión: Garantice su Cumplimiento DGA y Optimice su Gestión Hídrica sin Obras Complejas.',
                    'Butons'    => [],
                ],
            ],
        ];

        //Devuelvo datos
        return $Hero;
    }

    /******************************************************************************/
    //Pagina de error
    public function Footer(){

        /******************************/
        //Se agregan datos
        $Footer = [
            'Titulo'     => 'Contáctanos',
            'Subtitulo'  => 'Mantente en contacto con nosotros',
            'FonoPrint1' => ConfigAPP::SOFTWARE['FonoPrint1'],
            'FonoPrint2' => ConfigAPP::SOFTWARE['FonoPrint2'],
            'FonoCall1'  => ConfigAPP::SOFTWARE['FonoCall1'],
            'FonoCall2'  => ConfigAPP::SOFTWARE['FonoCall2'],
            'Email'      => ConfigAPP::SOFTWARE['Email'],
            'Direccion'  => ConfigAPP::SOFTWARE['Direccion'],
            'Industria'  => [
                ['Valor'  => 'Construcción',],
                ['Valor'  => 'Retail',],
                ['Valor'  => 'Servicios',],
                ['Valor'  => 'Educación',],
                ['Valor'  => 'Manufactura',],
                ['Valor'  => 'Tecnología',],
                ['Valor'  => 'Otra',],
            ],
            'Proyectos'  => [
                ['Valor'  => '1-5',],
                ['Valor'  => '6-10',],
                ['Valor'  => '11-20',],
                ['Valor'  => '21-50',],
                ['Valor'  => '50+',],
            ],
            'Duracion'  => [
                ['Valor'  => 'Inmediato',],
                ['Valor'  => '1-2 meses',],
                ['Valor'  => '3-6 meses',],
                ['Valor'  => 'Solo exploración',],
            ],
        ];

        //Devuelvo datos
        return $Footer;
    }

}
