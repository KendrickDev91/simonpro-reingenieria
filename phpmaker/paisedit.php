<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "paisinfo.php" ?>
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
$pais_edit = new cpais_edit();
$Page =& $pais_edit;

// Page init
$pais_edit->Page_Init();

// Page main
$pais_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var pais_edit = new ew_Page("pais_edit");

// page properties
pais_edit.PageID = "edit"; // page ID
pais_edit.FormID = "fpaisedit"; // form ID
var EW_PAGE_ID = pais_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
pais_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
pais_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
pais_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
pais_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $pais->TableCaption() ?><br><br>
<a href="<?php echo $pais->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$pais_edit->ShowMessage();
?>
<form name="fpaisedit" id="fpaisedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return pais_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="pais">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($pais->pai_cod->Visible) { // pai_cod ?>
	<tr<?php echo $pais->pai_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_cod->FldCaption() ?></td>
		<td<?php echo $pais->pai_cod->CellAttributes() ?>><span id="el_pai_cod">
<div<?php echo $pais->pai_cod->ViewAttributes() ?>><?php echo $pais->pai_cod->EditValue ?></div><input type="hidden" name="x_pai_cod" id="x_pai_cod" value="<?php echo ew_HtmlEncode($pais->pai_cod->CurrentValue) ?>">
</span><?php echo $pais->pai_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($pais->pai_nom->Visible) { // pai_nom ?>
	<tr<?php echo $pais->pai_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_nom->FldCaption() ?></td>
		<td<?php echo $pais->pai_nom->CellAttributes() ?>><span id="el_pai_nom">
<input type="text" name="x_pai_nom" id="x_pai_nom" title="<?php echo $pais->pai_nom->FldTitle() ?>" size="30" maxlength="20" value="<?php echo $pais->pai_nom->EditValue ?>"<?php echo $pais->pai_nom->EditAttributes() ?>>
</span><?php echo $pais->pai_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($pais->pai_abr->Visible) { // pai_abr ?>
	<tr<?php echo $pais->pai_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $pais->pai_abr->FldCaption() ?></td>
		<td<?php echo $pais->pai_abr->CellAttributes() ?>><span id="el_pai_abr">
<input type="text" name="x_pai_abr" id="x_pai_abr" title="<?php echo $pais->pai_abr->FldTitle() ?>" size="30" maxlength="3" value="<?php echo $pais->pai_abr->EditValue ?>"<?php echo $pais->pai_abr->EditAttributes() ?>>
</span><?php echo $pais->pai_abr->CustomMsg ?></td>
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
$pais_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cpais_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'pais';

	// Page object name
	var $PageObjName = 'pais_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $pais;
		if ($pais->UseTokenInUrl) $PageUrl .= "t=" . $pais->TableVar . "&"; // Add page token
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
		global $objForm, $pais;
		if ($pais->UseTokenInUrl) {
			if ($objForm)
				return ($pais->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($pais->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cpais_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (pais)
		$GLOBALS["pais"] = new cpais();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'pais', TRUE);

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
		global $pais;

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
		global $objForm, $Language, $gsFormError, $pais;

		// Load key from QueryString
		if (@$_GET["pai_cod"] <> "")
			$pais->pai_cod->setQueryStringValue($_GET["pai_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$pais->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$pais->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$pais->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$pais->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($pais->pai_cod->CurrentValue == "")
			$this->Page_Terminate("paislist.php"); // Invalid key, return to list
		switch ($pais->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("paislist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$pais->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $pais->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$pais->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$pais->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $pais;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $pais;
		$pais->pai_cod->setFormValue($objForm->GetValue("x_pai_cod"));
		$pais->pai_nom->setFormValue($objForm->GetValue("x_pai_nom"));
		$pais->pai_abr->setFormValue($objForm->GetValue("x_pai_abr"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $pais;
		$this->LoadRow();
		$pais->pai_cod->CurrentValue = $pais->pai_cod->FormValue;
		$pais->pai_nom->CurrentValue = $pais->pai_nom->FormValue;
		$pais->pai_abr->CurrentValue = $pais->pai_abr->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $pais;
		$sFilter = $pais->KeyFilter();

		// Call Row Selecting event
		$pais->Row_Selecting($sFilter);

		// Load SQL based on filter
		$pais->CurrentFilter = $sFilter;
		$sSql = $pais->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$pais->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $pais;
		$pais->pai_cod->setDbValue($rs->fields('pai_cod'));
		$pais->pai_nom->setDbValue($rs->fields('pai_nom'));
		$pais->pai_abr->setDbValue($rs->fields('pai_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $pais;

		// Initialize URLs
		// Call Row_Rendering event

		$pais->Row_Rendering();

		// Common render codes for all row types
		// pai_cod

		$pais->pai_cod->CellCssStyle = ""; $pais->pai_cod->CellCssClass = "";
		$pais->pai_cod->CellAttrs = array(); $pais->pai_cod->ViewAttrs = array(); $pais->pai_cod->EditAttrs = array();

		// pai_nom
		$pais->pai_nom->CellCssStyle = ""; $pais->pai_nom->CellCssClass = "";
		$pais->pai_nom->CellAttrs = array(); $pais->pai_nom->ViewAttrs = array(); $pais->pai_nom->EditAttrs = array();

		// pai_abr
		$pais->pai_abr->CellCssStyle = ""; $pais->pai_abr->CellCssClass = "";
		$pais->pai_abr->CellAttrs = array(); $pais->pai_abr->ViewAttrs = array(); $pais->pai_abr->EditAttrs = array();
		if ($pais->RowType == EW_ROWTYPE_VIEW) { // View row

			// pai_cod
			$pais->pai_cod->ViewValue = $pais->pai_cod->CurrentValue;
			$pais->pai_cod->CssStyle = "";
			$pais->pai_cod->CssClass = "";
			$pais->pai_cod->ViewCustomAttributes = "";

			// pai_nom
			$pais->pai_nom->ViewValue = $pais->pai_nom->CurrentValue;
			$pais->pai_nom->CssStyle = "";
			$pais->pai_nom->CssClass = "";
			$pais->pai_nom->ViewCustomAttributes = "";

			// pai_abr
			$pais->pai_abr->ViewValue = $pais->pai_abr->CurrentValue;
			$pais->pai_abr->CssStyle = "";
			$pais->pai_abr->CssClass = "";
			$pais->pai_abr->ViewCustomAttributes = "";

			// pai_cod
			$pais->pai_cod->HrefValue = "";
			$pais->pai_cod->TooltipValue = "";

			// pai_nom
			$pais->pai_nom->HrefValue = "";
			$pais->pai_nom->TooltipValue = "";

			// pai_abr
			$pais->pai_abr->HrefValue = "";
			$pais->pai_abr->TooltipValue = "";
		} elseif ($pais->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// pai_cod
			$pais->pai_cod->EditCustomAttributes = "";
			$pais->pai_cod->EditValue = $pais->pai_cod->CurrentValue;
			$pais->pai_cod->CssStyle = "";
			$pais->pai_cod->CssClass = "";
			$pais->pai_cod->ViewCustomAttributes = "";

			// pai_nom
			$pais->pai_nom->EditCustomAttributes = "";
			$pais->pai_nom->EditValue = ew_HtmlEncode($pais->pai_nom->CurrentValue);

			// pai_abr
			$pais->pai_abr->EditCustomAttributes = "";
			$pais->pai_abr->EditValue = ew_HtmlEncode($pais->pai_abr->CurrentValue);

			// Edit refer script
			// pai_cod

			$pais->pai_cod->HrefValue = "";

			// pai_nom
			$pais->pai_nom->HrefValue = "";

			// pai_abr
			$pais->pai_abr->HrefValue = "";
		}

		// Call Row Rendered event
		if ($pais->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$pais->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $pais;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");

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
		global $conn, $Security, $Language, $pais;
		$sFilter = $pais->KeyFilter();
		$pais->CurrentFilter = $sFilter;
		$sSql = $pais->SQL();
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

			// pai_nom
			$pais->pai_nom->SetDbValueDef($rsnew, $pais->pai_nom->CurrentValue, NULL, FALSE);

			// pai_abr
			$pais->pai_abr->SetDbValueDef($rsnew, $pais->pai_abr->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $pais->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($pais->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($pais->CancelMessage <> "") {
					$this->setMessage($pais->CancelMessage);
					$pais->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$pais->Row_Updated($rsold, $rsnew);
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
