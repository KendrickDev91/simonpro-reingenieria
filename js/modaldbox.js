// Modal Dialog Box
// copyright 8th July 2006 by Stephen Chapman
// updated 31th August 2007 by Luis Rodríguez Baeny (luis.rb@hotmail.com)
// http://javascript.about.com/
// permission to use this Javascript on your web page is granted
// provided that all of the code in this script (including these
// comments) is used without any alteration


function getScrollWidth()
{
   var w = window.pageXOffset ||
           document.body.scrollLeft ||
           document.documentElement.scrollLeft;
           
   return w ? w : 0;
}

function getScrollHeight()
{
   var h = window.pageYOffset ||
           document.body.scrollTop ||
           document.documentElement.scrollTop;
           
   return h ? h : 0;
}

function setScrollHeight(newHeight)
{
	if(window.pageYOffset!='undefined')
	{
		window.pageYOffset=newHeight;
	}
	if(document.body.scrollTop!='undefined')
	{
		document.body.scrollTop=newHeight;
	}
	if(document.documentElement.scrollTop!='undefined')
	{
		document.documentElement.scrollTop=newHeight;
	}
}

function pageWidth(){
		return window.innerWidth != null? window.innerWidth: document.documentElement && document.documentElement.clientWidth ? document.documentElement.clientWidth:document.body != null? document.body.clientWidth:null;
}

function pageHeight(){
	return window.innerHeight != null? window.innerHeight: document.documentElement && document.documentElement.clientHeight ? document.documentElement.clientHeight:document.body != null? document.body.clientHeight:null;
}

function posLeft(){
	return typeof window.pageXOffset != 'undefined' ? window.pageXOffset:document.documentElement && document.documentElement.scrollLeft? document.documentElement.scrollLeft:document.body.scrollLeft? document.body.scrollLeft:0;
}

function posTop(){
	return typeof window.pageYOffset != 'undefined' ? window.pageYOffset:document.documentElement && document.documentElement.scrollTop? document.documentElement.scrollTop: document.body.scrollTop?document.body.scrollTop:0;
}

function $(x){
	return document.getElementById(x);
}

function scrollFix(){
	var obol=$('ol');
		obol.css("top",posTop()+'px');		obol.css("top",posLeft()+'px');
}

function sizeFix(){
	var obol=$('ol');
	obol.css("height",pageHeight()+'px');
	obol.css("width",pageWidth()+'px');
}

function kp(e){
	ky=e?e.which:event.keyCode;
	if(ky==88||ky==120)hm();
	return false
}

function inf(h){	tag=document.getElementsByTagName('select');	for(i=tag.length-1;i>=0;i--)	{		/*if(tag[i].title!='box')			tag[i].style.visibility=h;*/	}		/*	tag=document.getElementsByTagName('iframe');	for(i=tag.length-1;i>=0;i--)		tag[i].style.visibility=h;	*/	tag=document.getElementsByTagName('object');	for(i=tag.length-1;i>=0;i--)		tag[i].style.visibility=h;
}

//var pScrollHeight=0;

function sm(obl, wd, ht){	
	var h='hidden';
	var b='block';
	var p='px';		var obol=$('#ol');	var obbxd = $('#mbd');
			obbxd.html($('#'+obl).html()) ;
	//obbxd.css("height",pageHeight()+p);
	//obbxd.css("width",pageWidth()+p);
	obbxd.css("top",posTop()+p);
	obbxd.css("left",posLeft()+p);
	obbxd.css("display",b);
	var tp=posTop()+((pageHeight()-ht)/2)-12;
	var lt=posLeft()+((pageWidth()-wd)/2)-12;
	var obbx=$('#mbox');
		

	
	obbx.css("top",(tp<0?0:tp)+p);		
	obbx.css("left",(lt<0?0:lt)+p);
	obbx.css("width",wd+p);
	obbx.css("height",ht+p);
	inf(h);
	obbx.css("display",b);


	return false;
}

function hm(){
	var v='visible';
	var n='none';
	$('#ol').css("display",n);
	$('#mbox').css("display",n);
	inf(v);
	document.onkeypress=''			$('#box').dialog('destroy');
	//setScrollHeight(pScrollHeight);
	//alert(pScrollHeight);
}

function initmb(){
	var ab='absolute';
	var n='none';
	var obody=document.getElementsByTagName('body')[0];
	var frag=document.createDocumentFragment();
	var obol=document.createElement('div');
	
	obol.setAttribute('id','ol');
	obol.style.display=n;
	obol.style.position=ab;
	obol.style.top=0;
	obol.style.left=0;
	obol.style.zIndex=998;
	obol.style.width='100%';
	frag.appendChild(obol);
	
	var obbx=document.createElement('div');
	
	obbx.setAttribute('id','mbox');
	obbx.style.display=n;
	obbx.style.position=ab;
	obbx.style.zIndex=999;
	
	var obl=document.createElement('span');
	
	obbx.appendChild(obl);
	
	var obbxd=document.createElement('div');
	
	obbxd.setAttribute('id','mbd');
	obl.appendChild(obbxd);
	frag.insertBefore(obbx,obol.nextSibling);
	obody.insertBefore(frag,obody.firstChild);
	window.onscroll = scrollFix;
	window.onresize = sizeFix;
}
window.onload = initmb;
