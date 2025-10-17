package fvalle
{
	public class CartonPersona
    {
		public var texto_ini:String="";
		public var titulo_des:String="";
		public var nombre_usu:String="";
		public var descrip:String="";
		public var fecha:String="";
		
		public var firma1:String="";
		public var firma1_cargo:String="";
		public var firma1_instit:String="";
		public var firma2:String="";
		public var firma2_cargo:String="";
		public var firma2_instit:String="";
		public var firma3:String="";
		public var firma3_cargo:String="";
		public var firma3_instit:String="";
		public var dir_img1:String="";
		
		public var dir_img1_firma:String="";
		public var dir_img2_firma:String="";
		public var dir_img3_firma:String="";
		
		public function CartonPersona(texto_ini:String="",titulo_des:String="",nombre_usu:String="",descrip:String="",fecha:String=""
					,firma1:String="",firma1_cargo:String="",firma1_instit:String=""
					,firma2:String="",firma2_cargo:String="",firma2_instit:String=""
					,firma3:String="",firma3_cargo:String="",firma3_instit:String=""
					,dir_img1:String="",dir_img1_firma:String="",dir_img2_firma:String="",dir_img3_firma:String="")
		{
			
			this.texto_ini=texto_ini;
			this.titulo_des=titulo_des;
			this.nombre_usu=nombre_usu;
			this.descrip=descrip;
			this.fecha=fecha;
			
			this.firma1=firma1;
			this.firma1_cargo=firma1_cargo;
			this.firma1_instit=firma1_instit;
			this.firma2=firma2;
			this.firma2_cargo=firma2_cargo;
			this.firma2_instit=firma2_instit;
			this.firma3=firma3;
			this.firma3_cargo=firma3_cargo;
			this.firma3_instit=firma3_instit;
			this.dir_img1=dir_img1;
			
			this.dir_img1_firma=dir_img1_firma;
			this.dir_img2_firma=dir_img2_firma;
			this.dir_img3_firma=dir_img3_firma;
		}
	}
}

	
