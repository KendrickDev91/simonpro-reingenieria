// JavaScript Document

function exec_javascript(script)
{
	eval(script);
}

function setColor(obj)
{
	obj.style.color='#0046d5';
	obj.style.textDecoration='underline';
}
function clrColor(obj)
{
	obj.style.color='#666666';
	obj.style.textDecoration='none';
}

function show(idObj)
{
	var obj = document.getElementById(idObj);
	var btn = document.getElementById("title_"+idObj);
	var status = obj.style.visibility;
	//alert(func);
	switch(status)
	{
		case "hidden":
			obj.style.visibility="visible";
			btn.innerHTML="Ocultar";
			//setTimeout("xajax_"+func+"()",10);
		break;
		case "visible":
			obj.style.visibility="hidden";
			obj.innerHTML="";
			btn.innerHTML="Desplegar";
		break;
	}
	
}

function str_replace(cadena, cambia_esto, por_esto) 
{
      return cadena.split(cambia_esto).join(por_esto);
}

function get_name_file(path)
{	
	//alert(path);
	var name_file = path.substring(path.lastIndexOf("\\"));
	var ext = name_file.substring(name_file.lastIndexOf(".")); 
	//alert(ext);
	name_file=name_file.substring(0,name_file.length-ext.length);
	name_file=name_file.replace("\\","");
	return name_file;
}

function get_extension(path)
{	
	//alert(path);
	var name_file = path.substring(path.lastIndexOf("\\"));
	var ext = name_file.substring(name_file.lastIndexOf(".")); 
	//alert(ext);
	return ext;
}


function disable_select(h){
	tag=document.getElementsByTagName('select');
	for(i=tag.length-1;i>=0;i--)
	{
		if(tag[i].title=='search')
			tag[i].style.visibility='hidden';
	}
}
function my_submit(func,frm)
{
	var str_cmd="xajax_"+func+"(xajax.getFormValues('"+frm+"'));";
	eval(str_cmd);
	return false;
}


function change_value(id,new_value)
{	if($('#'+id))	{		$('#'+id).val(new_value);			}
	
}

function open_window(file_path,file_width,file_height)
{
	//alert(path);
	if(!file_width){file_width=640;}
	if(!file_height){file_height=480;}
	file_left=(screen.availWidth-file_width)/2;
	file_top=(screen.availHeight-file_height)/2;
	var new_wind = window.open(file_path,"","statusbar=no,menubar=no,locationbar=no,toolbar=no,scrollbars=no,personalbar=no,directories=no,left="+file_left+",top="+file_top+",height="+file_height+",width="+file_width)
	return new_wind;	
}

function resizeme(width,height)
{
	window.resizeTo(width,height);
	window.moveTo((screen.availWidth-width)/2,(screen.availHeight-height)/2);
}

function resizefull()
{
	var width=screen.availWidth;
	var height=screen.availHeight;
	window.moveTo(0,0);
	window.resizeTo(width,height);
}



function setColorDoc(id,type)
{
	alert(type+"_"+id);
	if(obj=document.getElementById(type+"_"+id))
	{
		Obj.style.cursor = 'hand';
		//Obj.bgColor = '#FEE9BE';
		Obj.bgColor = '#fbd1d1';
		Obj.Color='#ff0000';
	}
	else
	{
		alert("no get");
	}
}
var tr_seleccionado;
function mOver(Obj)
{
	$(Obj).css("cursor",'pointer');	if($(Obj).css("background-color") != "rgb(159, 197, 243)")
		$(Obj).css("background-color",'#a8a8a8');}function mOverSelect(Obj){	$(Obj).css("cursor",'pointer');	if(tr_seleccionado!=null)		$(tr_seleccionado).css("background-color",'#FFFFFF');	$(Obj).css("background-color", '#9fc5f3');	tr_seleccionado=Obj;}

function mOut(Obj,SetToColor){
	$(Obj).css("cursor",'default');
		if(SetToColor)			$(Obj).css("background-color",SetToColor);		else		{			if($(Obj).css("background-color") != "rgb(159, 197, 243)")
				$(Obj).css("background-color", '#FFFFFF');			}

}var tr_seleccionado2;function mOverColor(Obj,r,g,b,r2,g2,b2){	$(Obj).css("cursor",'pointer');	if($(Obj).css("background-color") != "rgb("+r+", "+g+", "+b+")")		$(Obj).css("background-color","rgb("+r2+", "+g2+", "+b2+")");}function mOverSelectColor(Obj,r,g,b,r2,g2,b2){	$(Obj).css("cursor",'pointer');	if(tr_seleccionado2!=null)		$(tr_seleccionado2).css("background-color",'#FFFFFF');	$(Obj).css("background-color", "rgb("+r+", "+g+", "+b+")");	tr_seleccionado2=Obj;}function mOutColor(Obj,r,g,b,r2,g2,b2){	$(Obj).css("cursor",'default');			if($(Obj).css("background-color") !="rgb("+r+", "+g+", "+b+")")		$(Obj).css("background-color",  '#FFFFFF');			}function formatoMoneda(num){	num = num.toString().replace(/\$|\,/g,'');		if (isNaN(num))		num = '0';		var signo = (num == (num = Math.abs(num)));	num = Math.floor(num * 100 + 0.50000000001);	centavos = num % 100;	num = Math.floor(num / 100).toString();		if (centavos < 10)	centavos = '0' + centavos;		for (var i = 0; i < Math.floor((num.length - (1 + i)) / 3); i++)	num = num.substring(0, num.length - (4 * i + 3)) + ',' + num.substring(num.length - (4 * i + 3));		return (((signo) ? '' : '-') +  num + '.' + centavos);}