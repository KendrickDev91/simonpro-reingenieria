<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "listaactividadinfo.php" ?>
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
$listaactividad_edit = new clistaactividad_edit();
$Page =& $listaactividad_edit;

// Page init
$listaactividad_edit->Page_Init();

// Page main
$listaactividad_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var listaactividad_edit = new ew_Page("listaactividad_edit");

// page properties
listaactividad_edit.PageID = "edit"; // page ID
listaactividad_edit.FormID = "flistaactividadedit"; // form ID
var EW_PAGE_ID = listaactividad_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
listaactividad_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_lac_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($listaactividad->lac_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
listaactividad_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
listaactividad_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
listaactividad_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $listaactividad->TableCaption() ?><br><br>
<a href="<?php echo $listaactividad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$listaactividad_edit->ShowMessage();
?>
<form name="flistaactividadedit" id="flistaactividadedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return listaactividad_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="listaactividad">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($listaactividad->lac_cod->Visible) { // lac_cod ?>
	<tr<?php echo $listaactividad->lac_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_cod->FldCaption() ?></td>
		<td<?php echo $listaactividad->lac_cod->CellAttributes() ?>><span id="el_lac_cod">
<div<?php echo $listaactividad->lac_cod->ViewAttributes() ?>><?php echo $listaactividad->lac_cod->EditValue ?></div><input type="hidden" name="x_lac_cod" id="x_lac_cod" value="<?php echo ew_HtmlEncode($listaactividad->lac_cod->CurrentValue) ?>">
</span><?php echo $listaactividad->lac_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($listaactividad->lac_nom->Visible) { // lac_nom ?>
	<tr<?php echo $listaactividad->lac_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $listaactividad->lac_nom->CellAttributes() ?>><span id="el_lac_nom">
<input type="text" name="x_lac_nom" id="x_lac_nom" title="<?php echo $listaactividad->lac_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $listaactividad->lac_nom->EditValue ?>"<?php echo $listaactividad->lac_nom->EditAttributes() ?>>
</span><?php echo $listaactividad->lac_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($listaactividad->lac_des->Visible) { // lac_des ?>
	<tr<?php echo $listaactividad->lac_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $listaactividad->lac_des->FldCaption() ?></td>
		<td<?php echo $listaactividad->lac_des->CellAttributes() ?>><span id="el_lac_des">
<textarea name="x_lac_des" id="x_lac_des" title="<?php echo $listaactividad->lac_des->FldTitle() ?>" cols="35" rows="4"<?php echo $listaactividad->lac_des->EditAttributes() ?>><?php echo $listaactividad->lac_des->EditValue ?></textarea>
</span><?php echo $listaactividad->lac_des->CustomMsg ?></td>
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
$listaactividad_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class clistaactividad_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'listaactividad';

	// Page object name
	var $PageObjName = 'listaactividad_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $listaactividad;
		if ($listaactividad->UseTokenInUrl) $PageUrl .= "t=" . $listaactividad->TableVar . "&"; // Add page token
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
		global $objForm, $listaactividad;
		if ($listaactividad->UseTokenInUrl) {
			if ($objForm)
				return ($listaactividad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($listaactividad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function clistaactividad_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (listaactividad)
		$GLOBALS["listaactividad"] = new clistaactividad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'listaactividad', TRUE);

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
		global $listaactividad;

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
		global $objForm, $Language, $gsFormError, $listaactividad;

		// Load key from QueryString
		if (@$_GET["lac_cod"] <> "")
			$listaactividad->lac_cod->setQueryStringValue($_GET["lac_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$listaactividad->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$listaactividad->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$listaactividad->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$listaactividad->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($listaactividad->lac_cod->CurrentValue == "")
			$this->Page_Terminate("listaactividadlist.php"); // Invalid key, return to list
		switch ($listaactividad->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("listaactividadlist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$listaactividad->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $listaactividad->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$listaactividad->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$listaactividad->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $listaactividad;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $listaactividad;
		$listaactividad->lac_cod->setFormValue($objForm->GetValue("x_lac_cod"));
		$listaactividad->lac_nom->setFormValue($objForm->GetValue("x_lac_nom"));
		$listaactividad->lac_des->setFormValue($objForm->GetValue("x_lac_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $listaactividad;
		$this->LoadRow();
		$listaactividad->lac_cod->CurrentValue = $listaactividad->lac_cod->FormValue;
		$listaactividad->lac_nom->CurrentValue = $listaactividad->lac_nom->FormValue;
		$listaactividad->lac_des->CurrentValue = $listaactividad->lac_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $listaactividad;
		$sFilter = $listaactividad->KeyFilter();

		// Call Row Selecting event
		$listaactividad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$listaactividad->CurrentFilter = $sFilter;
		$sSql = $listaactividad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$listaactividad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $listaactividad;
		$listaactividad->lac_cod->setDbValue($rs->fields('lac_cod'));
		$listaactividad->lac_nom->setDbValue($rs->fields('lac_nom'));
		$listaactividad->lac_des->setDbValue($rs->fields('lac_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $listaactividad;

		// Initialize URLs
		// Call Row_Rendering event

		$listaactividad->Row_Rendering();

		// Common render codes for all row types
		// lac_cod

		$listaactividad->lac_cod->CellCssStyle = ""; $listaactividad->lac_cod->CellCssClass = "";
		$listaactividad->lac_cod->CellAttrs = array(); $listaactividad->lac_cod->ViewAttrs = array(); $listaactividad->lac_cod->EditAttrs = array();

		// lac_nom
		$listaactividad->lac_nom->CellCssStyle = ""; $listaactividad->lac_nom->CellCssClass = "";
		$listaactividad->lac_nom->CellAttrs = array(); $listaactividad->lac_nom->ViewAttrs = array(); $listaactividad->lac_nom->EditAttrs = array();

		// lac_des
		$listaactividad->lac_des->CellCssStyle = ""; $listaactividad->lac_des->CellCssClass = "";
		$listaactividad->lac_des->CellAttrs = array(); $listaactividad->lac_des->ViewAttrs = array(); $listaactividad->lac_des->EditAttrs = array();
		if ($listaactividad->RowType == EW_ROWTYPE_VIEW) { // View row

			// lac_cod
			$listaactividad->lac_cod->ViewValue = $listaactividad->lac_cod->CurrentValue;
			$listaactividad->lac_cod->CssStyle = "";
			$listaactividad->lac_cod->CssClass = "";
			$listaactividad->lac_cod->ViewCustomAttributes = "";

			// lac_nom
			$listaactividad->lac_nom->ViewValue = $listaactividad->lac_nom->CurrentValue;
			$listaactividad->lac_nom->CssStyle = "";
			$listaactividad->lac_nom->CssClass = "";
			$listaactividad->lac_nom->ViewCustomAttributes = "";

			// lac_des
			$listaactividad->lac_des->ViewValue = $listaactividad->lac_des->CurrentValue;
			$listaactividad->lac_des->CssStyle = "";
			$listaactividad->lac_des->CssClass = "";
			$listaactividad->lac_des->ViewCustomAttributes = "";

			// lac_cod
			$listaactividad->lac_cod->HrefValue = "";
			$listaactividad->lac_cod->TooltipValue = "";

			// lac_nom
			$listaactividad->lac_nom->HrefValue = "";
			$listaactividad->lac_nom->TooltipValue = "";

			// lac_des
			$listaactividad->lac_des->HrefValue = "";
			$listaactividad->lac_des->TooltipValue = "";
		} elseif ($listaactividad->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// lac_cod
			$listaactividad->lac_cod->EditCustomAttributes = "";
			$listaactividad->lac_cod->EditValue = $listaactividad->lac_cod->CurrentValue;
			$listaactividad->lac_cod->CssStyle = "";
			$listaactividad->lac_cod->CssClass = "";
			$listaactividad->lac_cod->ViewCustomAttributes = "";

			// lac_nom
			$listaactividad->lac_nom->EditCustomAttributes = "";
			$listaactividad->lac_nom->EditValue = ew_HtmlEncode($listaactividad->lac_nom->CurrentValue);

			// lac_des
			$listaactividad->lac_des->EditCustomAttributes = "";
			$listaactividad->lac_des->EditValue = ew_HtmlEncode($listaactividad->lac_des->CurrentValue);

			// Edit refer script
			// lac_cod

			$listaactividad->lac_cod->HrefValue = "";

			// lac_nom
			$listaactividad->lac_nom->HrefValue = "";

			// lac_des
			$listaactividad->lac_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($listaactividad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$listaactividad->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $listaactividad;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($listaactividad->lac_nom->FormValue) && $listaactividad->lac_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $listaactividad->lac_nom->FldCaption();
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
		global $conn, $Security, $Language, $listaactividad;
		$sFilter = $listaactividad->KeyFilter();
		$listaactividad->CurrentFilter = $sFilter;
		$sSql = $listaactividad->SQL();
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

			// lac_nom
			$listaactividad->lac_nom->SetDbValueDef($rsnew, $listaactividad->lac_nom->CurrentValue, "", FALSE);

			// lac_des
			$listaactividad->lac_des->SetDbValueDef($rsnew, $listaactividad->lac_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $listaactividad->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($listaactividad->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($listaactividad->CancelMessage <> "") {
					$this->setMessage($listaactividad->CancelMessage);
					$listaactividad->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$listaactividad->Row_Updated($rsold, $rsnew);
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
