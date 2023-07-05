#!/bin/bash
modelos=(\
  TempInfoCv \
  TempCvDatoPersonal \
  TempCvEstudio \
  TempCvExpDocencia \
  TempCvExpCargo \
  TempCvExpExterna \
  TempCvExpReconocimiento \
  TempCvExpPublicacion \
  TempCvExpEventoProfesional \
  TempCvExpEventoSocial \
  InfoCv \
  CvDatoPersonal \
  CvEstudio \
  CvExpDocencia \
  CvExpCargo \
  CvExpExterna \
  CvExpReconocimiento \
  CvExpPublicacion \
  CvExpEventoProfesional \
  CvExpEventoSocial \
)
for element in "${modelos[@]}"
do
  php artisan make:model $element --all
done
