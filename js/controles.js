// control monto mínimo


function recursos_to_sus(obj)
{
	var frm=obj.form;
	var monto=parseFloat(frm.rec_mon.value);
	var tc=parseFloat(frm.rec_tca.value);
	
	if(monto>0 && tc>0)
		frm.rec_mon_sus.value=Math.round((monto/tc)*100)/100;
	else
		frm.rec_mon_sus.value="0.00";
	
}

function check_radios(obj)
{
	var frm=obj.form;
	frm.todos.checked=false;
	frm.municipios.checked=false;
	frm.financiadores.checked=false;
	obj.checked=true;
	
	switch(obj.name)
	{
		case "todos":
			xajax_load_recurso_financiador();
		break;
		case "municipios":
			xajax_load_recurso_financiador(0);
		break;
		case "financiadores":
			xajax_load_recurso_financiador(1);
		break;
	}
}


function check_monto_min(obj,min_mon)
{
	if(obj.value<min_mon)
	{
		alert("El monto mínimo permitido es de: "+min_mon);
		obj.value=min_mon;
	}
}


function check_monto_max(obj,max_mon)
{
	if(obj.value>max_mon)
	{
		alert("El monto máximo permitido es de: "+max_mon);
		obj.value=max_mon;
	}
}

// control máximo porcien
function check_porcien_max(obj,max_por)
{
	if(obj.value>max_por)
	{
		alert("El porcentaje máximo permitido es de: "+max_por+"%");
		obj.value=max_por;
	}
}

// suma de desembolsos
function suma(obj)
{
	var frm=obj.form;
	var suma_total=0;
	for(i=0; i<frm.length;i++)
	{
		if(frm[i].id =='red_rec')
		{
			if(frm[i].value!="")
			{
				var resto=frm[frm[i].name+"_resto"].value;
				var aporte=frm[frm[i].name+"_aporte"].value;
				var desembolso=parseFloat(frm[i].value);
				var porcien=(parseFloat(frm[i].value)*100)/aporte;
				
				if(desembolso>resto)
				{
					alert("El MONTO ingresado es mayor que el MONTO RESTANTE!");
					frm[i].value=resto;
					desembolso=parseFloat(frm[i].value);
				}

				suma_total=suma_total+desembolso;
			}
		}
	}
	suma_total=Math.round(suma_total*100)/100;
	frm['red_rec_total'].value=suma_total;	
	frm['red_rec_total_hide'].value=suma_total;
}



// suma de pagos
function suma2(obj)
{
	var frm=obj.form;
	var suma_total=0;
	for(i=0; i<frm.length;i++)
	{
		if(frm[i].id =='rep_rec')
		{
			if(frm[i].value!="")
			{
				var resto=frm[frm[i].name+"_resto"].value;
				var aporte=frm[frm[i].name+"_aporte"].value;
				var desembolso=parseFloat(frm[i].value);
				var porcien=(parseFloat(frm[i].value)*100)/aporte;
				
				if(desembolso>resto)
				{
					alert("El MONTO ingresado es mayor que el MONTO RESTANTE!");
					frm[i].value=resto;
					desembolso=parseFloat(frm[i].value);
				}

				suma_total=suma_total+desembolso;
			}
		}
	}
	suma_total=Math.round(suma_total*100)/100;
	frm['rep_rec_total'].value=suma_total;	
	frm['rep_rec_total_hide'].value=suma_total;
	if(frm['pag_tca'].value>0 && suma_total>0)
	{
		var pag_sus=Math.round((suma_total/frm['pag_tca'].value)*100)/100;
		frm['rep_rec_total_sus'].value=pag_sus;	
	}
}


// suma para informes
function suma_actividades(obj,com_cod)
{
	var frm=obj.form;
	var suma_total=0;
	var suma_componente=0;
	for(i=0; i<frm.length;i++)
	{
		if(frm[i].id =='act_com_'+com_cod)
		{	
			if(frm[i].value!="")
			{
				var act_com_por=100/parseFloat(frm[frm[i].name+'_com_por'].value);
				var avance=parseFloat(frm[frm[i].name+'_avance'].value);
				var resto=parseFloat(100-avance);
				var informe=parseFloat(frm[i].value);
				
				if(informe>100)
				{
					alert("El % de INFORME ingresado es mayor que el 100%!");
					frm[i].value=100;
					informe=parseFloat(frm[i].value);
				}
				
				suma_componente+=informe/act_com_por;
				
				frm[frm[i].name+'-com_cod_'+com_cod].value=informe;
			}
		}
	}
	
	suma_componente=Math.round(suma_componente*100)/100;	
	frm['com_cod_'+com_cod].value=suma_componente;
	frm['com_por_'+com_cod+'_hide'].value=suma_componente;
	
	for(i=0; i<frm.length;i++)
	{
		if(frm[i].id.substr(0,7)=='com_cod' && frm[i].value!="")
		{			
			var com_cro_por=100/parseFloat(frm[frm[i].name+'_hide'].value);
			suma_total+=parseFloat(frm[i].value)/com_cro_por;
		}
	}
	
	suma_total=Math.round(suma_total*100)/100;
	frm['pro_por'].value=suma_total;
	frm['pro_por_hide'].value=suma_total;
}