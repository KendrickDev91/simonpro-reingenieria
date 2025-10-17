<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "periodicidadinfo.php" ?>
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
$periodicidad_add = new cperiodicidad_add();
$Page =& $periodicidad_add;

// Page init
$periodicidad_add->Page_Init();

// Page main
$periodicidad_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var periodicidad_add = new ew_Page("periodicidad_add");

// page properties
periodicidad_add.PageID = "add"; // page ID
periodicidad_add.FormID = "fperiodicidadadd"; // form ID
var EW_PAGE_ID = periodicidad_add.PageID; // for backward compatibility

// extend page with ValidateForm function
periodicidad_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_ipe_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($periodicidad->ipe_nom->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_ipe_dias"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($periodicidad->ipe_dias->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_ipe_dias"];
		if (elm && !ew_CheckInteger(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($periodicidad->ipe_dias->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
periodicidad_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
periodicidad_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
periodicidad_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $periodicidad->TableCaption() ?><br><br>
<a href="<?php echo $periodicidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$periodicidad_add->ShowMessage();
?>
<form name="fperiodicidadadd" id="fperiodicidadadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return periodicidad_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="periodicidad">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($periodicidad->ipe_nom->Visible) { // ipe_nom ?>
	<tr<?php echo $periodicidad->ipe_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $periodicidad->ipe_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $periodicidad->ipe_nom->CellAttributes() ?>><span id="el_ipe_nom">
<input type="text" name="x_ipe_nom" id="x_ipe_nom" title="<?php echo $periodicidad->ipe_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $periodicidad->ipe_nom->EditValue ?>"<?php echo $periodicidad->ipe_nom->EditAttributes() ?>>
</span><?php echo $periodicidad->ipe_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($periodicidad->ipe_dias->Visible) { // ipe_dias ?>
	<tr<?php echo $periodicidad->ipe_dias->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $periodicidad->ipe_dias->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $periodicidad->ipe_dias->CellAttributes() ?>><span id="el_ipe_dias">
<input type="text" name="x_ipe_dias" id="x_ipe_dias" title="<?php echo $periodicidad->ipe_dias->FldTitle() ?>" size="30" value="<?php echo $periodicidad->ipe_dias->EditValue ?>"<?php echo $periodicidad->ipe_dias->EditAttributes() ?>>
</span><?php echo $periodicidad->ipe_dias->CustomMsg ?></td>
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
$periodicidad_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cperiodicidad_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'periodicidad';

	// Page object name
	var $PageObjName = 'periodicidad_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $periodicidad;
		if ($periodicidad->UseTokenInUrl) $PageUrl .= "t=" . $periodicidad->TableVar . "&"; // Add page token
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
		global $objForm, $periodicidad;
		if ($periodicidad->UseTokenInUrl) {
			if ($objForm)
				return ($periodicidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($periodicidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cperiodicidad_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (periodicidad)
		$GLOBALS["periodicidad"] = new cperiodicidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'periodicidad', TRUE);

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
		global $periodicidad;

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
		global $objForm, $Language, $gsFormError, $periodicidad;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["ipe_cod"] != "") {
		  $periodicidad->ipe_cod->setQueryStringValue($_GET["ipe_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $periodicidad->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$periodicidad->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $periodicidad->CurrentAction = "C"; // Copy record
		  } else {
		    $periodicidad->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($periodicidad->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("periodicidadlist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$periodicidad->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $periodicidad->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$periodicidad->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $periodicidad;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $periodicidad;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $periodicidad;
		$periodicidad->ipe_nom->setFormValue($objForm->GetValue("x_ipe_nom"));
		$periodicidad->ipe_dias->setFormValue($objForm->GetValue("x_ipe_dias"));
		$periodicidad->ipe_cod->setFormValue($objForm->GetValue("x_ipe_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $periodicidad;
		$periodicidad->ipe_cod->CurrentValue = $periodicidad->ipe_cod->FormValue;
		$periodicidad->ipe_nom->CurrentValue = $periodicidad->ipe_nom->FormValue;
		$periodicidad->ipe_dias->CurrentValue = $periodicidad->ipe_dias->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $periodicidad;
		$sFilter = $periodicidad->KeyFilter();

		// Call Row Selecting event
		$periodicidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$periodicidad->CurrentFilter = $sFilter;
		$sSql = $periodicidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$periodicidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $periodicidad;
		$periodicidad->ipe_cod->setDbValue($rs->fields('ipe_cod'));
		$periodicidad->ipe_nom->setDbValue($rs->fields('ipe_nom'));
		$periodicidad->ipe_dias->setDbValue($rs->fields('ipe_dias'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $periodicidad;

		// Initialize URLs
		// Call Row_Rendering event

		$periodicidad->Row_Rendering();

		// Common render codes for all row types
		// ipe_nom

		$periodicidad->ipe_nom->CellCssStyle = ""; $periodicidad->ipe_nom->CellCssClass = "";
		$periodicidad->ipe_nom->CellAttrs = array(); $periodicidad->ipe_nom->ViewAttrs = array(); $periodicidad->ipe_nom->EditAttrs = array();

		// ipe_dias
		$periodicidad->ipe_dias->CellCssStyle = ""; $periodicidad->ipe_dias->CellCssClass = "";
		$periodicidad->ipe_dias->CellAttrs = array(); $periodicidad->ipe_dias->ViewAttrs = array(); $periodicidad->ipe_dias->EditAttrs = array();
		if ($periodicidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// ipe_cod
			$periodicidad->ipe_cod->ViewValue = $periodicidad->ipe_cod->CurrentValue;
			$periodicidad->ipe_cod->CssStyle = "";
			$periodicidad->ipe_cod->CssClass = "";
			$periodicidad->ipe_cod->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->ViewValue = $periodicidad->ipe_nom->CurrentValue;
			$periodicidad->ipe_nom->CssStyle = "";
			$periodicidad->ipe_nom->CssClass = "";
			$periodicidad->ipe_nom->ViewCustomAttributes = "";

			// ipe_dias
			$periodicidad->ipe_dias->ViewValue = $periodicidad->ipe_dias->CurrentValue;
			$periodicidad->ipe_dias->ViewValue = ew_FormatNumber($periodicidad->ipe_dias->ViewValue, 0, -2, -2, -2);
			$periodicidad->ipe_dias->CssStyle = "";
			$periodicidad->ipe_dias->CssClass = "";
			$periodicidad->ipe_dias->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->HrefValue = "";
			$periodicidad->ipe_nom->TooltipValue = "";

			// ipe_dias
			$periodicidad->ipe_dias->HrefValue = "";
			$periodicidad->ipe_dias->TooltipValue = "";
		} elseif ($periodicidad->RowType == EW_ROWTYPE_ADD) { // Add row

			// ipe_nom
			$periodicidad->ipe_nom->EditCustomAttributes = "";
			$periodicidad->ipe_nom->EditValue = ew_HtmlEncode($periodicidad->ipe_nom->CurrentValue);

			// ipe_dias
			$periodicidad->ipe_dias->EditCustomAttributes = "";
			$periodicidad->ipe_dias->EditValue = ew_HtmlEncode($periodicidad->ipe_dias->CurrentValue);
		}

		// Call Row Rendered event
		if ($periodicidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$periodicidad->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $periodicidad;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($periodicidad->ipe_nom->FormValue) && $periodicidad->ipe_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $periodicidad->ipe_nom->FldCaption();
		}
		if (!is_null($periodicidad->ipe_dias->FormValue) && $periodicidad->ipe_dias->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $periodicidad->ipe_dias->FldCaption();
		}
		if (!ew_CheckInteger($periodicidad->ipe_dias->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $periodicidad->ipe_dias->FldErrMsg();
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
		global $conn, $Language, $Security, $periodicidad;
		$rsnew = array();

		// ipe_nom
		$periodicidad->ipe_nom->SetDbValueDef($rsnew, $periodicidad->ipe_nom->CurrentValue, "", FALSE);

		// ipe_dias
		$periodicidad->ipe_dias->SetDbValueDef($rsnew, $periodicidad->ipe_dias->CurrentValue, 0, FALSE);

		// Call Row Inserting event
		$bInsertRow = $periodicidad->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($periodicidad->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($periodicidad->CancelMessage <> "") {
				$this->setMessage($periodicidad->CancelMessage);
				$periodicidad->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$periodicidad->ipe_cod->setDbValue($conn->Insert_ID());
			$rsnew['ipe_cod'] = $periodicidad->ipe_cod->DbValue;

			// Call Row Inserted event
			$periodicidad->Row_Inserted($rsnew);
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
