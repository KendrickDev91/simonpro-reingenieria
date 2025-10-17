<?php 
			14:57:06 ; 16-05-2012 ; 192.168.2.90 ; save_columnas_GRAL ; root ;[ ERROR:GENERADORRERPORTES001 ] No se pudo insertar los datos introducidos[][INSERT INTO columnas_reporte(cor_cre_cod,cor_nom,cor_tit,cor_tip,cor_vis,cor_vib,cor_sql,cor_ord,cor_sco,cor_fun,cor_gru) VALUES(5,"pro_nom","Nombre Proyecto","normal",1,0,"",3,"","NONE",0)]  ; DATOS[funcion_of_change=xajax_changeContenidoGeneradorReportes::nombre_formulario=frm_generador::controlar_cor_nom=Campo SQL::controlar_cor_tit=Titulo::controlar_cor_tip=Formato::controlar_cor_vis=Columna Visible::controlar_cor_vib=Busqueda Visible::controlar_cor_ord=Orden::controlar_cor_gru=Agrupación::nombre_c=cor_cod::nombre_t=Vm0weGQxSXhWWGhVYmtwUFZtMW9WbFl3WkRSV01XeHlXa2M1VlUxV2JETldNakZIVjJ4YWMySkVUbGRpUmtwSVdWWmFZV1JIVWtWV2JGWlhZa2hDZVZkV1VrSmxSMDUwVTJ0V1dHSkdjRTlaYlhSTFVsWlplRmR0UmxkTlZuQlhWRlpXVjJGSFZuRlJWR3M5::cor_cre_cod=5::cor_nom=pro_nom::cor_tit=Nombre Proyecto::cor_tip=normal::cor_vis=1::cor_vib=0::cor_sql=::cor_ord=3::cor_sco=::cor_fun=NONE::cor_gru=0::]
		14:57:53 ; 16-05-2012 ; 192.168.2.90 ; save_columnas_GRAL ; root ;[ ERROR:GENERADORRERPORTES002 ] No se pudo actualizar los datos introducidos[][UPDATE columnas_reporte SET cor_cod=44,cor_cre_cod=5,cor_nom="pro_cmp_cod",cor_tit="Componente",cor_tip="normal",cor_vis=1,cor_vib=1,cor_sql="",cor_ord=4,cor_sco="select cmp_cod,cmp_nom from componente",cor_fun="NONE",cor_gru=0 WHERE cor_cod=44]  ; DATOS[funcion_of_change=xajax_changeContenidoGeneradorReportes::nombre_formulario=frm_generador::controlar_cor_nom=Campo SQL::controlar_cor_tit=Titulo::controlar_cor_tip=Formato::controlar_cor_vis=Columna Visible::controlar_cor_vib=Busqueda Visible::controlar_cor_ord=Orden::controlar_cor_gru=Agrupación::cor_cod=44::nombre_c=cor_cod::nombre_t=Vm0weGQxSXhWWGhVYmtwUFZtMW9WbFl3WkRSV01XeHlXa2M1VlUxV2JETldNakZIVjJ4YWMySkVUbGRpUmtwSVdWWmFZV1JIVWtWV2JGWlhZa2hDZVZkV1VrSmxSMDUwVTJ0V1dHSkdjRTlaYlhSTFVsWlplRmR0UmxkTlZuQlhWRlpXVjJGSFZuRlJWR3M5::cor_cre_cod=5::cor_nom=pro_cmp_cod::cor_tit=Componente::cor_tip=normal::cor_vis=1::cor_vib=1::cor_sql=::cor_ord=4::cor_sco=select cmp_cod,cmp_nom from componente::cor_fun=NONE::cor_gru=0::]
		14:58:41 ; 16-05-2012 ; 192.168.2.90 ; save_columnas_GRAL ; root ;[ ERROR:GENERADORRERPORTES002 ] No se pudo actualizar los datos introducidos[][UPDATE cabecera_reportes SET cre_cod=5,cre_lor_cod=1,cre_ord=5,cre_tit="Aportes por proyecto.",cre_reg="RG 031",cre_ver="Versi&oacute;n 0",cre_sql="Select pro_id , pro_apo , pro_nom,  ejecutado , planificado ,( planificado - ejecutado )AS saldo, pro_cmp_cod,pro_sta,pro_fei  from
(


      SELECT p.`pro_id` ,p.pro_apo,
                  aportesEjecutadoXProyecto(p.pro_cod,token1,token2) AS ejecutado,
                  aportesPlanificadoXProyecto(p.pro_cod,token1,token2) AS planificado,
                p.pro_cmp_cod ,p.pro_sta,p.pro_fei
				FROM proyecto p
				GROUP BY p.pro_id
)
as tbl  where 1=1
GROUP BY pro_id , pro_apo ,  ejecutado , planificado , pro_cmp_cod,pro_sta",cre_sta=1 WHERE cre_cod=5]  ; DATOS[funcion_of_change=xajax_getGeneratorTableReport::nombre_formulario=frm_reportes::controlar_cre_ord=Nro.Orden en lista de reportes::controlar_cre_tit=Título::controlar_cre_reg=Registro::controlar_cre_ver=Versiones::controlar_cre_sql=SQL::controlar_cre_sta=Estado::cre_cod=5::nombre_c=cre_cod::nombre_t=Vm0weGQxSXhWWGhVV0doVVYwZDRWRmxyWkZOalZsWjBUVmM1VjJKSGVIcFpWV00xWVd4YWRHVkljRmRpVkVaSVdWWmFZV1JIVWtWV2JGWlhZa2hDZVZkV1VrSmxSMDUwVTJ0V1dHSkdjRTlaYlhSTFVsWlplRmR0Um1oTlZYQjVWRlpXVjJGSFZuRlJWR3M5::cre_lor_cod=1::cre_ord=5::cre_tit=Aportes por proyecto.::cre_reg=RG 031::cre_ver=Versión 0::cre_sql=Select pro_id , pro_apo , pro_nom,  ejecutado , planificado ,( planificado - ejecutado )AS saldo, pro_cmp_cod,pro_sta,pro_fei  from
(


      SELECT p.`pro_id` ,p.pro_apo,
                  aportesEjecutadoXProyecto(p.pro_cod,token1,token2) AS ejecutado,
                  aportesPlanificadoXProyecto(p.pro_cod,token1,token2) AS planificado,
                p.pro_cmp_cod ,p.pro_sta,p.pro_fei
				FROM proyecto p
				GROUP BY p.pro_id
)
as tbl  where 1=1
GROUP BY pro_id , pro_apo ,  ejecutado , planificado , pro_cmp_cod,pro_sta::cre_sta=1::]
		15:00:06 ; 16-05-2012 ; 192.168.2.90 ; save_columnas_GRAL ; root ;[ ERROR:GENERADORRERPORTES002 ] No se pudo actualizar los datos introducidos[][UPDATE cabecera_reportes SET cre_cod=5,cre_lor_cod=1,cre_ord=5,cre_tit="Aportes por proyecto.",cre_reg="RG 031",cre_ver="Versi&oacute;n 0",cre_sql="Select pro_id , pro_apo , pro_nom,  ejecutado , planificado ,( planificado - ejecutado )AS saldo, pro_cmp_cod,pro_sta,pro_fei  from
(


      SELECT p.`pro_id` ,p.pro_nom, p.pro_apo,
                  aportesEjecutadoXProyecto(p.pro_cod,token1,token2) AS ejecutado,
                  aportesPlanificadoXProyecto(p.pro_cod,token1,token2) AS planificado,
                p.pro_cmp_cod ,p.pro_sta,p.pro_fei
				FROM proyecto p
				GROUP BY p.pro_id
)
as tbl  where 1=1
GROUP BY pro_id , pro_apo ,  ejecutado , planificado , pro_cmp_cod,pro_sta",cre_sta=1 WHERE cre_cod=5]  ; DATOS[funcion_of_change=xajax_getGeneratorTableReport::nombre_formulario=frm_reportes::controlar_cre_ord=Nro.Orden en lista de reportes::controlar_cre_tit=Título::controlar_cre_reg=Registro::controlar_cre_ver=Versiones::controlar_cre_sql=SQL::controlar_cre_sta=Estado::cre_cod=5::nombre_c=cre_cod::nombre_t=Vm0weGQxSXhWWGhVV0doVVYwZDRWRmxyWkZOalZsWjBUVmM1VjJKSGVIcFpWV00xWVd4YWRHVkljRmRpVkVaSVdWWmFZV1JIVWtWV2JGWlhZa2hDZVZkV1VrSmxSMDUwVTJ0V1dHSkdjRTlaYlhSTFVsWlplRmR0Um1oTlZYQjVWRlpXVjJGSFZuRlJWR3M5::cre_lor_cod=1::cre_ord=5::cre_tit=Aportes por proyecto.::cre_reg=RG 031::cre_ver=Versión 0::cre_sql=Select pro_id , pro_apo , pro_nom,  ejecutado , planificado ,( planificado - ejecutado )AS saldo, pro_cmp_cod,pro_sta,pro_fei  from
(


      SELECT p.`pro_id` ,p.pro_nom, p.pro_apo,
                  aportesEjecutadoXProyecto(p.pro_cod,token1,token2) AS ejecutado,
                  aportesPlanificadoXProyecto(p.pro_cod,token1,token2) AS planificado,
                p.pro_cmp_cod ,p.pro_sta,p.pro_fei
				FROM proyecto p
				GROUP BY p.pro_id
)
as tbl  where 1=1
GROUP BY pro_id , pro_apo ,  ejecutado , planificado , pro_cmp_cod,pro_sta::cre_sta=1::]
		