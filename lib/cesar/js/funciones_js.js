
function nuevosCiclos(es_nuevo) {
	var pro_cod = document.getElementById('pro_cod').value;
	var beh_pbe_cod = document.getElementById('beh_pbe_cod').value;

	var fin_day_his = document.getElementById('fin_day_his').value;
	var fin_month_his = document.getElementById('fin_month_his').value;
	var fin_year_his = document.getElementById('fin_year_his').value;

	var fecha1 = fin_year_his + "-" + fin_month_his + "-" + fin_day_his;
	var beh_obs_ing = document.getElementById('beh_obs_ing').value;

	var feg_day_his = document.getElementById('feg_day_his').value;
	var feg_month_his = document.getElementById('feg_month_his').value;
	var feg_year_his = document.getElementById('feg_year_his').value;

	var fecha2 = feg_year_his + "-" + feg_month_his + "-" + feg_day_his;

	var beh_obs_egr = document.getElementById('beh_obs_egr').value;

	xajax_validar_ciclo_beneficiario(pro_cod, beh_pbe_cod, fecha1, beh_obs_ing,
			fecha2, beh_obs_egr, es_nuevo);
}
function abrirInforme($dir) {
	var navegador = navigator.appName
	if (navegador == "Microsoft Internet Explorer")
		window.open(dir);
	else
		window.open(dir, '', 'height=400,width=500');
}
function mostrarContactos(con_cod) {

	var navegador = navigator.appName
	if (navegador == "Microsoft Internet Explorer")
		window.open("modules/mostrar.contacto.php?cc=" + con_cod);
	else
		window.open("modules/mostrar.contacto.php?cc=" + con_cod,
				"INFORMACION", "width=500,height=700,menubar=NO");

}

function busquedaProyectoKey(KeyPress)

{

	KeyAscii=KeyPress.charCode? KeyPress.charCode : KeyPress.keyCode
	if(KeyAscii==13)
	{
		xajax_search_proyecto($('#x_col').val(),$('#txt_search').val());
	}
}

function mostrarContactosPDF(con_cod, usu_cod) {

	var navegador = navigator.appName
	if (navegador == "Microsoft Internet Explorer")
		window.open("misreportes/printing.contacto.php?cc=" + con_cod + "&cu="
				+ usu_cod);
	else
		window.open("misreportes/printing.contacto.php?cc=" + con_cod + "&cu="
				+ usu_cod, "INFORMACION", "width=1000,height=700,menubar=NO");

}
function mostrarGraficaBeneficiario(pro_cod, num_graf) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("charts/beneficiarios.hombresmujeres.php?pc=" + pro_cod
				+ "&ani=" + num_graf);
	else
		window.open("charts/beneficiarios.hombresmujeres.php?pc=" + pro_cod
				+ "&ani=" + num_graf, "INFORMACION",
				"width=900,height=500,menubar=NO");

}
function mostrarGraficaBeneficiariosTotal(pro_cod) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("misreportes/mapa_beneficiarios_gral.php?pc=" + pro_cod);
	else
		window.open("misreportes/mapa_beneficiarios_gral.php?pc=" + pro_cod,
				"INFORMACION", "width=900,height=550,menubar=NO");

}
function mostrarEstadoFinanciero(pro_cod) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("charts/financiadores_porcentaje_main.php?pc=" + pro_cod
				+ "&ani=2");
	else
		window.open("charts/financiadores_porcentaje_main.php?pc=" + pro_cod
				+ "&ani=2", "INFORMACION", "width=900,height=500,menubar=NO");

}
function mostrarReporteFinanciero(pro_cod,usu_cod,tf) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("misreportes/informe_procesado.php?d=7&pc="+pro_cod+"&uc="+usu_cod+"&tf="+tf);
	else
		window.open("misreportes/informe_procesado.php?d=7&pc="+pro_cod+"&uc="+usu_cod+"&tf="+tf, "INFORMACION", "width=900,height=500,menubar=NO");

}
/**
 * 
 * @param eve_cod codigo del evento
 * @param datos datos a ser mostrados en la plantilla
 * @param tipo Gafete de  la institucion u otra
 * @return vacio
 */
function redireccionarGafetes(eve_cod, datos, tipo) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("eventos/gafetes.php?eve_cod=" + eve_cod + "&datos="+ datos+"&tipo="+tipo);
	else
		window.open("eventos/gafetes.php?eve_cod=" + eve_cod + "&datos="
				+ datos +"&tipo="+tipo, ".::GAFETES::.", "width=600,height=850,menubar=NO");

}
/**
 * 
 * @param eve_cod Codigo dle evento
 * @param datos Datos del evento
 * @param tipo Diploma de  la institucion u otra
 * @return vacio
 */
function redireccionarDiplomas(eve_cod, datos, tipo) {

	var navegador = navigator.appName
	if (navegador == "Microsoft Internet Explorer")
		window.open("eventos/diplomas.php?eve_cod=" + eve_cod + "&datos="
				+ datos +"&tipo="+tipo);
	else
		window.open("eventos/diplomas.php?eve_cod=" + eve_cod + "&datos="
				+ datos +"&tipo="+tipo, ".::Diplomas::.", "width=880,height=750,menubar=NO");

}


function redireccionarParticipantes(eve_cod,uc) {
	var navegador = navigator.appName
	if (navegador == "Microsoft Internet Explorer")
		window.open("eventos/lista_participantes.php?eve_cod=" + eve_cod + "&uc=" + uc);
	else
		window.open("eventos/lista_participantes.php?eve_cod=" + eve_cod + "&uc=" + uc,
				".::LISTA DE PARTICIPANTES::.",
				"width=700,height=500,menubar=NO");

}

function redireccionar_programas_excel(prog, fin_con, fin_no_con, tip_pro,
		desde, hasta, estado) {

	var navegador = navigator.appName;
	if (navegador == "Microsoft Internet Explorer")
		window.open("misreportes/completo.gral.excel.php?prog=" + prog
				+ "&fin_con=" + fin_con + "&fin_no_con=" + fin_no_con
				+ "&tip_pro=" + tip_pro + "&desde=" + desde + "&hasta=" + hasta
				+ "&estado=" + estado);
	else
		window.open("misreportes/completo.gral.excel.php?prog=" + prog
				+ "&fin_con=" + fin_con + "&fin_no_con=" + fin_no_con
				+ "&tip_pro=" + tip_pro + "&desde=" + desde + "&hasta=" + hasta
				+ "&estado=" + estado, ".::GAFETES::.",
				"width=600,height=850,menubar=NO");

}

/***************MAPA GOOGLE*****************/
var map;
var markersArray = [];
function getImagen() {
	var image = new google.maps.MarkerImage('css/images/campesino01.png',
	// This marker is 20 pixels wide by 32 pixels tall.
			new google.maps.Size(43, 40),
			// The origin for this image is 0,0.
			new google.maps.Point(0, 0),
			// The anchor for this image is the base of the flagpole at 0,32.
			new google.maps.Point(30, 36));
	return image;
}
function getImagenPunto() {
	var image = new google.maps.MarkerImage('css/images/punto.png',
	// This marker is 20 pixels wide by 32 pixels tall.
			new google.maps.Size(18, 17),
			// The origin for this image is 0,0.
			new google.maps.Point(0, 0),
			// The anchor for this image is the base of the flagpole at 0,32.
			new google.maps.Point(16, 15));
	return image;
}
function iniciarMapaTodos(array_lat, array_lon, array_nombres) {

	if (array_lat != null && array_lon != null && array_nombres != null) {

		if (array_lat.length == array_lon.length
				&& array_lat.length == array_nombres.length
				&& array_lon.length == array_nombres.length) {
			var triangleCoords = [];
			var bermudaTriangle;

			var lat = array_lat[0];
			var lon = array_lon[0];
			lat = convercionLatLon_Dec(lat);
			lon = convercionLatLon_Dec(lon);
			var latlng = new google.maps.LatLng(lat, lon);
			var myOptions = {
				zoom :14,
				center :latlng,
				mapTypeControl :true,
				mapTypeId :google.maps.MapTypeId.SATELLITE

			};
			
			
			
			

			
			map = new google.maps.Map(document.getElementById("map_canvas"),
					myOptions);
			
			map.setMapTypeId(google.maps.MapTypeId.TERRAIN);


			for ( var i = 0; i < array_lat.length; i++) {

				var lat = array_lat[i];
				var lon = array_lon[i];
				var nombre = array_nombres[i];
				//alert("lat:"+lat+" lon:"+lon+"  nombre:"+nombre);

				lat = convercionLatLon_Dec(lat);
				lon = convercionLatLon_Dec(lon);

				var latlng = new google.maps.LatLng(lat, lon);

				marker = new google.maps.Marker( {
					position :latlng,
					map :map,
					icon :getImagenPunto(),
					title :"" + nombre
				});

				/*marker = new google.maps.Marker({
				    position: latlng,
				    map: map
				  });*/

				markersArray.push(marker);

				triangleCoords.push(new google.maps.LatLng(lat, lon));
				bermudaTriangle = new google.maps.Polygon( {
					paths :triangleCoords,
					strokeColor :"#FF0000",
					strokeOpacity :0.8,
					strokeWeight :2,
					fillColor :"#FF0000",
					fillOpacity :0.35
				});

			}
			bermudaTriangle.setMap(map);
			showOverlays();

		} else
			alert("Los datos de latitud no coinciden con los de longitud");
	} else
		alert("No existen beneficiarios para poder ser mostrados.");

}

/******************************/

/* function addMarkerALL(location,nombre) 
 {
 	deleteOverlays();
 	var marker = new google.maps.Marker({
 	        position: location,
 	        map: map,
 	        icon: getImagen(),
 	        title:""+nombre
 	    });
 	
 	
 	markersArray.push(marker);
 	showOverlays();
 }*/
/**********************************/
function iniciarMapa(lat, lon, nombre) {

	lat = convercionLatLon_Dec(lat);
	lon = convercionLatLon_Dec(lon);
	//alert("["+lat+"]__["+lon+"]");

	// 17°22'47.36"S

	var latlng = new google.maps.LatLng(lat, lon);
	var myOptions = {
		zoom :14,
		center :latlng,
		mapTypeControl :true,
		mapTypeId :google.maps.MapTypeId.SATELLITE
		
	};
	map = new google.maps.Map(document.getElementById("map_canvas"), myOptions);
	map.setMapTypeId(google.maps.MapTypeId.TERRAIN);

	addMarker(latlng, nombre);

	google.maps.event.addListener(map, 'click', function(event) {
		addMarker(event.latLng, nombre);
	});
	;
}
function addMarker(location, nombre) {
	deleteOverlays();
	var marker = new google.maps.Marker( {
		position :location,
		map :map,
		icon :getImagen(),
		title :"" + nombre
	});
	/*getLatitud(marker.position);
	getLongitud(marker.position);*/
	//alert("lat:"+getLatitud(location)+"  long:"+getLongitud(location));
	//alert("lat:"+getLatitud(marker.position)+"  lon:"+getLongitud(marker.position));
	document.getElementById('ben_lat').value = getLatitud(marker.position) + "";
	document.getElementById('ben_lon').value = getLongitud(marker.position)
			+ "";

	markersArray.push(marker);
	showOverlays();
}
function getLatitud(position) {
	var posicion = position + "";
	posicion = posicion.replace("(", "");
	posicion = posicion.replace(")", "");

	var lat = 0;
	var lon = 0;
	if (posicion.indexOf(',') >= 0) {
		var pos = posicion.indexOf(",");
		lat = parseFloat(posicion.substring(0, pos));
		//lon=parseFloat(position.substring(pos+1,position.length));
	}
	//alert("lat"+lat);
	return lat;
}
function getLongitud(position) {
	var posicion = position + "";
	posicion = posicion.replace("(", "");
	posicion = posicion.replace(")", "");

	var lat = 0;
	var lon = 0;
	if (posicion.indexOf(',') >= 0) {
		var pos = posicion.indexOf(",");
		//lat=parseFloat(posicion.substring(0,pos));
		lon = parseFloat(posicion.substring(pos + 1, posicion.length));
	}
	//alert("lon:"+lon);
	return lon;
}
function showOverlays() {

	if (markersArray) {
		for (i in markersArray) {
			markersArray[i].setMap(map);
		}
	}
}
function deleteOverlays() {
	if (markersArray) {
		for (i in markersArray) {
			//markersArray[i].setMap(null);
		}
		markersArray.length = 0;
	}
}

function convercionLatLon_Dec(latlon_grad) {
	var latlon_grad = "" + latlon_grad;

	if (latlon_grad.indexOf('*') > 0)/*latlon_grad.indexOf('º')>0 && latlon_grad.indexOf('"')>0 && latlon_grad.indexOf("'")>0)*/
	{

		var grados = "";
		var minutos = "";
		var segundos = "";
		var pos_ini = 0;
		var pos_fin = 0;
		var cont = 1;
		for ( var c = 0; c < latlon_grad.length; c++) {
			if (latlon_grad.charAt(c) == "*") {
				pos_fin = c;
				switch (cont) {
				case 1:
					grados = latlon_grad.substring(pos_ini, pos_fin);
					break;
				case 2:
					minutos = latlon_grad.substring(pos_ini, pos_fin);
					break;
				case 3:
					segundos = latlon_grad.substring(pos_ini, pos_fin);
					break;
				default:
					break;
				}
				pos_ini = c + 1;
				cont++;
			}

		}

		/*
		 	17°22'47.36"S =>  17.379822
		
			66° 9'47.13"O  =>  66.163092
		 * */
		var grados_num = parseFloat(grados);
		var minutos_num = parseFloat(minutos);
		var segundos_num = parseFloat(segundos);
		var decimal = grados_num + (minutos_num / 60) + (segundos_num / 3600);

		/*alert("G:"+grados_num+"---Min:"+minutos_num+"---seg:"+segundos_num+"---");
		alert("D:"+decimal+"---REDONDEADO:"+redondear(decimal,6));*/
		//decimal=redondear(decimal,6);
		//decimal=decimal.toFixed(6);
		latlon_grad = "-" + redondear(decimal, 6);

		/*if(latlon_grad.length>9)
			latlon_grad=latlon_grad.substring(0,9);*/

	} else
		latlon_grad;

	return latlon_grad;
}
function actualizarMapaClick() {

	var lat = document.getElementById('ben_lat').value;
	var lon = document.getElementById('ben_lon').value;
	if (lat != null && lon != null) {
		if (lat != "" && lon != "") {
			iniciarMapa(lat, lon);
		} else
			alert("Los campos de Latitud y Longitud no pueden quedar vacias.");
	} else
		alert("Los campos de Latitud y Longitud no pueden quedar vacias.");

}
function actualizarMapaClickUTM() {

	var lat_utm = document.getElementById('ben_lat_utm').value;
	var lon_utm = document.getElementById('ben_lon_utm').value;
	var valZona = document.getElementById('ben_lon_zona').value;
	if(valZona<19 || valZona>21)
		alert("Zona fuera de rango");
	if (lat_utm != null && lon_utm != null) {
		if (lat_utm != "" && lon_utm != "") {
			var valoresval_utm = val_utm(lon_utm, lat_utm, valZona);
			//document.getElementById('ben_lat').value=;
			//var lon=document.getElementById('ben_lon').value;
			iniciarMapa(valoresval_utm.latitud, valoresval_utm.longitud);
		} else
			alert("Los campos de Latitud UTM y Longitud UTM no pueden quedar vacias.");
	} else
		alert("Los campos de Latitud UTM y Longitud UTM no pueden quedar vacias.");

}
function actualizarMapa(KeyPress) {
	KeyAscii = KeyPress.charCode ? KeyPress.charCode : KeyPress.keyCode

	if (KeyAscii != 8 && KeyAscii != 9 && KeyAscii != 42 && KeyAscii != 118
			&& KeyAscii != 46 && KeyAscii != 186 && KeyAscii != 39
			&& KeyAscii != 34 && KeyAscii != 45 && KeyAscii != 37
			&& KeyAscii != 39 && KeyAscii != 13)

	{

		if (KeyAscii < 48 || KeyAscii > 57)

			return false

	} else {
		if (KeyAscii == 13) {
			var lat = document.getElementById('ben_lat').value;
			var lon = document.getElementById('ben_lon').value;
			if (lat != null && lon != null) {
				if (lat != "" && lon != "") {
					iniciarMapa(lat, lon);
				} else
					alert("Los campos de Latitud y Longitud no pueden quedar vacias.");
			} else
				alert("Los campos de Latitud y Longitud no pueden quedar vacias.");
		}
	}

}

function actualizarMapaUTM(KeyPress) {
	KeyAscii = KeyPress.charCode ? KeyPress.charCode : KeyPress.keyCode

	if (KeyAscii != 8 && KeyAscii != 9 && KeyAscii != 42 && KeyAscii != 118
			&& KeyAscii != 46 && KeyAscii != 186 && KeyAscii != 39
			&& KeyAscii != 34 && KeyAscii != 45 && KeyAscii != 37
			&& KeyAscii != 39 && KeyAscii != 13)

	{

		if (KeyAscii < 48 || KeyAscii > 57)

			return false

	} else {
		if (KeyAscii == 13) {
			var lat_utm = document.getElementById('ben_lat_utm').value;
			var lon_utm = document.getElementById('ben_lon_utm').value;
			var valZona = document.getElementById('ben_lon_zona').value;
			if(valZona<19 || valZona>21)
				alert("Zona fuera de rango");
			if (lat_utm != null && lon_utm != null) {
				if (lat_utm != "" && lon_utm != "") {
					var valoresval_utm = val_utm(lon_utm, lat_utm, valZona);
					iniciarMapa(valoresval_utm.latitud, valoresval_utm.longitud);
				} else
					alert("Los campos de Latitud UTM y Longitud UTM no pueden quedar vacias.");
			} else
				alert("Los campos de Latitud UTM y Longitud UTM no pueden quedar vacias.");
		}
	}

}
function redondear(cantidad, decimales) {
	var cantidad = parseFloat(cantidad);
	var decimales = parseFloat(decimales);
	decimales = (!decimales ? 2 : decimales);
	return Math.round(cantidad * Math.pow(10, decimales))
			/ Math.pow(10, decimales);
}
/*****************control de checkbox de la asignacion de personal eventos********************/
function setearValorPersonal(n) {

	if (document.getElementById('epe_usu_cod_res_' + n).checked)
		document.getElementById('epe_usu_cod_norm_' + n).checked = true;

}
/************************************************/

/*****************control de checkbox de la asignacion de personal eventos********************/
function setearAprobaciones(name_x) {

	if (!document.getElementById(name_x).checked) {
		document.getElementById(name_x).checked = true;
		document.getElementById(name_x).disabled = true;

	}

}
function noSetearAprobaciones(name_x) {

	document.getElementById(name_x).checked = false;

}
/************************************************/
function archivoNuevo()
{
	if(archivoCargado())
		$('#fileUpload').uploadifyUpload();
	else alert("No selecciono ningun archivo.");
}
function mantenerArchivo()
{
	var pro_cod=$('#pro_cod').val();
	var doc_nom=$('#doc_nom').val();
	var doc_des=$('#doc_des').val();
	var destino=$('#destino_file').val();
	var doc_cod=$('#doc_cod').val();
	var doc_ver=$('#doc_ver').val();
	
	if(archivoCargado())
	{
		doc_ver++;
		doc_sta=0;
		$('#doc_ver').val(doc_ver);
		$('#fileUpload').uploadifyUpload();
	}
	else
	{
		if(destino=="proyecto")
			xajax_saveUploadCorrect(pro_cod,doc_cod,doc_nom,doc_des,doc_ver);
		if(destino=="hito")
		{
			var hit_cod=$('#hit_cod').val();
			var hit_num=$('#hit_num').val();
			xajax_saveUploadCorrectHito(pro_cod,hit_cod,hit_num,doc_cod,doc_nom,doc_des,doc_ver);
		}
		if(destino=="proceso")
		{
			var pre_cod=$('#pre_cod').val();
			var ppt_cod=$('#ppt_cod').val();
			var number=$('#number').val();
			var prq_cod=$('#prq_cod').val();
			xajax_saveUploadCorrectProceso(pre_cod,ppt_cod,number,prq_cod,doc_cod,doc_nom,doc_des,doc_ver);
		}
		
		
	}
	
}
function remplazarArchivo()
{
	var destino=$('#destino_file').val();
	if(archivoCargado())
		$('#fileUpload').uploadifyUpload();
	else alert("No selecciono ningun archivo.");
}
function archivoCargado()
{
	if($('.uploadifyQueueItem').html())
		return true;
	else return false;
}

var unMega=1024*1024;
var tamMaxUpload=unMega*9.5;

function uploader(current_pro_cod){
	var folder="";
	if(current_pro_cod==-1)
		folder='documentos/procesos';
	else folder='documentos/'+current_pro_cod;
	$('#fileUpload').uploadify({
        'uploader'    : 'lib/uploadify/uploadify.swf',
        'script'      : 'lib/uploadify/uploadify.php',
        'cancelImg'   : 'lib/uploadify/cancel.png',
        'folder'      : folder,
        'sizeLimit'   : tamMaxUpload,
        'multi'       : false,
        'queueSizeLimit' : 1,
        'simUploadLimit' : 1,
        'onComplete'  : function(event, ID, fileObj, response, data) {
			var pro_cod=$('#pro_cod').val();
			var doc_nom=$('#doc_nom').val();
			var doc_des=$('#doc_des').val();
			var destino=$('#destino_file').val();
			var doc_cod=$('#doc_cod').val();
			var doc_ver=$('#doc_ver').val();
			var doc_sta=$('#doc_sta').val();
			
			
			
			if(destino=="proyecto")
			{
				if(doc_ver>1)
					xajax_archivarFile(doc_cod,pro_cod,0);
				xajax_saveUploadCorrect(pro_cod,0,doc_nom,doc_des,doc_ver,fileObj.name,fileObj.type,fileObj.size);
				
				
			}
			if(destino=="hito")
			{
				var hit_cod=$('#hit_cod').val();
				var hit_num=$('#hit_num').val();
				if(doc_ver>1)
					xajax_archivarFileHito(doc_cod,pro_cod,0);
				xajax_saveUploadCorrectHito(pro_cod,hit_cod,hit_num,0,doc_nom,doc_des,doc_ver,fileObj.name,fileObj.type,fileObj.size);
			}
			if(destino=="proceso")
			{
				var pre_cod=$('#pre_cod').val();
				var ppt_cod=$('#ppt_cod').val();
				var number=$('#number').val();
				var prq_cod=$('#prq_cod').val();
				if(doc_ver>1)
					xajax_archivarFileProceso(doc_cod,0);
				xajax_saveUploadCorrectProceso(pre_cod,ppt_cod,number,prq_cod,0,doc_nom,doc_des,doc_ver,fileObj.name,fileObj.type,fileObj.size);
			}
			if(destino=="" )
			{
				alert("vacio:");
			}
			
          },
		'onError'     : function (event,ID,fileObj,errorObj) {
        	  if(errorObj.type=="File Size")
          	{
        		  //alert('El archivo es muy grande para poder subirlo,\nno tiene que exceder los ' + (tamMaxUpload/unMega)+'MB');
        		  $('#div_dialog_msg').html('El archivo es muy grande para poder subirlo,\nno tiene que exceder los ' + (tamMaxUpload/unMega)+'MB');
        		  $('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
        		  
          	}
          	else
          	{
          		//alert(errorObj.type + ' \nSe produjo el siguiente error: ' + errorObj.info);
          		$('#div_dialog_msg').html(errorObj.type + ' \nSe produjo el siguiente error: ' + errorObj.info);
      		   $('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
          	}
	    },
	    'onSelect'    : function(event,ID,fileObj) {
	    	if(!/^[a-zA-Z0-9_ .]+$/.test(fileObj.name)){
	    		
	    		$('#div_dialog_msg').html("El nombre de archivo que desea subir no puede tener acentos ni caracteres especiales\nRenombre el archivo por favor.");
	    		   $('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
	    	   
	    	}
	    }
      });
	
}
function uploaderF(current_usu_cod){
	$('#fileUpload').uploadify({
        'uploader'    : 'lib/uploadify/uploadify.swf',
        'script'      : 'lib/uploadify/uploadifyF.php?uc='+current_usu_cod,
        'cancelImg'   : 'lib/uploadify/cancel.png',
        'folder'      : 'misreportes/images/users/',
        'multi'       : false,
        'sizeLimit'   : tamMaxUpload,
        'queueSizeLimit' : 1,
        'simUploadLimit' : 1,
        'onComplete'  : function(event, ID, fileObj, response, data) {
		
			var frm=$("#name_frm").val();
			var str_cmd="xajax_save_tmp_general(xajax.getFormValues('"+frm+"'));";
			xajax_activarFirma(current_usu_cod);
			eval(str_cmd);
			
          },
		'onError'     : function (event,ID,fileObj,errorObj) {
        	if(errorObj.type=="File Size")
        	{
        		 $('#div_dialog_msg').html('El archivo es muy grande para poder subirlo,\nno tiene que exceder los ' + (tamMaxUpload/unMega)+'MB');
       		  	$('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
        	}
          	else{
          		$('#div_dialog_msg').html(errorObj.type + ' \nSe produjo el siguiente error: ' + errorObj.info);
       		   $('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
          	}
	    },
	    'onSelect'    : function(event,ID,fileObj) {
	    	if(!/^[a-zA-Z0-9_ .]+$/.test(fileObj.name)){
	    		$('#div_dialog_msg').html("El nombre de archivo que desea subir no puede tener acentos ni caracteres especiales\nRenombre el archivo por favor.");
	    		   $('#div_dialog_msg').dialog({ modal: true, closeText: 'hide', stack: false , cache: false ,minWidth: 300, title: 'Advertencia' });
	    	   
	    	}
	    }
      });
}
function submitF()
{
	
	if(!$('.fileName').html())
	{
		var frm=$("#name_frm").val();
		var str_cmd="xajax_save_tmp_general(xajax.getFormValues('"+frm+"'));";
		eval(str_cmd);
	}
	else{
		$('#fileUpload').uploadifyUpload();
	}

	

	return false;

}

function submitFG()
{
	
	if(!$('.fileName').html())
	{
		var frm=$("#name_frm").val();
		var str_cmd="xajax_save_tmp_general(xajax.getFormValues('"+frm+"'),true);";
		eval(str_cmd);
	}
	else{
		$('#fileUpload').uploadifyUpload();
	}

	

	return false;

}
function getParentId(parent) {
	  var id = '';

	  if (parent.attr("rel").indexOf('special_item') == 0) {
	    id = parent.attr('id').replace('node_special_i_', '');
	  }
	  if (parent.attr("rel") == 'folder_item') {
	    id = parent.attr('id').replace('node_folder_item_', '');
	  }
	  return id;
}
function downloader(cod){

		 var url=$('#download_'+cod).attr("url");
		 var title=$('#download_'+cod).attr("title");
		 $('#download_'+cod).jDownload({
			 filePath : url,
			 showfileInfo : true ,
			 dialogTitle : title,
		    dialogWidth : 600
		  });

}
function downloader_ver2(name){

		 var url=$('#download_'+name).attr("url");
		 var title=$('#download_'+name).attr("title");
		 alert(url);
		 $('#download_'+name).jDownload({
			 filePath : url,
			 showfileInfo : true ,
			 dialogTitle : title,
		    dialogWidth : 600
		  });

}
function iniDatePicker(id)
{
	
	$(function() {
		$( "#"+id ).datepicker({
			dateFormat: 'yy-mm-dd'  ,
			dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
			dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
			/*minDate: '-0d' ,*/
			monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			changeMonth: true,
			changeYear: true
			/*maxDate: '+3m +0w'*/  
		}
		);
	})
}

function iniDatePickerNoID()
{
	
	$(function() {
		$( ".iniciar-fecha" ).datepicker({
			dateFormat: 'yy-mm-dd'  ,
			dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
			dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
			/*minDate: '-0d' ,*/
			monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
			changeMonth: true,
			changeYear: true
			/*maxDate: '+3m +0w'*/  
		}
		);
	})
}

function addNodeTree(idNode,titulo)
{
	if("#NOID"!=idNode)
	{
		$("#treeOne").jstree("create",idNode,"last",titulo,{ attributes : { "rel" : "fileeeeee" } } ); 
		//$("#treeOne").jstree().create ( idNode , "last" , {attr : "id=plantita"} , null , true );
		//node , position , js , callback , skip_rename 
	}
	else alert("NO ID");
}
function checkBeneficiarioActividad(pbeCod,hitCod,pacCod)
{

	var id=pbeCod+"_"+hitCod+"_"+pacCod;
	if ($('#'+id+':checked').val() == undefined)
	{
		pabCod=$('#'+id).val();
		xajax_asignarActividadBeneficiario(0,pbeCod,hitCod,pacCod,pabCod);
		//$('#'+id).val('');
	}
	else{
		pabCod=$('#'+id).val();
		xajax_asignarActividadBeneficiario(3,pbeCod,hitCod,pacCod,pabCod);
	}
	
}

function activateDesactivateActividadBeneficiario(val,pbeCod,hitCod,pacCod)
{
	var id=pbeCod+"_"+hitCod+"_"+pacCod;
	if(val==1)
		$('#'+id).attr('checked', true);
	else $('#'+id).attr('checked', false);
}



function keyBuscarContacto(KeyPress)
{
	
	var letra=String.fromCharCode(KeyPress.charCode);
	KeyAscii=KeyPress.charCode? KeyPress.charCode : KeyPress.keyCode;

	var texto = document.getElementById('buscarContacto').value;
	xajax_buscar_contacto(texto);


}
function actualizarContacto(campos,valores)
{
	for(var i=0;i<campos.length;i++)
		document.getElementById(campos[i]+"").value=valores[i];

}
/*********CHART INDICADORES***********/

function recolectarDatosGrafico(name,val_x,val_y)
{
	//$('#'+id).x=50;
	
	//alert(id+"=>"+val_x+"----"+val_y);
	var memoria=$('#ita_mem').val();
	if(memoria=="" && memoria!=null)
	{
		$('#dis_ita_mem').val("["+name+":"+val_y+"]  ");
		$('#ita_mem').val("["+name+":"+val_y+"]  ");
	}
	else{
		$('#dis_ita_mem').val(memoria+"["+name+":"+val_y+"]  ");
		$('#ita_mem').val(memoria+"["+name+":"+val_y+"]  ");
	}
	var val_actual=$('#ita_vto').val();
	if(val_actual=="")
	{
		$('#ita_vto').val(val_actual+val_y);
		$('#ita_cal').val(val_actual+val_y);
	}
	else{
		$('#ita_vto').val(val_actual+";"+val_y);
		$('#ita_cal').val(val_actual+";"+val_y);
	}
	
}
function calcularValorIndicador(ico_cod)
{
	var valores=$('#ita_vto').val();
	//$('#valores_procesar').val(val_calculado);
	//$('#ita_vsu').val(val_calculado);
	xajax_procesarCalculoIndicadores(ico_cod,valores);
}
function borrarValorIndicador()
{
	$('#ita_vto').val('');
	$('#valorsugerido').val('');
	$('#dis_ita_mem').val('');
	$('#ita_cal').val('');
	$('#ita_mem').val('');
	$('#ita_vsu').val('');
}

/**********CHARTS REPORTES************/

function actualizarComponenteChart(val,id_estado,id_select_proy,id_div_splash,nchart)
{
	$("#"+id_div_splash).html('PROCESANDO...');
	var val_estado=$("[#"+id_estado+"]:checked").val();
	var val_proy=$("#"+id_select_proy).val();
	
	callFunctionChart(val,val_estado,val_proy,nchart);
	
}
function actualizarEstadoChart(val,id_select,id_select_proy,id_div_splash,nchart)
{
	$("#"+id_div_splash).html('PROCESANDO...');
	var val_cmp=$("#"+id_select).val();
	
	var val_proy="";
	$("#"+id_select_proy).val('');
	callFunctionChart(val_cmp,val,val_proy,nchart);
}
function actualizarProyectoChart(val,id_select,id_estado,id_div_splash,nchart)
{
	$("#"+id_div_splash).html('PROCESANDO...');
	var val_estado=$("[#"+id_estado+"]:checked").val();
	var val_cmp=$("#"+id_select).val();
	
	callFunctionChart(val_cmp,val_estado,val,nchart);
}
function callFunctionChart(val_cmp,val_estado,val_proy,nchart)
{
	
	var fec_desde_ini=$("#fec_desde_ini").val();
	var fec_hasta_ini=$("#fec_hasta_ini").val();
	var fec_desde_fin=$("#fec_desde_fin").val();
	var fec_hasta_fin=$("#fec_hasta_fin").val();
	
	
	
	if(nchart==0)
		xajax_splash_grafico_porcentajes(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin);
	if(nchart==1)
		xajax_splash_grafico_porcentajes(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin);
	if(nchart==2)
		xajax_splash_grafico_ejecucion_financiera_financiador(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin);
	if(nchart==3)
		xajax_splash_financiadores(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin);
	if(nchart==4)
		xajax_splash_cobertura_geografica(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin);
	if(nchart==5)
		xajax_splash_cobertura_geografica_comunidades(val_cmp,val_estado,val_proy,fec_desde_ini,fec_hasta_ini,fec_desde_fin,fec_hasta_fin)
	
}

function  mostrarDescripcionEmergente(id_div,ancho,id_date,titulo)
{
	$("#"+id_div).html($("#"+id_date).val());
	$("#"+id_div).dialog({ modal: false, closeText: 'hide', stack: false , cache: false ,minWidth: ancho, title: titulo });
}