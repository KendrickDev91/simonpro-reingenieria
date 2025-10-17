<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "proyecto_cicloinfo.php" ?>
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
$proyecto_ciclo_edit = new cproyecto_ciclo_edit();
$Page =& $proyecto_ciclo_edit;

// Page init
$proyecto_ciclo_edit->Page_Init();

// Page main
$proyecto_ciclo_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var proyecto_ciclo_edit = new ew_Page("proyecto_ciclo_edit");

// page properties
proyecto_ciclo_edit.PageID = "edit"; // page ID
proyecto_ciclo_edit.FormID = "fproyecto_cicloedit"; // form ID
var EW_PAGE_ID = proyecto_ciclo_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
proyecto_ciclo_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_pci_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($proyecto_ciclo->pci_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
proyecto_ciclo_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
proyecto_ciclo_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
proyecto_ciclo_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $proyecto_ciclo->TableCaption() ?><br><br>
<a href="<?php echo $proyecto_ciclo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$proyecto_ciclo_edit->ShowMessage();
?>
<form name="fproyecto_cicloedit" id="fproyecto_cicloedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return proyecto_ciclo_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="proyecto_ciclo">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($proyecto_ciclo->pci_cod->Visible) { // pci_cod ?>
	<tr<?php echo $proyecto_ciclo->pci_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_ciclo->pci_cod->FldCaption() ?></td>
		<td<?php echo $proyecto_ciclo->pci_cod->CellAttributes() ?>><span id="el_pci_cod">
<div<?php echo $proyecto_ciclo->pci_cod->ViewAttributes() ?>><?php echo $proyecto_ciclo->pci_cod->EditValue ?></div><input type="hidden" name="x_pci_cod" id="x_pci_cod" value="<?php echo ew_HtmlEncode($proyecto_ciclo->pci_cod->CurrentValue) ?>">
</span><?php echo $proyecto_ciclo->pci_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proyecto_ciclo->pci_nom->Visible) { // pci_nom ?>
	<tr<?php echo $proyecto_ciclo->pci_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_ciclo->pci_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $proyecto_ciclo->pci_nom->CellAttributes() ?>><span id="el_pci_nom">
<input type="text" name="x_pci_nom" id="x_pci_nom" title="<?php echo $proyecto_ciclo->pci_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $proyecto_ciclo->pci_nom->EditValue ?>"<?php echo $proyecto_ciclo->pci_nom->EditAttributes() ?>>
</span><?php echo $proyecto_ciclo->pci_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($proyecto_ciclo->pci_obs->Visible) { // pci_obs ?>
	<tr<?php echo $proyecto_ciclo->pci_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $proyecto_ciclo->pci_obs->FldCaption() ?></td>
		<td<?php echo $proyecto_ciclo->pci_obs->CellAttributes() ?>><span id="el_pci_obs">
<textarea name="x_pci_obs" id="x_pci_obs" title="<?php echo $proyecto_ciclo->pci_obs->FldTitle() ?>" cols="35" rows="4"<?php echo $proyecto_ciclo->pci_obs->EditAttributes() ?>><?php echo $proyecto_ciclo->pci_obs->EditValue ?></textarea>
</span><?php echo $proyecto_ciclo->pci_obs->CustomMsg ?></td>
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
$proyecto_ciclo_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cproyecto_ciclo_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'proyecto_ciclo';

	// Page object name
	var $PageObjName = 'proyecto_ciclo_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $proyecto_ciclo;
		if ($proyecto_ciclo->UseTokenInUrl) $PageUrl .= "t=" . $proyecto_ciclo->TableVar . "&"; // Add page token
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
		global $objForm, $proyecto_ciclo;
		if ($proyecto_ciclo->UseTokenInUrl) {
			if ($objForm)
				return ($proyecto_ciclo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($proyecto_ciclo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cproyecto_ciclo_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (proyecto_ciclo)
		$GLOBALS["proyecto_ciclo"] = new cproyecto_ciclo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'proyecto_ciclo', TRUE);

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
		global $proyecto_ciclo;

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
		global $objForm, $Language, $gsFormError, $proyecto_ciclo;

		// Load key from QueryString
		if (@$_GET["pci_cod"] <> "")
			$proyecto_ciclo->pci_cod->setQueryStringValue($_GET["pci_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$proyecto_ciclo->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$proyecto_ciclo->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$proyecto_ciclo->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$proyecto_ciclo->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($proyecto_ciclo->pci_cod->CurrentValue == "")
			$this->Page_Terminate("proyecto_ciclolist.php"); // Invalid key, return to list
		switch ($proyecto_ciclo->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("proyecto_ciclolist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$proyecto_ciclo->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $proyecto_ciclo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$proyecto_ciclo->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$proyecto_ciclo->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $proyecto_ciclo;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $proyecto_ciclo;
		$proyecto_ciclo->pci_cod->setFormValue($objForm->GetValue("x_pci_cod"));
		$proyecto_ciclo->pci_nom->setFormValue($objForm->GetValue("x_pci_nom"));
		$proyecto_ciclo->pci_obs->setFormValue($objForm->GetValue("x_pci_obs"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $proyecto_ciclo;
		$this->LoadRow();
		$proyecto_ciclo->pci_cod->CurrentValue = $proyecto_ciclo->pci_cod->FormValue;
		$proyecto_ciclo->pci_nom->CurrentValue = $proyecto_ciclo->pci_nom->FormValue;
		$proyecto_ciclo->pci_obs->CurrentValue = $proyecto_ciclo->pci_obs->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $proyecto_ciclo;
		$sFilter = $proyecto_ciclo->KeyFilter();

		// Call Row Selecting event
		$proyecto_ciclo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$proyecto_ciclo->CurrentFilter = $sFilter;
		$sSql = $proyecto_ciclo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$proyecto_ciclo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $proyecto_ciclo;
		$proyecto_ciclo->pci_cod->setDbValue($rs->fields('pci_cod'));
		$proyecto_ciclo->pci_nom->setDbValue($rs->fields('pci_nom'));
		$proyecto_ciclo->pci_obs->setDbValue($rs->fields('pci_obs'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $proyecto_ciclo;

		// Initialize URLs
		// Call Row_Rendering event

		$proyecto_ciclo->Row_Rendering();

		// Common render codes for all row types
		// pci_cod

		$proyecto_ciclo->pci_cod->CellCssStyle = ""; $proyecto_ciclo->pci_cod->CellCssClass = "";
		$proyecto_ciclo->pci_cod->CellAttrs = array(); $proyecto_ciclo->pci_cod->ViewAttrs = array(); $proyecto_ciclo->pci_cod->EditAttrs = array();

		// pci_nom
		$proyecto_ciclo->pci_nom->CellCssStyle = ""; $proyecto_ciclo->pci_nom->CellCssClass = "";
		$proyecto_ciclo->pci_nom->CellAttrs = array(); $proyecto_ciclo->pci_nom->ViewAttrs = array(); $proyecto_ciclo->pci_nom->EditAttrs = array();

		// pci_obs
		$proyecto_ciclo->pci_obs->CellCssStyle = ""; $proyecto_ciclo->pci_obs->CellCssClass = "";
		$proyecto_ciclo->pci_obs->CellAttrs = array(); $proyecto_ciclo->pci_obs->ViewAttrs = array(); $proyecto_ciclo->pci_obs->EditAttrs = array();
		if ($proyecto_ciclo->RowType == EW_ROWTYPE_VIEW) { // View row

			// pci_cod
			$proyecto_ciclo->pci_cod->ViewValue = $proyecto_ciclo->pci_cod->CurrentValue;
			$proyecto_ciclo->pci_cod->CssStyle = "";
			$proyecto_ciclo->pci_cod->CssClass = "";
			$proyecto_ciclo->pci_cod->ViewCustomAttributes = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->ViewValue = $proyecto_ciclo->pci_nom->CurrentValue;
			$proyecto_ciclo->pci_nom->CssStyle = "";
			$proyecto_ciclo->pci_nom->CssClass = "";
			$proyecto_ciclo->pci_nom->ViewCustomAttributes = "";

			// pci_obs
			$proyecto_ciclo->pci_obs->ViewValue = $proyecto_ciclo->pci_obs->CurrentValue;
			$proyecto_ciclo->pci_obs->CssStyle = "";
			$proyecto_ciclo->pci_obs->CssClass = "";
			$proyecto_ciclo->pci_obs->ViewCustomAttributes = "";

			// pci_cod
			$proyecto_ciclo->pci_cod->HrefValue = "";
			$proyecto_ciclo->pci_cod->TooltipValue = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->HrefValue = "";
			$proyecto_ciclo->pci_nom->TooltipValue = "";

			// pci_obs
			$proyecto_ciclo->pci_obs->HrefValue = "";
			$proyecto_ciclo->pci_obs->TooltipValue = "";
		} elseif ($proyecto_ciclo->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// pci_cod
			$proyecto_ciclo->pci_cod->EditCustomAttributes = "";
			$proyecto_ciclo->pci_cod->EditValue = $proyecto_ciclo->pci_cod->CurrentValue;
			$proyecto_ciclo->pci_cod->CssStyle = "";
			$proyecto_ciclo->pci_cod->CssClass = "";
			$proyecto_ciclo->pci_cod->ViewCustomAttributes = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->EditCustomAttributes = "";
			$proyecto_ciclo->pci_nom->EditValue = ew_HtmlEncode($proyecto_ciclo->pci_nom->CurrentValue);

			// pci_obs
			$proyecto_ciclo->pci_obs->EditCustomAttributes = "";
			$proyecto_ciclo->pci_obs->EditValue = ew_HtmlEncode($proyecto_ciclo->pci_obs->CurrentValue);

			// Edit refer script
			// pci_cod

			$proyecto_ciclo->pci_cod->HrefValue = "";

			// pci_nom
			$proyecto_ciclo->pci_nom->HrefValue = "";

			// pci_obs
			$proyecto_ciclo->pci_obs->HrefValue = "";
		}

		// Call Row Rendered event
		if ($proyecto_ciclo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$proyecto_ciclo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $proyecto_ciclo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($proyecto_ciclo->pci_nom->FormValue) && $proyecto_ciclo->pci_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $proyecto_ciclo->pci_nom->FldCaption();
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
		global $conn, $Security, $Language, $proyecto_ciclo;
		$sFilter = $proyecto_ciclo->KeyFilter();
		$proyecto_ciclo->CurrentFilter = $sFilter;
		$sSql = $proyecto_ciclo->SQL();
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

			// pci_nom
			$proyecto_ciclo->pci_nom->SetDbValueDef($rsnew, $proyecto_ciclo->pci_nom->CurrentValue, "", FALSE);

			// pci_obs
			$proyecto_ciclo->pci_obs->SetDbValueDef($rsnew, $proyecto_ciclo->pci_obs->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $proyecto_ciclo->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($proyecto_ciclo->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($proyecto_ciclo->CancelMessage <> "") {
					$this->setMessage($proyecto_ciclo->CancelMessage);
					$proyecto_ciclo->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$proyecto_ciclo->Row_Updated($rsold, $rsnew);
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
