<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "tipo_financiadorinfo.php" ?>
<?php include "userfn7.php" ?>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT"); // Date in the past
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT"); // Always modified
header("Cache-Control: private, no-store, no-cache, must-revalidate"); // HTTP/1.1 
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache"); // HTTP/1.0
?>
<?php

// Create page object
$tipo_financiador_add = new ctipo_financiador_add();
$Page =& $tipo_financiador_add;

// Page init
$tipo_financiador_add->Page_Init();

// Page main
$tipo_financiador_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var tipo_financiador_add = new ew_Page("tipo_financiador_add");

// page properties
tipo_financiador_add.PageID = "add"; // page ID
tipo_financiador_add.FormID = "ftipo_financiadoradd"; // form ID
var EW_PAGE_ID = tipo_financiador_add.PageID; // for backward compatibility

// extend page with ValidateForm function
tipo_financiador_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_tipo_financiador"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($tipo_financiador->tipo_financiador->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_controlable"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($tipo_financiador->controlable->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
tipo_financiador_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
tipo_financiador_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
tipo_financiador_add.ValidateRequired = false; // no JavaScript validation
<?php } ?>

//-->
</script>
<script language="JavaScript" type="text/javascript">
<!--

// Write your client script here, no need to add script tags.
// To include another .js script, use:
// ew_ClientScriptInclude("my_javascript.js"); 
//-->

</script>
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $tipo_financiador->TableCaption() ?><br><br>
<a href="<?php echo $tipo_financiador->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$tipo_financiador_add->ShowMessage();
?>
<form name="ftipo_financiadoradd" id="ftipo_financiadoradd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return tipo_financiador_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="tipo_financiador">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($tipo_financiador->tipo_financiador->Visible) { // tipo_financiador ?>
	<tr<?php echo $tipo_financiador->tipo_financiador->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $tipo_financiador->tipo_financiador->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $tipo_financiador->tipo_financiador->CellAttributes() ?>><span id="el_tipo_financiador">
<input type="text" name="x_tipo_financiador" id="x_tipo_financiador" title="<?php echo $tipo_financiador->tipo_financiador->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $tipo_financiador->tipo_financiador->EditValue ?>"<?php echo $tipo_financiador->tipo_financiador->EditAttributes() ?>>
</span><?php echo $tipo_financiador->tipo_financiador->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($tipo_financiador->controlable->Visible) { // controlable ?>
	<tr<?php echo $tipo_financiador->controlable->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $tipo_financiador->controlable->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $tipo_financiador->controlable->CellAttributes() ?>><span id="el_controlable">
<input type="text" name="x_controlable" id="x_controlable" title="<?php echo $tipo_financiador->controlable->FldTitle() ?>" size="30" value="<?php echo $tipo_financiador->controlable->EditValue ?>"<?php echo $tipo_financiador->controlable->EditAttributes() ?>>
</span><?php echo $tipo_financiador->controlable->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("AddBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$tipo_financiador_add->Page_Terminate();
?>
<?php

//
// Page class
//
class ctipo_financiador_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'tipo_financiador';

	// Page object name
	var $PageObjName = 'tipo_financiador_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) $PageUrl .= "t=" . $tipo_financiador->TableVar . "&"; // Add page token
		return $PageUrl;
	}

	// Page URLs
	var $AddUrl;
	var $EditUrl;
	var $CopyUrl;
	var $DeleteUrl;
	var $ViewUrl;
	var $ListUrl;

	// Export URLs
	var $ExportPrintUrl;
	var $ExportHtmlUrl;
	var $ExportExcelUrl;
	var $ExportWordUrl;
	var $ExportXmlUrl;
	var $ExportCsvUrl;

	// Update URLs
	var $InlineAddUrl;
	var $InlineCopyUrl;
	var $InlineEditUrl;
	var $GridAddUrl;
	var $GridEditUrl;
	var $MultiDeleteUrl;
	var $MultiUpdateUrl;

	// Message
	function getMessage() {
		return @$_SESSION[EW_SESSION_MESSAGE];
	}

	function setMessage($v) {
		if (@$_SESSION[EW_SESSION_MESSAGE] <> "") { // Append
			$_SESSION[EW_SESSION_MESSAGE] .= "<br>" . $v;
		} else {
			$_SESSION[EW_SESSION_MESSAGE] = $v;
		}
	}

	// Show message
	function ShowMessage() {
		$sMessage = $this->getMessage();
		$this->Message_Showing($sMessage);
		if ($sMessage <> "") { // Message in Session, display
			echo "<p><span class=\"ewMessage\">" . $sMessage . "</span></p>";
			$_SESSION[EW_SESSION_MESSAGE] = ""; // Clear message in Session
		}
	}

	// Validate page request
	function IsPageRequest() {
		global $objForm, $tipo_financiador;
		if ($tipo_financiador->UseTokenInUrl) {
			if ($objForm)
				return ($tipo_financiador->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($tipo_financiador->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ctipo_financiador_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (tipo_financiador)
		$GLOBALS["tipo_financiador"] = new ctipo_financiador();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'tipo_financiador', TRUE);

		// Start timer
		$GLOBALS["gsTimer"] = new cTimer();

		// Open connection
		$conn = ew_Connect();
	}

	// 
	//  Page_Init
	//
	function Page_Init() {
		global $gsExport, $gsExportFile, $UserProfile, $Language, $Security, $objForm;
		global $tipo_financiador;

		// Create form object
		$objForm = new cFormObj();

		// Global Page Loading event (in userfn*.php)
		Page_Loading();

		// Page Load event
		$this->Page_Load();
	}

	//
	// Page_Terminate
	//
	function Page_Terminate($url = "") {
		global $conn;

		// Page Unload event
		$this->Page_Unload();

		// Global Page Unloaded event (in userfn*.php)
		Page_Unloaded();

		 // Close connection
		$conn->Close();

		// Go to URL if specified
		$this->Page_Redirecting($url);
		if ($url <> "") {
			if (!EW_DEBUG_ENABLED && ob_get_length())
				ob_end_clean();
			header("Location: " . $url);
		}
		exit();
	}
	var $sDbMasterFilter = "";
	var $sDbDetailFilter = "";
	var $lPriv = 0;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $tipo_financiador;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["tipo_financiador"] != "") {
		  $tipo_financiador->tipo_financiador->setQueryStringValue($_GET["tipo_financiador"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $tipo_financiador->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$tipo_financiador->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $tipo_financiador->CurrentAction = "C"; // Copy record
		  } else {
		    $tipo_financiador->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($tipo_financiador->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("tipo_financiadorlist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$tipo_financiador->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $tipo_financiador->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$tipo_financiador->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $tipo_financiador;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $tipo_financiador;
		$tipo_financiador->controlable->CurrentValue = 0;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $tipo_financiador;
		$tipo_financiador->tipo_financiador->setFormValue($objForm->GetValue("x_tipo_financiador"));
		$tipo_financiador->controlable->setFormValue($objForm->GetValue("x_controlable"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $tipo_financiador;
		$tipo_financiador->tipo_financiador->CurrentValue = $tipo_financiador->tipo_financiador->FormValue;
		$tipo_financiador->controlable->CurrentValue = $tipo_financiador->controlable->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $tipo_financiador;
		$sFilter = $tipo_financiador->KeyFilter();

		// Call Row Selecting event
		$tipo_financiador->Row_Selecting($sFilter);

		// Load SQL based on filter
		$tipo_financiador->CurrentFilter = $sFilter;
		$sSql = $tipo_financiador->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$tipo_financiador->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $tipo_financiador;
		$tipo_financiador->tipo_financiador->setDbValue($rs->fields('tipo_financiador'));
		$tipo_financiador->controlable->setDbValue($rs->fields('controlable'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $tipo_financiador;

		// Initialize URLs
		// Call Row_Rendering event

		$tipo_financiador->Row_Rendering();

		// Common render codes for all row types
		// tipo_financiador

		$tipo_financiador->tipo_financiador->CellCssStyle = ""; $tipo_financiador->tipo_financiador->CellCssClass = "";
		$tipo_financiador->tipo_financiador->CellAttrs = array(); $tipo_financiador->tipo_financiador->ViewAttrs = array(); $tipo_financiador->tipo_financiador->EditAttrs = array();

		// controlable
		$tipo_financiador->controlable->CellCssStyle = ""; $tipo_financiador->controlable->CellCssClass = "";
		$tipo_financiador->controlable->CellAttrs = array(); $tipo_financiador->controlable->ViewAttrs = array(); $tipo_financiador->controlable->EditAttrs = array();
		if ($tipo_financiador->RowType == EW_ROWTYPE_VIEW) { // View row

			// tipo_financiador
			$tipo_financiador->tipo_financiador->ViewValue = $tipo_financiador->tipo_financiador->CurrentValue;
			$tipo_financiador->tipo_financiador->CssStyle = "";
			$tipo_financiador->tipo_financiador->CssClass = "";
			$tipo_financiador->tipo_financiador->ViewCustomAttributes = "";

			// controlable
			$tipo_financiador->controlable->ViewValue = $tipo_financiador->controlable->CurrentValue;
			$tipo_financiador->controlable->CssStyle = "";
			$tipo_financiador->controlable->CssClass = "";
			$tipo_financiador->controlable->ViewCustomAttributes = "";

			// tipo_financiador
			$tipo_financiador->tipo_financiador->HrefValue = "";
			$tipo_financiador->tipo_financiador->TooltipValue = "";

			// controlable
			$tipo_financiador->controlable->HrefValue = "";
			$tipo_financiador->controlable->TooltipValue = "";
		} elseif ($tipo_financiador->RowType == EW_ROWTYPE_ADD) { // Add row

			// tipo_financiador
			$tipo_financiador->tipo_financiador->EditCustomAttributes = "";
			$tipo_financiador->tipo_financiador->EditValue = ew_HtmlEncode($tipo_financiador->tipo_financiador->CurrentValue);

			// controlable
			$tipo_financiador->controlable->EditCustomAttributes = "";
			$tipo_financiador->controlable->EditValue = ew_HtmlEncode($tipo_financiador->controlable->CurrentValue);
		}

		// Call Row Rendered event
		if ($tipo_financiador->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$tipo_financiador->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $tipo_financiador;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($tipo_financiador->tipo_financiador->FormValue) && $tipo_financiador->tipo_financiador->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $tipo_financiador->tipo_financiador->FldCaption();
		}
		if (!ew_CheckInteger($tipo_financiador->controlable->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $tipo_financiador->controlable->FldErrMsg();
		}

		// Return validate result
		$ValidateForm = ($gsFormError == "");

		// Call Form_CustomValidate event
		$sFormCustomError = "";
		$ValidateForm = $ValidateForm && $this->Form_CustomValidate($sFormCustomError);
		if ($sFormCustomError <> "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $sFormCustomError;
		}
		return $ValidateForm;
	}

	// Add record
	function AddRow() {
		global $conn, $Language, $Security, $tipo_financiador;

		// Check if key value entered
		if ($tipo_financiador->tipo_financiador->CurrentValue == "") {
			$this->setMessage($Language->Phrase("InvalidKeyValue"));
			return FALSE;
		}

		// Check for duplicate key
		$bCheckKey = TRUE;
		$sFilter = $tipo_financiador->KeyFilter();
		if ($bCheckKey) {
			$rsChk = $tipo_financiador->LoadRs($sFilter);
			if ($rsChk && !$rsChk->EOF) {
				$sKeyErrMsg = str_replace("%f", $sFilter, $Language->Phrase("DupKey"));
				$this->setMessage($sKeyErrMsg);
				$rsChk->Close();
				return FALSE;
			}
		}
		if ($tipo_financiador->tipo_financiador->CurrentValue <> "") { // Check field with unique index
			$sFilter = "(tipo_financiador = '" . ew_AdjustSql($tipo_financiador->tipo_financiador->CurrentValue) . "')";
			$rsChk = $tipo_financiador->LoadRs($sFilter);
			if ($rsChk && !$rsChk->EOF) {
				$sIdxErrMsg = str_replace("%f", 'tipo_financiador', $Language->Phrase("DupIndex"));
				$sIdxErrMsg = str_replace("%v", $tipo_financiador->tipo_financiador->CurrentValue, $sIdxErrMsg);
				$this->setMessage($sIdxErrMsg);
				$rsChk->Close();
				return FALSE;
			}
		}
		$rsnew = array();

		// tipo_financiador
		$tipo_financiador->tipo_financiador->SetDbValueDef($rsnew, $tipo_financiador->tipo_financiador->CurrentValue, "", FALSE);

		// controlable
		$tipo_financiador->controlable->SetDbValueDef($rsnew, $tipo_financiador->controlable->CurrentValue, 0, TRUE);

		// Call Row Inserting event
		$bInsertRow = $tipo_financiador->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($tipo_financiador->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($tipo_financiador->CancelMessage <> "") {
				$this->setMessage($tipo_financiador->CancelMessage);
				$tipo_financiador->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {

			// Call Row Inserted event
			$tipo_financiador->Row_Inserted($rsnew);
		}
		return $AddRow;
	}

	// Page Load event
	function Page_Load() {

		//echo "Page Load";
	}

	// Page Unload event
	function Page_Unload() {

		//echo "Page Unload";
	}

	// Page Redirecting event
	function Page_Redirecting(&$url) {

		// Example:
		//$url = "your URL";

	}

	// Message Showing event
	function Message_Showing(&$msg) {

		// Example:
		//$msg = "your new message";

	}

	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
