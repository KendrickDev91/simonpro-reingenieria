//Funciones para imprimir utilizando scriptx

/*    <script type="text/javascript" language="jscript"> */

var supported=false;
function myPreview() 
{
	if(supported)
	{
		displayPrint();
		factory.printing.Preview();
		displayNormal();
	}
	else
	{
		_myPrint();
	}
}
	

function myPrint()
{
	if(supported)
	{
		displayPrint();
		factory.printing.Print();
		displayNormal();
	}
	else
	{
		_myPrint();
	}	
}


function displayPrint()
{
	if(obj=document.getElementById("no_print1"))
	{//alert('1');
		obj.style.display="none";
		obj.style.visibility="hidden";
	}	if(obj=document.getElementById("no_print2"))	{//alert('1');		obj.style.display="none";		obj.style.visibility="hidden";	}	if(obj=document.getElementById("no_print3"))	{//alert('1');		obj.style.display="none";		obj.style.visibility="hidden";	}
}

function displayNormal()
{
	if(obj=document.getElementById("no_print1"))
	{		//alert('2 normal');
		obj.style.display="";
		obj.style.visibility="visible";
	}	if(obj=document.getElementById("no_print2"))	{		//alert('2 normal');		obj.style.display="";		obj.style.visibility="visible";	}	if(obj=document.getElementById("no_print3"))	{		//alert('2 normal');		obj.style.display="";		obj.style.visibility="visible";	}
}

function _myPrint()
{
	displayPrint();
	window.print();
	displayNormal();
}
		
	/*
	function viewinit() 
	{
		if (factory.object) 
		{
			factory.printing.header = ""
			factory.printing.footer = "<?php echo $nombre_sistema." - ©2007 Tecnológica SRL - ".my_now()." - ".my_hour(); ?>";
			factory.printing.leftMargin = 20;
			factory.printing.topMargin = 20;
			factory.printing.rightMargin = 20;
			factory.printing.bottomMargin = 20;
			factory.printing.portrait = false;
			if(factory.printing.IsTemplateSupported())
			{
				supported=true;
			}
		}			
		myPreview();
		window.close();
	}
</script>
<div style="display:none">
	<object id="factory" style="display:none"
		viewastext classid="clsid:1663ED61-23EB-11D2-B92F-008048FDD814"
		codebase="../lib/scriptx/smsx.cab#Version=6,3,435,20">
		<param name="PerUser" value="true">
	   <!-- <param name="template" value="MeadCo://IE7" />-->
	</object>     
</div>
*/