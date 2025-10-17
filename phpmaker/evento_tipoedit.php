<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "evento_tipoinfo.php" ?>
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
$evento_tipo_edit = new cevento_tipo_edit();
$Page =& $evento_tipo_edit;

// Page init
$evento_tipo_edit->Page_Init();

// Page main
$evento_tipo_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var evento_tipo_edit = new ew_Page("evento_tipo_edit");

// page properties
evento_tipo_edit.PageID = "edit"; // page ID
evento_tipo_edit.FormID = "fevento_tipoedit"; // form ID
var EW_PAGE_ID = evento_tipo_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
evento_tipo_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_evt_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($evento_tipo->evt_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
evento_tipo_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
evento_tipo_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
evento_tipo_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $evento_tipo->TableCaption() ?><br><br>
<a href="<?php echo $evento_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$evento_tipo_edit->ShowMessage();
?>
<form name="fevento_tipoedit" id="fevento_tipoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return evento_tipo_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="evento_tipo">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($evento_tipo->evt_cod->Visible) { // evt_cod ?>
	<tr<?php echo $evento_tipo->evt_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento_tipo->evt_cod->FldCaption() ?></td>
		<td<?php echo $evento_tipo->evt_cod->CellAttributes() ?>><span id="el_evt_cod">
<div<?php echo $evento_tipo->evt_cod->ViewAttributes() ?>><?php echo $evento_tipo->evt_cod->EditValue ?></div><input type="hidden" name="x_evt_cod" id="x_evt_cod" value="<?php echo ew_HtmlEncode($evento_tipo->evt_cod->CurrentValue) ?>">
</span><?php echo $evento_tipo->evt_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($evento_tipo->evt_nom->Visible) { // evt_nom ?>
	<tr<?php echo $evento_tipo->evt_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $evento_tipo->evt_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $evento_tipo->evt_nom->CellAttributes() ?>><span id="el_evt_nom">
<input type="text" name="x_evt_nom" id="x_evt_nom" title="<?php echo $evento_tipo->evt_nom->FldTitle() ?>" size="30" maxlength="60" value="<?php echo $evento_tipo->evt_nom->EditValue ?>"<?php echo $evento_tipo->evt_nom->EditAttributes() ?>>
</span><?php echo $evento_tipo->evt_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("EditBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$evento_tipo_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cevento_tipo_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'evento_tipo';

	// Page object name
	var $PageObjName = 'evento_tipo_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $evento_tipo;
		if ($evento_tipo->UseTokenInUrl) $PageUrl .= "t=" . $evento_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $evento_tipo;
		if ($evento_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($evento_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($evento_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cevento_tipo_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (evento_tipo)
		$GLOBALS["evento_tipo"] = new cevento_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'evento_tipo', TRUE);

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
		global $evento_tipo;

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
	var $sDbMasterFilter;
	var $sDbDetailFilter;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $evento_tipo;

		// Load key from QueryString
		if (@$_GET["evt_cod"] <> "")
			$evento_tipo->evt_cod->setQueryStringValue($_GET["evt_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$evento_tipo->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$evento_tipo->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$evento_tipo->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$evento_tipo->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($evento_tipo->evt_cod->CurrentValue == "")
			$this->Page_Terminate("evento_tipolist.php"); // Invalid key, return to list
		switch ($evento_tipo->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("evento_tipolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$evento_tipo->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $evento_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$evento_tipo->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$evento_tipo->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $evento_tipo;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $evento_tipo;
		$evento_tipo->evt_cod->setFormValue($objForm->GetValue("x_evt_cod"));
		$evento_tipo->evt_nom->setFormValue($objForm->GetValue("x_evt_nom"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $evento_tipo;
		$this->LoadRow();
		$evento_tipo->evt_cod->CurrentValue = $evento_tipo->evt_cod->FormValue;
		$evento_tipo->evt_nom->CurrentValue = $evento_tipo->evt_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $evento_tipo;
		$sFilter = $evento_tipo->KeyFilter();

		// Call Row Selecting event
		$evento_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$evento_tipo->CurrentFilter = $sFilter;
		$sSql = $evento_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$evento_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $evento_tipo;
		$evento_tipo->evt_cod->setDbValue($rs->fields('evt_cod'));
		$evento_tipo->evt_nom->setDbValue($rs->fields('evt_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $evento_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$evento_tipo->Row_Rendering();

		// Common render codes for all row types
		// evt_cod

		$evento_tipo->evt_cod->CellCssStyle = ""; $evento_tipo->evt_cod->CellCssClass = "";
		$evento_tipo->evt_cod->CellAttrs = array(); $evento_tipo->evt_cod->ViewAttrs = array(); $evento_tipo->evt_cod->EditAttrs = array();

		// evt_nom
		$evento_tipo->evt_nom->CellCssStyle = ""; $evento_tipo->evt_nom->CellCssClass = "";
		$evento_tipo->evt_nom->CellAttrs = array(); $evento_tipo->evt_nom->ViewAttrs = array(); $evento_tipo->evt_nom->EditAttrs = array();
		if ($evento_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// evt_cod
			$evento_tipo->evt_cod->ViewValue = $evento_tipo->evt_cod->CurrentValue;
			$evento_tipo->evt_cod->CssStyle = "";
			$evento_tipo->evt_cod->CssClass = "";
			$evento_tipo->evt_cod->ViewCustomAttributes = "";

			// evt_nom
			$evento_tipo->evt_nom->ViewValue = $evento_tipo->evt_nom->CurrentValue;
			$evento_tipo->evt_nom->CssStyle = "";
			$evento_tipo->evt_nom->CssClass = "";
			$evento_tipo->evt_nom->ViewCustomAttributes = "";

			// evt_cod
			$evento_tipo->evt_cod->HrefValue = "";
			$evento_tipo->evt_cod->TooltipValue = "";

			// evt_nom
			$evento_tipo->evt_nom->HrefValue = "";
			$evento_tipo->evt_nom->TooltipValue = "";
		} elseif ($evento_tipo->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// evt_cod
			$evento_tipo->evt_cod->EditCustomAttributes = "";
			$evento_tipo->evt_cod->EditValue = $evento_tipo->evt_cod->CurrentValue;
			$evento_tipo->evt_cod->CssStyle = "";
			$evento_tipo->evt_cod->CssClass = "";
			$evento_tipo->evt_cod->ViewCustomAttributes = "";

			// evt_nom
			$evento_tipo->evt_nom->EditCustomAttributes = "";
			$evento_tipo->evt_nom->EditValue = ew_HtmlEncode($evento_tipo->evt_nom->CurrentValue);

			// Edit refer script
			// evt_cod

			$evento_tipo->evt_cod->HrefValue = "";

			// evt_nom
			$evento_tipo->evt_nom->HrefValue = "";
		}

		// Call Row Rendered event
		if ($evento_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$evento_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $evento_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($evento_tipo->evt_nom->FormValue) && $evento_tipo->evt_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $evento_tipo->evt_nom->FldCaption();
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

	// Update record based on key values
	function EditRow() {
		global $conn, $Security, $Language, $evento_tipo;
		$sFilter = $evento_tipo->KeyFilter();
		$evento_tipo->CurrentFilter = $sFilter;
		$sSql = $evento_tipo->SQL();
		$conn->raiseErrorFn = 'ew_ErrorFn';
		$rs = $conn->Execute($sSql);
		$conn->raiseErrorFn = '';
		if ($rs === FALSE)
			return FALSE;
		if ($rs->EOF) {
			$EditRow = FALSE; // Update Failed
		} else {

			// Save old values
			$rsold =& $rs->fields;
			$rsnew = array();

			// evt_nom
			$evento_tipo->evt_nom->SetDbValueDef($rsnew, $evento_tipo->evt_nom->CurrentValue, "", FALSE);

			// Call Row Updating event
			$bUpdateRow = $evento_tipo->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($evento_tipo->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($evento_tipo->CancelMessage <> "") {
					$this->setMessage($evento_tipo->CancelMessage);
					$evento_tipo->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$evento_tipo->Row_Updated($rsold, $rsnew);
		$rs->Close();
		return $EditRow;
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
