<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proceso_tipoinfo.php" ?>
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
$proceso_tipo_edit = new cproceso_tipo_edit();
$Page =& $proceso_tipo_edit;

// Page init
$proceso_tipo_edit->Page_Init();

// Page main
$proceso_tipo_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proceso_tipo_edit = new ew_Page("proceso_tipo_edit");

// page properties
proceso_tipo_edit.PageID = "edit"; // page ID
proceso_tipo_edit.FormID = "fproceso_tipoedit"; // form ID
var EW_PAGE_ID = proceso_tipo_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
proceso_tipo_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_prt_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proceso_tipo->prt_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
proceso_tipo_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proceso_tipo_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proceso_tipo_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proceso_tipo->TableCaption() ?><br><br>
<a href="<?php echo $proceso_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proceso_tipo_edit->ShowMessage();
?>
<form name="fproceso_tipoedit" id="fproceso_tipoedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return proceso_tipo_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="proceso_tipo">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proceso_tipo->prt_cod->Visible) { // prt_cod ?>
	<tr<?php echo $proceso_tipo->prt_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_tipo->prt_cod->FldCaption() ?></td>
		<td<?php echo $proceso_tipo->prt_cod->CellAttributes() ?>><span id="el_prt_cod">
<div<?php echo $proceso_tipo->prt_cod->ViewAttributes() ?>><?php echo $proceso_tipo->prt_cod->EditValue ?></div><input type="hidden" name="x_prt_cod" id="x_prt_cod" value="<?php echo ew_HtmlEncode($proceso_tipo->prt_cod->CurrentValue) ?>">
</span><?php echo $proceso_tipo->prt_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_tipo->prt_nom->Visible) { // prt_nom ?>
	<tr<?php echo $proceso_tipo->prt_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_tipo->prt_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proceso_tipo->prt_nom->CellAttributes() ?>><span id="el_prt_nom">
<input type="text" name="x_prt_nom" id="x_prt_nom" title="<?php echo $proceso_tipo->prt_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $proceso_tipo->prt_nom->EditValue ?>"<?php echo $proceso_tipo->prt_nom->EditAttributes() ?>>
</span><?php echo $proceso_tipo->prt_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proceso_tipo->prt_obs->Visible) { // prt_obs ?>
	<tr<?php echo $proceso_tipo->prt_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proceso_tipo->prt_obs->FldCaption() ?></td>
		<td<?php echo $proceso_tipo->prt_obs->CellAttributes() ?>><span id="el_prt_obs">
<textarea name="x_prt_obs" id="x_prt_obs" title="<?php echo $proceso_tipo->prt_obs->FldTitle() ?>" cols="35" rows="4"<?php echo $proceso_tipo->prt_obs->EditAttributes() ?>><?php echo $proceso_tipo->prt_obs->EditValue ?></textarea>
</span><?php echo $proceso_tipo->prt_obs->CustomMsg ?></td>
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
$proceso_tipo_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cproceso_tipo_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'proceso_tipo';

	// Page object name
	var $PageObjName = 'proceso_tipo_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) $PageUrl .= "t=" . $proceso_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $proceso_tipo;
		if ($proceso_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($proceso_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proceso_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproceso_tipo_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proceso_tipo)
		$GLOBALS["proceso_tipo"] = new cproceso_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proceso_tipo', TRUE);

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
		global $proceso_tipo;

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
		global $objForm, $Language, $gsFormError, $proceso_tipo;

		// Load key from QueryString
		if (@$_GET["prt_cod"] <> "")
			$proceso_tipo->prt_cod->setQueryStringValue($_GET["prt_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$proceso_tipo->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$proceso_tipo->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$proceso_tipo->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$proceso_tipo->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($proceso_tipo->prt_cod->CurrentValue == "")
			$this->Page_Terminate("proceso_tipolist.php"); // Invalid key, return to list
		switch ($proceso_tipo->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("proceso_tipolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$proceso_tipo->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $proceso_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$proceso_tipo->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$proceso_tipo->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $proceso_tipo;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $proceso_tipo;
		$proceso_tipo->prt_cod->setFormValue($objForm->GetValue("x_prt_cod"));
		$proceso_tipo->prt_nom->setFormValue($objForm->GetValue("x_prt_nom"));
		$proceso_tipo->prt_obs->setFormValue($objForm->GetValue("x_prt_obs"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $proceso_tipo;
		$this->LoadRow();
		$proceso_tipo->prt_cod->CurrentValue = $proceso_tipo->prt_cod->FormValue;
		$proceso_tipo->prt_nom->CurrentValue = $proceso_tipo->prt_nom->FormValue;
		$proceso_tipo->prt_obs->CurrentValue = $proceso_tipo->prt_obs->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proceso_tipo;
		$sFilter = $proceso_tipo->KeyFilter();

		// Call Row Selecting event
		$proceso_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proceso_tipo->CurrentFilter = $sFilter;
		$sSql = $proceso_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proceso_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proceso_tipo;
		$proceso_tipo->prt_cod->setDbValue($rs->fields('prt_cod'));
		$proceso_tipo->prt_nom->setDbValue($rs->fields('prt_nom'));
		$proceso_tipo->prt_obs->setDbValue($rs->fields('prt_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proceso_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$proceso_tipo->Row_Rendering();

		// Common render codes for all row types
		// prt_cod

		$proceso_tipo->prt_cod->CellCssStyle = ""; $proceso_tipo->prt_cod->CellCssClass = "";
		$proceso_tipo->prt_cod->CellAttrs = array(); $proceso_tipo->prt_cod->ViewAttrs = array(); $proceso_tipo->prt_cod->EditAttrs = array();

		// prt_nom
		$proceso_tipo->prt_nom->CellCssStyle = ""; $proceso_tipo->prt_nom->CellCssClass = "";
		$proceso_tipo->prt_nom->CellAttrs = array(); $proceso_tipo->prt_nom->ViewAttrs = array(); $proceso_tipo->prt_nom->EditAttrs = array();

		// prt_obs
		$proceso_tipo->prt_obs->CellCssStyle = ""; $proceso_tipo->prt_obs->CellCssClass = "";
		$proceso_tipo->prt_obs->CellAttrs = array(); $proceso_tipo->prt_obs->ViewAttrs = array(); $proceso_tipo->prt_obs->EditAttrs = array();
		if ($proceso_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// prt_cod
			$proceso_tipo->prt_cod->ViewValue = $proceso_tipo->prt_cod->CurrentValue;
			$proceso_tipo->prt_cod->CssStyle = "";
			$proceso_tipo->prt_cod->CssClass = "";
			$proceso_tipo->prt_cod->ViewCustomAttributes = "";

			// prt_nom
			$proceso_tipo->prt_nom->ViewValue = $proceso_tipo->prt_nom->CurrentValue;
			$proceso_tipo->prt_nom->CssStyle = "";
			$proceso_tipo->prt_nom->CssClass = "";
			$proceso_tipo->prt_nom->ViewCustomAttributes = "";

			// prt_obs
			$proceso_tipo->prt_obs->ViewValue = $proceso_tipo->prt_obs->CurrentValue;
			$proceso_tipo->prt_obs->CssStyle = "";
			$proceso_tipo->prt_obs->CssClass = "";
			$proceso_tipo->prt_obs->ViewCustomAttributes = "";

			// prt_cod
			$proceso_tipo->prt_cod->HrefValue = "";
			$proceso_tipo->prt_cod->TooltipValue = "";

			// prt_nom
			$proceso_tipo->prt_nom->HrefValue = "";
			$proceso_tipo->prt_nom->TooltipValue = "";

			// prt_obs
			$proceso_tipo->prt_obs->HrefValue = "";
			$proceso_tipo->prt_obs->TooltipValue = "";
		} elseif ($proceso_tipo->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// prt_cod
			$proceso_tipo->prt_cod->EditCustomAttributes = "";
			$proceso_tipo->prt_cod->EditValue = $proceso_tipo->prt_cod->CurrentValue;
			$proceso_tipo->prt_cod->CssStyle = "";
			$proceso_tipo->prt_cod->CssClass = "";
			$proceso_tipo->prt_cod->ViewCustomAttributes = "";

			// prt_nom
			$proceso_tipo->prt_nom->EditCustomAttributes = "";
			$proceso_tipo->prt_nom->EditValue = ew_HtmlEncode($proceso_tipo->prt_nom->CurrentValue);

			// prt_obs
			$proceso_tipo->prt_obs->EditCustomAttributes = "";
			$proceso_tipo->prt_obs->EditValue = ew_HtmlEncode($proceso_tipo->prt_obs->CurrentValue);

			// Edit refer script
			// prt_cod

			$proceso_tipo->prt_cod->HrefValue = "";

			// prt_nom
			$proceso_tipo->prt_nom->HrefValue = "";

			// prt_obs
			$proceso_tipo->prt_obs->HrefValue = "";
		}

		// Call Row Rendered event
		if ($proceso_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proceso_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $proceso_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($proceso_tipo->prt_nom->FormValue) && $proceso_tipo->prt_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proceso_tipo->prt_nom->FldCaption();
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
		global $conn, $Security, $Language, $proceso_tipo;
		$sFilter = $proceso_tipo->KeyFilter();
		$proceso_tipo->CurrentFilter = $sFilter;
		$sSql = $proceso_tipo->SQL();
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

			// prt_nom
			$proceso_tipo->prt_nom->SetDbValueDef($rsnew, $proceso_tipo->prt_nom->CurrentValue, "", FALSE);

			// prt_obs
			$proceso_tipo->prt_obs->SetDbValueDef($rsnew, $proceso_tipo->prt_obs->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $proceso_tipo->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($proceso_tipo->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($proceso_tipo->CancelMessage <> "") {
					$this->setMessage($proceso_tipo->CancelMessage);
					$proceso_tipo->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$proceso_tipo->Row_Updated($rsold, $rsnew);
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
