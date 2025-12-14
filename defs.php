<?php 

$seaces = json_decode('
    [
  {
    "Descripcion": "implementacion del centro de informacion e investigacion ambiental para el desarrollo regional sostenible (ciiaders) camioneta 4 x 4 - unasam",
    "Entidad": "UNIVERSIDAD NACIONAL SANTIAGO ANTUNEZ DE MAYOLO (UNSAM)",
    "Tipo": "ADS",
    "ValorRef": "105,259.80",
    "Convocatoria": "18/11/2023",
    "Consultas": "-",
    "PrePro": "21/11/2023"
  },
  {
    "Descripcion": "elaboracion programa de adecuacion y manejo ambiental (pama)",
    "Entidad": "SEGURO SOCIAL DE SALUD (ESSALUD)",
    "Tipo": "AMC",
    "ValorRef": "29,450.00",
    "Convocatoria": "21/11/2023",
    "Consultas": "22/11/2023",
    "PrePro": "05/12/2023"
  },
  {
    "Descripcion": "adquisicion de combustible diesel b5 para la gerencia de desarrollo social y ambiental, area de limpieza publica y la gerencia de desarrollo economico, area de serenazgo",
    "Entidad": "MUNICIPALIDAD DISTRITAL DE EL TAMBO ()",
    "Tipo": "ADS",
    "ValorRef": "150,034.50",
    "Convocatoria": "21/11/2023",
    "Consultas": "-",
    "PrePro": "22/11/2023"
  },
  {
    "Descripcion": "adquisicion de alfombra",
    "Entidad": "MINISTERIO PUBLICO (MP)",
    "Tipo": "AMC",
    "ValorRef": "24,264.16",
    "Convocatoria": "21/11/2023",
    "Consultas": "-",
    "PrePro": "23/11/2023"
  },
  {
    "Descripcion": "adquisicion de tacho de acero inoxidable",
    "Entidad": "MINISTERIO PUBLICO (MP)",
    "Tipo": "ADS",
    "ValorRef": "189,860.00",
    "Convocatoria": "21/11/2023",
    "Consultas": "22/11/2023",
    "PrePro": "06/12/2023"
  },
  {
    "Descripcion": "implementacion del centro de informacion e investigacion ambiental para el desarrollo regional sostenible (ciiaders) equipos de calidad ambiental - unasam",
    "Entidad": "UNIVERSIDAD NACIONAL SANTIAGO ANTUNEZ DE MAYOLO (UNSAM)",
    "Tipo": "LP",
    "ValorRef": "494,704.87",
    "Convocatoria": "02/11/2023",
    "Consultas": "23/11/2023",
    "PrePro": "06/12/2023"
  },
  {
    "Descripcion": "adq. modulos material bibliografico para implementacion de bibliotecas de las i.e. nivel inicial, prim. y secund. en el marco del proy.: fortalecimiento de las capacidades cult. e implement. con equipos y mod educ a las inst educativas de la prov de atalaya",
    "Entidad": "MUNICIPALIDAD PROVINCIAL DE ATALAYA - RAYMONDI ()",
    "Tipo": "LP",
    "ValorRef": "489,814.52",
    "Convocatoria": "27/10/2023",
    "Consultas": "28/10/2023",
    "PrePro": "25/11/2023"
  },
  {
    "Descripcion": "equipos biomedicos",
    "Entidad": "GOBIERNO REGIONAL DE CUSCO - HOSPITAL REGIONAL CUS ()",
    "Tipo": "LP",
    "ValorRef": "1,165,270.17",
    "Convocatoria": "03/11/2023",
    "Consultas": "04/11/2023",
    "PrePro": "05/12/2023"
  },
  {
    "Descripcion": "equipos",
    "Entidad": "GOBIERNO REGIONAL DE CAJAMARCA - GERENCIA SUB REGIONAL",
    "Tipo": "AMC",
    "ValorRef": "26,565.00",
    "Convocatoria": "10/11/2023",
    "Consultas": "-",
    "PrePro": "23/11/2023"
  },
  {
    "Descripcion": "equipos contadores de neutrones",
    "Entidad": "INSTITUTO PERUANO DE ENERGIA NUCLEAR (IPEN)",
    "Tipo": "AMC",
    "ValorRef": "47,005.19",
    "Convocatoria": "22/11/2023",
    "Consultas": "-",
    "PrePro": "23/11/2023"
  },
  {
    "Descripcion": "adquisicion de maquinarias y equipos de cocina para comfases",
    "Entidad": "MARINA DE GUERRA DEL PERU (MGP)",
    "Tipo": "ADS",
    "ValorRef": "176,876.00",
    "Convocatoria": "15/11/2023",
    "Consultas": "16/11/2023",
    "PrePro": "29/11/2023"
  }
] ' , true);

$$aduanas = json_decode('
[
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "MUESTREADOR DE AIRE (220VAC) ECOTECH MODELO:HIVOL3000, INCLUYE SUS PROPIOS COMPONENTES: ENTRADA SELECTIVA PARA PM10, ENTRADA SELECTIVA PARA PM2.5, MANOMETRO DE TUBO U DWYER, MUESTRADOR DE PARTICULAS DE ALTO Y BAJO VOLUMEN, CODIGO NO. ECO-HVS3000",
    "Fob": "7,400.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-25",
    "DescripcionPartida": "DEMAS INSTRUMENTOS Y APARATOS PARA ANALISIS FISICOS O QUIMICOS"
  },
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "MUESTRADOR DE PARTICULAS ECOTECH MODELO:MICROVOL, INCLUYE SUS PROPIOS COMPONENTES: ADAPTADOR PARA CONVERTIR ENTRADA DE PM10 A, ENTRADA DE PM2.5 (P/N ECO-MIC1000025), PACK DE BATERIAS (12VDC) PARA USO CON EL MICROVOL 1100, CARGADOR DE BATERIA, ENTRADA DE VOLTAJE DE 3 ETAPAS, MUESTRADOR DE PARTICULAS DE BAJO VOLUMEN // CODIGO NO. ECO-MIC1100",
    "Fob": "6,410.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-25",
    "DescripcionPartida": "DEMAS INSTRUMENTOS Y APARATOS PARA ANALISIS FISICOS O QUIMICOS"
  },
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "CELDA DE HIDRUROS ACONDICIONADA GBC MODELO:S/M, 40-0048-00, ACCESORIO GENERADOR DE HIDRUROS MODELO HG3000",
    "Fob": "424.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-18",
    "DescripcionPartida": "PARTES Y ACCESORIOS PARA LOS DEMAS INSTRUMENTOS Y APARATOS DE LA PARTIDA"
  },
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "MANTO DE CALENTAMIENTO ELECTRICO GBC MODELO:S/M, 97-2088-00, ACCESORIO CALENTADOR ELECTRICO CON CELDA DE UN EQUIPO",
    "Fob": "1,429.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-18",
    "DescripcionPartida": "PARTES Y ACCESORIOS PARA LOS DEMAS INSTRUMENTOS Y APARATOS DE LA PARTIDA"
  },
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "VIAL DE MUESTRA 2ML GBC MODELO:S/M, 99-0022-00, EN HORNO DE GRAFITO DE UN EQUIPO ESPECTROFOTOMETRO, VENTANA DE CUARZO GBC",
    "Fob": "63.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-18",
    "DescripcionPartida": "LOS DEMAS MANUFACTURAS DE PLASTICO"
  },
  {
    "Empresa": "REPRESENTACION",
    "Descripcion": "MODELO:S/M, 40-0013-00, UN EQUIPO DE ESPECTROFOTOMETRO DE ABSORCION",
    "Fob": "66.00",
    "Pais": "AUSTRALIA",
    "Fecha": "2023-11-18",
    "DescripcionPartida": "ARTICULOS DE CUARZO O DE OTRAS SILICES FUNDIDOS"
  }
]' , true);

?>