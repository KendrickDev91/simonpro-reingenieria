package clases  
{ 
   import flash.events.EventDispatcher; 
   // 
   public class ClaseDispatcher extends EventDispatcher 
   { 
      private static var _instancia:ClaseDispatcher; 
      
          // Constantes de Interacción con el Servidor Remoto 
     public static const onUploadProgress = "Uploading..."; 
     public static const onDownloadProgress = "Uploading..."; 
     public static const onUploadComplete = "Upload is Finished"; 
     public static const onDownloadComplete = "Download is Finished";       
     // 
      public function ClaseDispatcher(s:Singleton) { } 
      
      public static function getInstancia():ClaseDispatcher 
      { 
         if (_instancia == null) { 
            ClaseDispatcher._instancia = new ClaseDispatcher(new Singleton); 
         } 
         return _instancia; 
      } 
   } 
} 
class Singleton{}