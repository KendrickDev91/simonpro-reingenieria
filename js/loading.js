//Para mostrar la ventana de cargando...

xajax.callback.global.onRequest = function(oRequest) {
	 //sm('loading',150,100);
	 var scrollHeight=0;
	 //$('loading').style.top=((posTop()+pageHeight()+getScrollHeight()-40)/2)+"px";	 //$('#loading').css("top",((posTop()+pageHeight()+getScrollHeight()-40)/2)+"px");	 $('#loading').show();
	 //alert($('loading').style.top);
	// $('#loading').css("display",'block');
}
xajax.callback.global.onComplete = function(oRequest) {
	//hm('loading');
	//$('#loading').css("display",'none');	 $('#loading').hide();
}function showLoading() {	 $('#loading').show();}function hideLoading() {	 $('#loading').hide();}