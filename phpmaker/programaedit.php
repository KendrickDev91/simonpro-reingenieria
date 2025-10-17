<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "programainfo.php" ?>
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
$programa_edit = new cprograma_edit();
$Page =& $programa_edit;

// Page init
$programa_edit->Page_Init();

// Page main
$programa_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var programa_edit = new ew_Page("programa_edit");

// page properties
programa_edit.PageID = "edit"; // page ID
programa_edit.FormID = "fprogramaedit"; // form ID
var EW_PAGE_ID = programa_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
programa_edit.ValidateForm = function(fobj) {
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
programa_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
programa_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
programa_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $programa->TableCaption() ?><br><br>
<a href="<?php echo $programa->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$programa_edit->ShowMessage();
?>
<form name="fprogramaedit" id="fprogramaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return programa_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="programa">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($programa->pgr_cod->Visible) { // pgr_cod ?>
	<tr<?php echo $programa->pgr_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $programa->pgr_cod->FldCaption() ?></td>
		<td<?php echo $programa->pgr_cod->CellAttributes() ?>><span id="el_pgr_cod">
<div<?php echo $programa->pgr_cod->ViewAttributes() ?>><?php echo $programa->pgr_cod->EditValue ?></div><input type="hidden" name="x_pgr_cod" id="x_pgr_cod" value="<?php echo ew_HtmlEncode($programa->pgr_cod->CurrentValue) ?>">
</span><?php echo $programa->pgr_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($programa->pgr_nom->Visible) { // pgr_nom ?>
	<tr<?php echo $programa->pgr_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $programa->pgr_nom->FldCaption() ?></td>
		<td<?php echo $programa->pgr_nom->CellAttributes() ?>><span id="el_pgr_nom">
<input type="text" name="x_pgr_nom" id="x_pgr_nom" title="<?php echo $programa->pgr_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $programa->pgr_nom->EditValue ?>"<?php echo $programa->pgr_nom->EditAttributes() ?>>
</span><?php echo $programa->pgr_nom->CustomMsg ?></td>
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
$programa_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cprograma_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'programa';

	// Page object name
	var $PageObjName = 'programa_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $programa;
		if ($programa->UseTokenInUrl) $PageUrl .= "t=" . $programa->TableVar . "&"; // Add page token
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
		global $objForm, $programa;
		if ($programa->UseTokenInUrl) {
			if ($objForm)
				return ($programa->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($programa->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cprograma_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (programa)
		$GLOBALS["programa"] = new cprograma();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'programa', TRUE);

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
		global $programa;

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
		global $objForm, $Language, $gsFormError, $programa;

		// Load key from QueryString
		if (@$_GET["pgr_cod"] <> "")
			$programa->pgr_cod->setQueryStringValue($_GET["pgr_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$programa->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$programa->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$programa->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$programa->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($programa->pgr_cod->CurrentValue == "")
			$this->Page_Terminate("programalist.php"); // Invalid key, return to list
		switch ($programa->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("programalist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$programa->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $programa->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$programa->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$programa->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $programa;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $programa;
		$programa->pgr_cod->setFormValue($objForm->GetValue("x_pgr_cod"));
		$programa->pgr_nom->setFormValue($objForm->GetValue("x_pgr_nom"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $programa;
		$this->LoadRow();
		$programa->pgr_cod->CurrentValue = $programa->pgr_cod->FormValue;
		$programa->pgr_nom->CurrentValue = $programa->pgr_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $programa;
		$sFilter = $programa->KeyFilter();

		// Call Row Selecting event
		$programa->Row_Selecting($sFilter);

		// Load SQL based on filter
		$programa->CurrentFilter = $sFilter;
		$sSql = $programa->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$programa->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $programa;
		$programa->pgr_cod->setDbValue($rs->fields('pgr_cod'));
		$programa->pgr_nom->setDbValue($rs->fields('pgr_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $programa;

		// Initialize URLs
		// Call Row_Rendering event

		$programa->Row_Rendering();

		// Common render codes for all row types
		// pgr_cod

		$programa->pgr_cod->CellCssStyle = ""; $programa->pgr_cod->CellCssClass = "";
		$programa->pgr_cod->CellAttrs = array(); $programa->pgr_cod->ViewAttrs = array(); $programa->pgr_cod->EditAttrs = array();

		// pgr_nom
		$programa->pgr_nom->CellCssStyle = ""; $programa->pgr_nom->CellCssClass = "";
		$programa->pgr_nom->CellAttrs = array(); $programa->pgr_nom->ViewAttrs = array(); $programa->pgr_nom->EditAttrs = array();
		if ($programa->RowType == EW_ROWTYPE_VIEW) { // View row

			// pgr_cod
			$programa->pgr_cod->ViewValue = $programa->pgr_cod->CurrentValue;
			$programa->pgr_cod->CssStyle = "";
			$programa->pgr_cod->CssClass = "";
			$programa->pgr_cod->ViewCustomAttributes = "";

			// pgr_nom
			$programa->pgr_nom->ViewValue = $programa->pgr_nom->CurrentValue;
			$programa->pgr_nom->CssStyle = "";
			$programa->pgr_nom->CssClass = "";
			$programa->pgr_nom->ViewCustomAttributes = "";

			// pgr_cod
			$programa->pgr_cod->HrefValue = "";
			$programa->pgr_cod->TooltipValue = "";

			// pgr_nom
			$programa->pgr_nom->HrefValue = "";
			$programa->pgr_nom->TooltipValue = "";
		} elseif ($programa->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// pgr_cod
			$programa->pgr_cod->EditCustomAttributes = "";
			$programa->pgr_cod->EditValue = $programa->pgr_cod->CurrentValue;
			$programa->pgr_cod->CssStyle = "";
			$programa->pgr_cod->CssClass = "";
			$programa->pgr_cod->ViewCustomAttributes = "";

			// pgr_nom
			$programa->pgr_nom->EditCustomAttributes = "";
			$programa->pgr_nom->EditValue = ew_HtmlEncode($programa->pgr_nom->CurrentValue);

			// Edit refer script
			// pgr_cod

			$programa->pgr_cod->HrefValue = "";

			// pgr_nom
			$programa->pgr_nom->HrefValue = "";
		}

		// Call Row Rendered event
		if ($programa->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$programa->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $programa;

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
		global $conn, $Security, $Language, $programa;
		$sFilter = $programa->KeyFilter();
		$programa->CurrentFilter = $sFilter;
		$sSql = $programa->SQL();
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

			// pgr_nom
			$programa->pgr_nom->SetDbValueDef($rsnew, $programa->pgr_nom->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $programa->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($programa->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($programa->CancelMessage <> "") {
					$this->setMessage($programa->CancelMessage);
					$programa->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$programa->Row_Updated($rsold, $rsnew);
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
