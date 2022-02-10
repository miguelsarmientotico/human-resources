#!/bin/bash

orden=(\
  Archivos \
  CargoLaborales \
  Dependencias \
  DocumentoIdentidades \
  DocumentoLegajos \
  Estudios \
  Familias \
  Grados \
  Historiales \
  Idiomas \
  InfoDirecciones \
  InfoDiscapacidades \
  InfoIdiomas \
  InfoLicencias \
  InformacionRoles \
  Instituciones \
  Personas \
  PersonalRegistros \
  Reconocimientos \
  Roles \
  RolInformacionDocumentoLegajos \
  TipoCategorias \
  TipoDiscapacidades \
  TipoDocumentos \
  TipoDocumentoLegajos \
  TipoFamilias \
  TipoInstituciones \
  TipoLicencias \
  TipoPeriodos\
  TipoReconocimientos \
  Ubigeos \
)
for element in "${orden[@]}"
do
  mkdir ./$element/
  cp ./*.vue ./$element/
done
