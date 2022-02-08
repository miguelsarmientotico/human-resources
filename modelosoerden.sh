#!/bin/bash
numeromes=1
numerodia=1
numerohora=0

orden=(\
  ###
  create_dependencias \
  create_cargo_laborales \
  create_tipo_periodos \
  create_historiales \
  ###
  create_grados \
  create_tipo_instituciones \
  create_ubigeo \
  create_instituciones \
  create_estudios \
  create_informacion_roles \
  ###datos legajo
  create_tipo_documento_legajos \
  create_tipo_documento_archivos \
  create_mimes \
  create_roles \
  create_archivos \
  create_documento_legajos \
  ###info adicional
  create_info_direcciones \
  ###familias
  create_tipo_familiares \
  create_tipo_documentos \
  create_documento_identidades \
  ###personas
  create_personas \
  create_familias \
  ###rol info doc legajo
  create_rol_informacion_documento_legajos \
  #####
  create_idiomas \
  create_tipo_discapacidades \
  create_tipo_licencias \
  create_tipo_reconocimientos \
  create_info_idiomas \
  create_info_discapacidades \
  create_info_licencias \
  create_reconocimientos \
  create_personal_registros \
  #####
)
echo 
for element in "${orden[@]}"
do
  files=( $( ls $1 | grep $element ) )
  ((numerohora++))
  if (( $numerohora > 24 )) 
  then
    ((numerodia++));
    numerohora=1;
  fi
  if (( $numerodia > 30 )) 
  then
    ((numeromes++));
    numerodia=1;
    numerohora=1;
  fi
  mv $1\/${files} $1\/${files:0:5}`printf %02d $numeromes`_`printf %02d $numerodia`_`printf %02d $numerohora`${files:13}
done
