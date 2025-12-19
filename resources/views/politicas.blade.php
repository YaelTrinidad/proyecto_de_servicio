@extends('layouts.app')

@section('title', 'Políticas - INGÉNESIS')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>📜 POLÍTICAS</h1>
        <p style="font-size: 1.2em; margin-top: 10px;">Lineamientos y buenas prácticas editoriales</p>
    </div>
</div>

<section class="container">
    <!-- Lineamientos -->
    <div class="content-section">
        <h2>1. Lineamientos y buenas prácticas editoriales</h2>
        <p>
            Estos lineamientos hacen referencia a las políticas de buenas prácticas editoriales 
            del Comité de Ética de las Publicaciones (COPE por sus siglas en inglés) y están 
            disponibles en: 
            <a href="http://publicationethics.org/resources/guidelines" target="_blank" style="color: #C85A1F;">
                http://publicationethics.org/resources/guidelines
            </a>
        </p>
        
        <h3>1.1.- Del Consejo Editorial</h3>
        <p>
            Estará formado por investigadores destacados nacionales e internacionales en el campo 
            de las ciencias en ingeniería, ciencias químicas y ciencias sociales. Personas 
            ampliamente reconocidas en su gremio que estén dispuestas a cooperar en el mejoramiento 
            de la calidad de la revista y que aseguren la pluralidad de la revista en el sentido 
            temático e institucional. Su interés primordial debe ser mejorar la calidad de la revista.
        </p>
        
        <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #C85A1F;">
            <h4 style="color: #C85A1F; margin-bottom: 10px;">Objetivo</h4>
            <p style="margin-bottom: 15px;">
                Vigilar el funcionamiento de la revista de manera que cumple con la visión, misión 
                y objetivos con los que está comprometida.
            </p>
            
            <h4 style="color: #C85A1F; margin-bottom: 10px;">Atribuciones</h4>
            <ul style="margin-left: 20px;">
                <li>Formular recomendaciones de la política editorial.</li>
                <li>Evaluar anualmente los resultados o avances a solicitud del editor y entregar un informe.</li>
                <li>Colaborar en las labores del editor cuando lo solicite con una primera lectura de 
                    manuscritos correspondientes a su área de conocimiento, juzgar su pertinencia para la 
                    revista y, en su caso, sugerir árbitros.</li>
                <li>Proponer iniciativas que permitan mejorar la calidad de la revista.</li>
                <li>Analizar colaboraciones y convenios con otros organismos de investigación o de servicios.</li>
                <li>Para el cumplimiento de sus funciones, el comité editorial se comunicará por correo 
                    electrónico y, en caso necesario, participará en videoconferencias.</li>
            </ul>
        </div>
    </div>
    
    <!-- Declaración de Privacidad -->
    <div class="content-section" style="background: #f8f9fa;">
        <h2>2.- Declaración de privacidad</h2>
        <p>
            Los nombres y las direcciones de correo electrónico introducidos en esta revista se 
            usarán exclusivamente para los fines establecidos en ella y no se proporcionarán a 
            terceros o para su uso con otros fines.
        </p>
    </div>
    
    <!-- Código de Ética -->
    <div class="content-section">
        <h2>3.- Código de ética</h2>
        
        <h3>3.1.- Ética del editor</h3>
        <ul>
            <li>Es responsable de todo lo que se publique en ella y está dispuesta a publicar 
                correcciones, aclaraciones y retractaciones cuando sea necesario.</li>
            <li>El proceso de evaluación está definido y descrito claramente en la sección de 
                <a href="{{ route('proceso-evaluacion') }}" style="color: #C85A1F;">Política editorial; 
                Proceso de evaluación; Descripción del proceso</a>, en el sitio web.</li>
            <li>La decisión del editor de aceptar o rechazar un trabajo para su publicación se basa 
                únicamente en la importancia del artículo, la originalidad, la claridad y la pertinencia 
                que el trabajo represente para la revista. Para tomar esta decisión, se apoya en las 
                evaluaciones de los árbitros o revisores.</li>
            <li>Dado que el proceso de evaluación tiene la política de "doble ciego", la 
                <strong>revista INGÉNESIS</strong> se compromete a respetar la confidencialidad de la 
                identidad tanto de autores como de revisores.</li>
            <li>La <strong>revista INGÉNESIS</strong> está comprometida con la transparencia de los 
                procesos y debe informar oportunamente a los autores el estado o etapa del proceso en 
                que se encuentra su manuscrito y la decisión final derivada de las resoluciones del 
                dictamen. Evalúa los manuscritos y su contenido intelectual sin distinción de etnicidad, 
                género, orientación sexual, creencias religiosas, origen étnico, nacionalidad o la 
                filosofía política de los autores.</li>
            <li>Asimismo, guardará confidencialidad respecto de cualquier tipo de documentación, 
                información o proceso que se genere o intercambie, se sujetará en lo que resulte 
                aplicable a la Ley General de Transparencia y Acceso a la Información Pública 
                Gubernamental y su Reglamento de Transparencia, Acceso a la Información Pública, 
                así como al <strong>Código de Conducta del Tecnológico Nacional de México</strong> 
                publicado en la plataforma del Tecnológico Nacional de México el 3 de octubre del 2025.</li>
            <li>Todo el material inédito dado a conocer en un manuscrito recibido es confidencial y 
                no podrá utilizarse en investigaciones personales de un editor, sin el consentimiento 
                expreso y por escrito del autor. La información privilegiada o las ideas obtenidas a 
                través de la revisión por pares son confidenciales y no se utilizarán para obtener 
                ventajas personales.</li>
            <li>Tomará decisiones justas e imparciales para garantizar un proceso de revisión por pares 
                justo y apropiado.</li>
        </ul>
        
        <h3>3.2.- Ética de los autores</h3>
        <p>
            Cualquier trabajo remitido debe ser una creación original del o los autores y no debe haber 
            sido publicado anteriormente, ni estar pendiente de arbitraje y/o publicación en ningún otro 
            medio, impreso o electrónico, según las instrucciones publicadas en el sitio web. Se 
            considerará a un trabajo como previamente publicado cuando ocurra cualquiera de las 
            siguientes situaciones:
        </p>
        
        <ul>
            <li><strong>Cuando el texto completo haya sido publicado.</strong></li>
            <li><strong>Cuando fragmentos extensos de materiales previamente publicados formen parte 
                del texto enviado a la revista.</strong></li>
            <li><strong>Cuando el trabajo sometido a la revista esté contenido en memorias publicadas 
                en extenso.</strong></li>
        </ul>
        
        <p style="margin-top: 20px;">
            Estos criterios se refieren a publicaciones previas en forma impresa o digital, y en 
            cualquier idioma.
        </p>
        
        <p>
            Los autores se comprometen a no someter su manuscrito de manera simultánea en más de una 
            revista para evaluación y a que el trabajo presentado no contenga material ilegal y/o partes 
            seleccionadas de otros documentos científicos (del propio autor o de otro) que deben estar 
            correctamente citadas, no vulnerar ningún derecho y no deben constituir más del 30% del 
            contenido del artículo.
        </p>
        
        <p>
            El plagio en todas sus formas constituye una conducta no ética y es inaceptable. En 
            consecuencia, cualquier manuscrito que incurra en plagio será eliminado y no considerado 
            para su publicación.
        </p>
        
        <div style="background: #fff3cd; padding: 20px; border-radius: 8px; border-left: 4px solid #ffc107; margin: 20px 0;">
            <p style="margin: 0;">
                <strong>⚠️ Importante:</strong> En caso de que se descubra el plagio de un artículo 
                publicado, dicho artículo permanecerá publicado con la leyenda "Retractado por plagio" 
                en cualquier medio electrónico (sitio web, índices, semilleros, etcétera). Si el artículo 
                es aceptado para su publicación, pero se descubre como publicado previamente en otro 
                medio, se cancelará la publicación en la revista INGÉNESIS.
            </p>
        </div>
        
        <p>
            Los autores deben asegurar la autoría del artículo sometido; todos los autores deben haber 
            trabajado en el desarrollo de la investigación, por lo que entienden y aceptan que no existe 
            la posibilidad de eliminación, aumento o sustitución de autores por ninguna circunstancia, 
            una vez iniciado el proceso.
        </p>
        
        <p>
            Los autores asumen la responsabilidad de todo el contenido del trabajo remitido, de sus 
            experimentos y de la repetibilidad de los mismos. Todos los autores deben aprobar la versión 
            final del artículo. Todas las fuentes de apoyo financiero para el proyecto deben ser reveladas 
            en el manuscrito.
        </p>
        
        <p>
            Los autores deben declarar el uso de inteligencia artificial (IA) y tecnologías asistidas por 
            IA en sus manuscritos, así como de respectiva cita o referencia. Declarar el uso de estas 
            tecnologías promueve la transparencia y la confianza entre autores, lectores, revisores, 
            editores y colaboradores, y facilita el cumplimiento de los términos de uso de la herramienta 
            o tecnología pertinente.
        </p>
        
        <h3>3.3.- Ética de los revisores</h3>
        <p>
            Cualquier manuscrito recibido para su revisión debe ser tratado como documento confidencial. 
            No se debe mostrar o discutir con otros expertos, excepto con autorización del editor. En 
            caso de no poder evaluarlo y si puede sugerir otro revisor, debe hacerlo directamente a la 
            revista INGÉNESIS y eliminar cualquier copia (impresa y/o digital) del documento.
        </p>
        
        <p>
            Todo revisor seleccionado debe notificar al editor, en el menor tiempo posible, si está 
            calificado para revisar la investigación de un manuscrito o si no está en posibilidad de 
            hacerlo.
        </p>
        
        <p>
            Se comprometen a informar sobre cualquier conducta no ética por parte de los autores y señalar 
            toda la información que pueda sustentar el rechazo de la publicación de los artículos; se 
            deben conducir de manera objetiva. Toda crítica personal al autor es inapropiada y se 
            considera no ética. Los revisores deben expresar sus puntos de vista con claridad y con 
            argumentos válidos.
        </p>
        
        <p>
            Ningún material inédito dado a conocer en un manuscrito enviado podrá utilizarse en 
            investigaciones personales de un revisor, sin el consentimiento expreso y por escrito del 
            autor. Toda información privilegiada o las ideas obtenidas a través de la revisión por pares 
            deben ser confidenciales y no se utilizarán para obtener ventajas personales. Los revisores 
            no deben evaluar los manuscritos en los que tienen conflicto de intereses.
        </p>
    </div>
    
    <!-- Política de Calidad -->
    <div class="content-section" style="background: #f8f9fa;">
        <h2>4.- Política de calidad</h2>
        <p>
            Cualquier manuscrito recibido para su revisión debe ser tratado como documento confidencial. 
            No se debe mostrar o discutir con otros expertos, excepto con autorización del editor. En 
            caso de no poder evaluarlo y si puede sugerir otro revisor, debe hacerlo directamente a la 
            revista INGÉNESIS y eliminar cualquier copia (impresa y/o digital) del documento.
        </p>
        
        <p>
            Todo revisor seleccionado debe notificar al editor, en el menor tiempo posible, si está 
            calificado para revisar la investigación de un manuscrito o si no está en posibilidad de hacerlo.
        </p>
        
        <p>
            Se comprometen a informar sobre cualquier conducta no ética por parte de los autores y señalar 
            toda la información que pueda sustentar el rechazo de la publicación de los artículos; se deben 
            conducir de manera objetiva. Toda crítica personal al autor es inapropiada y se considera no 
            ética. Los revisores deben expresar sus puntos de vista con claridad y con argumentos válidos.
        </p>
        
        <p>
            Ningún material inédito dado a conocer en un manuscrito enviado podrá utilizarse en 
            investigaciones personales de un revisor, sin el consentimiento expreso y por escrito del 
            autor. Toda información privilegiada o las ideas obtenidas a través de la revisión por pares 
            deben ser confidenciales y no se utilizarán para obtener ventajas personales. Los revisores 
            no deben evaluar los manuscritos en los que tienen conflicto de intereses.
        </p>
    </div>
    
    <!-- Acceso Abierto -->
    <div class="content-section">
        <h2>5.- Política de acceso abierto</h2>
        <p>Los autores/as que publiquen en la revista INGÉNESIS aceptan las siguientes condiciones:</p>
        
        <ul>
            <li>De acuerdo con la legislación de derechos de autor, reconoce y respeta el derecho moral 
                de los autores/as, así como la titularidad del derecho patrimonial, el cual será cedido 
                a la revista para su difusión en acceso abierto.</li>
            <li>No realiza cargos a los autores por enviar y procesar artículos para su publicación.</li>
            <li>Todos los textos publicados por la revista <strong>INGÉNESIS</strong> —sin excepción— 
                se distribuyen amparados bajo la 
                <a href="https://creativecommons.org/licenses/by-nc/4.0/deed.es" target="_blank" style="color: #C85A1F;">
                    licencia Creative Commons 4.0 Atribución-No Comercial (CC BY-NC 4.0 Internacional)
                </a>, 
                que permite a terceros utilizar lo publicado siempre que mencionen la autoría del trabajo 
                y a la primera publicación en esta revista.</li>
            <li>Los autores pueden realizar otros acuerdos contractuales independientes y adicionales 
                para la distribución no exclusiva de la versión del artículo publicado en la revista 
                <strong>INGÉNESIS</strong> (por ejemplo, incluirlo en un repositorio institucional o 
                darlo a conocer en otros medios en papel o electrónicos), siempre que indiquen clara y 
                explícitamente que el trabajo se publicó por primera vez en la revista 
                <strong>INGÉNESIS.</strong></li>
            <li>Para todo lo anterior, los autores deben remitir el formato de carta-cesión de la 
                propiedad de los derechos de la primera publicación debidamente requisitado y firmado 
                por los autores. Este formato debe ser remitido en archivo PDF al correo: CORREO DE LA 
                REVISTA INGÉNESIS.</li>
        </ul>
    </div>
    
    <!-- Política Antiplagio -->
    <div class="content-section" style="background: linear-gradient(135deg, #E62B1E 0%, #C52517 100%); color: white;">
        <h2 style="color: white; border-bottom-color: white;">6.- Política antiplagio</h2>
        <p>
            La revista INGÉNESIS rechaza cualquier conducta que pueda considerarse como plagio, tales 
            como presentar manuscritos de otros autores o de los mismos autores (autoplagio). Por esta 
            razón, todos los manuscritos presentados son revisados con herramientas de software para la 
            detección de posibles casos de plagio. Dicha revisión se realiza en diferentes momentos de 
            la evaluación (al recibir el manuscrito, durante el arbitraje y previo a la publicación en 
            caso de que el manuscrito sea aprobado).
        </p>
        
        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 8px; margin-top: 20px;">
            <p style="margin: 0;">
                Los autores deben citar apropiadamente la información obtenida de otras fuentes, incluso 
                si se trata de investigaciones propias que ya hayan sido publicadas. Los manuscritos 
                presentados deben contener información original en al menos 75% de su contenido; no deben 
                haber sido publicados ni estar en proceso de evaluación o publicación por escrito en ningún 
                otro medio (impreso o digital), ni en ningún otro idioma.
            </p>
        </div>
    </div>
    
    <!-- Metas y Alcance -->
    <div class="content-section">
        <h2>7.- Metas y alcance</h2>
        
        <h3>Metas</h3>
        <ul>
            <li>Lograr cada día mayor visibilidad de los artículos publicados.</li>
            <li>Elevar la calidad del servicio que la revista presta a los autores.</li>
            <li>Asegurar la eficacia y la mejora continua del servicio.</li>
            <li>Posicionarse en el mediano plazo como una revista de alto impacto.</li>
        </ul>
        
        <h3>Alcance</h3>
        <ul>
            <li>Ingresar a más índices y repositorios.</li>
            <li>Asegurar que cada manuscrito recibido sea evaluado.</li>
            <li>Facilitar el acceso de los autores a la información respecto a instrucciones, estado 
                de un manuscrito y la resolución de la evaluación por pares.</li>
            <li>Mantener el tiempo de evaluación de manuscritos en un lapso menor a seis meses, a fin 
                de que los resultados logrados por los autores se publiquen lo más pronto posible.</li>
            <li>Publicar los manuscritos aceptados respetando la idea original del autor.</li>
            <li>Publicar los manuscritos aceptados en un plazo máximo de seis meses a partir de la 
                fecha del dictamen de aceptación.</li>
        </ul>
    </div>
</section>
@endsection
