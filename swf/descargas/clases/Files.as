package clases { 
    
   import flash.events.*; 
   import flash.net.*; 
   import clases.ClaseDispatcher; 
    
   public class Files { 
       
      private var dispatcher:ClaseDispatcher; 
      private var fileUpload:FileReference = new FileReference(); 
      private var fileDownload:FileReference = new FileReference(); 
       
      private var path:String; 
      private var file_uploaded:String; 
      private var file_downloaded:String; 
      private var file_renamed:String; 
      private var extension:String; 
      private var new_name:String; 
      private var proyect:String; 
       
      private var bytes:Number; 
      private var total:Number;    
       
      private var filters:Array = []; 
       
      function Files(Path:String, Proyect:String ) { 
         dispatcher = ClaseDispatcher.getInstancia(); 
         path = Path; 
         proyect = Proyect; 
      } 
      private function doSelect(e:Event):void { 
          var file:FileReference = FileReference(e.target); 
          new_name = proyect + "_" + file.name.substr(0, 3) + "_" + Math.round(Math.random() * 9999999) + file.name.substr(file.name.lastIndexOf(".")); 
          extension = file.name.substr(file.name.lastIndexOf(".")); 
          fileUpload.upload(new URLRequest(path + "uploadFile.php?naming=" + new_name)); 
          file_uploaded = file.name; 
          file_renamed = new_name; 
      } 
      private function doComplete(e:Event):void { 
         dispatcher.dispatchEvent(new Event(ClaseDispatcher.onUploadComplete)); 
         fileUpload.removeEventListener(ProgressEvent.PROGRESS, doProgress); 
         fileUpload.removeEventListener(Event.COMPLETE, doComplete); 
      } 
      private function doCompleteDownload(e:Event):void { 
         dispatcher.dispatchEvent(new Event(ClaseDispatcher.onDownloadComplete)); 
         fileDownload.removeEventListener(ProgressEvent.PROGRESS, doProgressDownload); 
         fileDownload.removeEventListener(Event.COMPLETE, doCompleteDownload); 
      } 
      private function doProgress(e:ProgressEvent):void { 
         fileUpload.removeEventListener(Event.SELECT, doSelect); 
         var file:FileReference = FileReference(e.target); 
         bytes = e.bytesLoaded; 
         total = e.bytesTotal; 
         dispatcher.dispatchEvent(new Event(ClaseDispatcher.onUploadProgress)); 
      } 
      private function doProgressDownload(e:ProgressEvent):void { 
         bytes = e.bytesLoaded; 
         total = e.bytesTotal; 
         total = e.bytesTotal; 
         dispatcher.dispatchEvent(new Event(ClaseDispatcher.onDownloadProgress)); 
      } 
      public function addFilter(Name:String, Ext:String) { 
         filters.push(new FileFilter(Name, Ext)); 
      } 
      public function upload():void { 
         fileUpload.browse(filters); 
         fileUpload.addEventListener(Event.SELECT, doSelect); 
         fileUpload.addEventListener(Event.COMPLETE, doComplete); 
         fileUpload.addEventListener(ProgressEvent.PROGRESS, doProgress); 
      } 
      public function download(File:String,nombre_descarga:String):void { 
         file_downloaded = File; 
         fileDownload.download(new URLRequest(path + file_downloaded),nombre_descarga); 
         fileDownload.addEventListener(Event.COMPLETE, doCompleteDownload); 
         fileDownload.addEventListener(ProgressEvent.PROGRESS, doProgressDownload); 
      } 
      public function get _bytes():Number { 
         return bytes; 
      } 
      public function get _total():Number { 
         return total; 
      } 
      public function get _file():String { 
         return file_uploaded; 
      } 
      public function get _fileRenamed():String{ 
         return file_renamed; 
      } 
      public function get _ext():String { 
         return extension; 
      } 
      public function get _path():String { 
         return path; 
      } 
      public function set _path(Path:String):void { 
         path = Path; 
      } 
   } 
}