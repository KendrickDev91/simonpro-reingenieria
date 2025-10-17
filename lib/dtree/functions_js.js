//document.oncontextmenu = function(){return false}
function submit_frm_adm(frm)
{
	//var frm=document.rpt_adm;
	
	var frm_var=frm.adm_ini_day;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL DÍA DE INICIO!");
		frm_var.focus();
		return false;
	}
	
	var frm_var=frm.adm_ini_month;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL MES DE INICIO!");
		frm_var.focus();
		return false;
	}
	
	var frm_var=frm.adm_ini_year;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL AÑO DE INICIO!");
		frm_var.focus();
		return false;
	}
	
	var frm_var=frm.adm_fin_day;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL DÍA DE FIN!");
		frm_var.focus();
		return false;
	}
	
	var frm_var=frm.adm_fin_month;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL MES DE FIN!");
		frm_var.focus();
		return false;
	}
	
	var frm_var=frm.adm_fin_year;
	if(frm_var.value<0)
	{
		alert("SELECCIONE EL AÑO DE FIN!");
		frm_var.focus();
		return false;
	}
	
	frm.submit();
}

function SetCookie (name,value,expires,path,domain,secure) 
{
	document.cookie = name + "=" + escape (value) +
	((expires) ? "; expires=" + expires.toGMTString() : "") +
	((path) ? "; path=" + path : "") +
	((domain) ? "; domain=" + domain : "") +
	((secure) ? "; secure" : "");
}

//	returns - String object containing the cookie value, or null if
//	the cookie does not exist.
function GetCookie (name) 
{
	var arg = name + "=";
	var alen = arg.length;
	var clen = document.cookie.length;
	var i = 0;
	while (i < clen) 
	{
		var j = i + alen;
		if (document.cookie.substring(i, j) == arg)
		return getCookieVal (j);
		i = document.cookie.indexOf(" ", i) + 1;
		if (i == 0) break; 
	}
	return null;
}

function DeleteCookie (name,path,domain) 
{
	if (GetCookie(name)) 
	{
		document.cookie = name + "=" +
		((path) ? "; path=" + path : "") +
		((domain) ? "; domain=" + domain : "") +
		"; expires=Thu, 01-Jan-70 00:00:01 GMT";
	}
}


// function to return the decoded value of a cookie
function getCookieVal (offset) 
{
	var endstr = document.cookie.indexOf (";", offset);
	if (endstr == -1)
		endstr = document.cookie.length;
	return unescape(document.cookie.substring(offset, endstr));
}



function change_page(obj)
{
	frm=obj.form;
	//var frm = document.getElementById? document.getElementById("frm_view"): null;
	frm.submit();
}

function ResizeToInner (w, h)
{
	if(GetCookie("var_ox")==null)
	{
		window.moveTo(0,0);
		window.resizeTo(screen.availWidth,screen.availHeight);
		// now that we have set the browser to it's biggest possible size
		// get the inner dimensions.  the offset is the difference.
		var inner = GetInnerSize();
		//alert(screen.availHeight + " - " + inner[1]);
		var ox = screen.availWidth-inner[0];
		var oy = screen.availHeight-inner[1];
		SetCookie("var_ox",ox);
		SetCookie("var_oy",oy);
		//alert(ox);
	}
	else
	{
		var ox = parseInt(GetCookie("var_ox"));
		var oy = parseInt(GetCookie("var_oy"));
		
	}
	// now that we have an offset value, size the browser
	// and position it
	window.resizeTo(w+ox, h+oy);
}


function GetInnerSize () {
	var x,y;
	if (self.innerHeight) // all except Explorer
	{
		x = self.innerWidth;
		y = self.innerHeight;
	}
	else if (document.documentElement && document.documentElement.clientHeight)
		// Explorer 6 Strict Mode
	{
		x = document.documentElement.clientWidth;
		y = document.documentElement.clientHeight;
	}
	else if (document.body) // other Explorers
	{
		x = document.body.clientWidth;
		y = document.body.clientHeight;
	}
	return [x,y];
}



function open_window_2(frm,page,xvar)
{
	//frm=obj.form;
	var xvar='idx';
	var noselect=true;
	if(frm&&page&&xvar)
	{
		for(i=0; i<frm.length;i++)
		{
			if(frm[i].type == 'checkbox')
			{
				if(frm[i].checked == true)
				{
					//alert(Frm[i].value);
					if(frm[i].value!="nones")
					{					
						open_window(page+'?'+xvar+'='+frm[i].value)
						noselect=false;
					}
					frm[i].checked = false;
				}
			}
		}
		if(noselect == true)
		{
			alert("NO HA SELECCIONADO NINGÚN ELEMENTO!");
		}	
	}
	else
	{
		alert("ERROR!");
	}
}

function open_window_3(obj,page)
{
	frm=obj.form;
	return open_window_2(frm,page,'idx');
}

function open_to_print(obj,page)
{
	var frm=obj.form;
	var xvar='idx';
	var noselect=true;
	if(frm&&page&&xvar)
	{
		for(i=0; i<frm.length;i++)
		{
			if(frm[i].type == 'checkbox')
			{
				if(frm[i].checked == true)
				{
					//alert(Frm[i].value);
					if(frm[i].value!="nones")
					{					
						window.open(page+'?'+xvar+'='+frm[i].value);
						noselect=false;
					}
					frm[i].checked = false;
				}
			}
		}
		if(noselect == true)
		{
			alert("NO HA SELECCIONADO NINGÚN ELEMENTO!");
		}
	}
	else
	{
		alert("ERROR!");
	}
}

function open_to_print_2(page,xvar)
{
	if(page&&xvar)
	{	
		window.open(page+'?idx='+xvar);		
	}
	else
	{
		alert("ERROR!");
	}
}


function open_window(file_path,file,file_width,file_height)
{
	//alert(path);
	if(!file_width){file_width=128;}
	if(!file_height){file_height=128;}
	file_left=(screen.availWidth-file_width)/2;
	file_top=(screen.availHeight-file_height)/2;
	var new_wind = window.open(file_path,"","statusbar=no,menubar=no,locationbar=no,toolbar=no,scrollbars=no,personalbar=no,directories=no,left="+file_left+",top="+file_top+",height="+file_height+",width="+file_width)
	return new_wind;	
}

function resizeme(width,height)
{
	var whAdicional=0;
	width=width+whAdicional;
	height=height+whAdicional;
	ResizeToInner(width,height);
	window.moveTo((screen.availWidth-width)/2,(screen.availHeight-height)/2);
}

function resize_report()
{
	var width=screen.availWidth;
	var height=screen.availHeight;
	window.moveTo(0,0);
	window.resizeTo(width,height);
}

function navigate(url)
{
	document.location.href=url;
}

function mOver(Obj)
{
	if (!Obj.contains(event.fromElement))
	{
		Obj.style.cursor = 'hand';
		//Obj.bgColor = '#FEE9BE';
		Obj.bgColor = '#EDF6FA';
		Obj.Color='#ff0000';
	}
}

function mOut(Obj,SetToColor)
{
	if (!Obj.contains(event.toElement))
	{
		Obj.style.cursor = 'default';
		//if (SetToColor!="")
		if(SetToColor)
			Obj.bgColor = SetToColor;
		else
			Obj.bgColor = '#FFFFFF';	
	}
}



function SubmitForm(Frm)
{
	if(Frm.onsubmit())
	{
		Frm.submit();
	}
}

function ClearForm(Frm)
{	
	for(i=0; i<Frm.length;i++)
	{
		if(Frm[i].type == 'text')
		{
			Frm[i].value = "";
		}
		if(Frm[i].type == 'password')
		{
			Frm[i].value = "";
		}
	}
}

function ChkSelectAll(Obj)
{	
	
	Frm=Obj.form;
	for(i=0; i<Frm.length;i++)
	{
		if(Frm[i].type == 'checkbox')
		{
			Frm[i].checked = Obj.checked;
		}
	}
}

function ChkSelectAll2(Obj,tipo)
{	
	
	Frm=Obj.form;
	for(i=0; i<Frm.length;i++)
	{
		if(Frm[i].type == 'checkbox' && Frm[i].name.substring(0,5)==tipo)
		{
			Frm[i].checked = Obj.checked;
			//alert(Frm[i].name.substring(0,5));
		}
	}
}

function SelectOne(Obj)
{	
	Frm=Obj.form;
	for(i=0; i<Frm.length;i++)
	{
		if(Frm[i].type == 'checkbox')
		{
			Frm[i].checked = false;
		}
	}
	Obj.checked=true;
	//Frm.Action.value="mod";
	//Frm.submit();
}

function SelectOne2(Obj)
{	
	if(Obj.checked!=true)
		Obj.checked=true;
	else
		Obj.checked=false;
}