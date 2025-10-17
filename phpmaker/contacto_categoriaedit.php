<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_categoriainfo.php" ?>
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
$contacto_categoria_edit = new ccontacto_categoria_edit();
$Page =& $contacto_categoria_edit;

// Page init
$contacto_categoria_edit->Page_Init();

// Page main
$contacto_categoria_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_categoria_edit = new ew_Page("contacto_categoria_edit");

// page properties
contacto_categoria_edit.PageID = "edit"; // page ID
contacto_categoria_edit.FormID = "fcontacto_categoriaedit"; // form ID
var EW_PAGE_ID = contacto_categoria_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
contacto_categoria_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_cca_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_categoria->cca_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
contacto_categoria_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_categoria_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_categoria_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_categoria->TableCaption() ?><br><br>
<a href="<?php echo $contacto_categoria->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_categoria_edit->ShowMessage();
?>
<form name="fcontacto_categoriaedit" id="fcontacto_categoriaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return contacto_categoria_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="contacto_categoria">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_categoria->cca_cod->Visible) { // cca_cod ?>
	<tr<?php echo $contacto_categoria->cca_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_categoria->cca_cod->FldCaption() ?></td>
		<td<?php echo $contacto_categoria->cca_cod->CellAttributes() ?>><span id="el_cca_cod">
<div<?php echo $contacto_categoria->cca_cod->ViewAttributes() ?>><?php echo $contacto_categoria->cca_cod->EditValue ?></div><input type="hidden" name="x_cca_cod" id="x_cca_cod" value="<?php echo ew_HtmlEncode($contacto_categoria->cca_cod->CurrentValue) ?>">
</span><?php echo $contacto_categoria->cca_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_categoria->cca_nom->Visible) { // cca_nom ?>
	<tr<?php echo $contacto_categoria->cca_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_categoria->cca_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_categoria->cca_nom->CellAttributes() ?>><span id="el_cca_nom">
<input type="text" name="x_cca_nom" id="x_cca_nom" title="<?php echo $contacto_categoria->cca_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $contacto_categoria->cca_nom->EditValue ?>"<?php echo $contacto_categoria->cca_nom->EditAttributes() ?>>
</span><?php echo $contacto_categoria->cca_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_categoria->cca_des->Visible) { // cca_des ?>
	<tr<?php echo $contacto_categoria->cca_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_categoria->cca_des->FldCaption() ?></td>
		<td<?php echo $contacto_categoria->cca_des->CellAttributes() ?>><span id="el_cca_des">
<input type="text" name="x_cca_des" id="x_cca_des" title="<?php echo $contacto_categoria->cca_des->FldTitle() ?>" size="30" maxlength="250" value="<?php echo $contacto_categoria->cca_des->EditValue ?>"<?php echo $contacto_categoria->cca_des->EditAttributes() ?>>
</span><?php echo $contacto_categoria->cca_des->CustomMsg ?></td>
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
$contacto_categoria_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_categoria_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'contacto_categoria';

	// Page object name
	var $PageObjName = 'contacto_categoria_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_categoria;
		if ($contacto_categoria->UseTokenInUrl) $PageUrl .= "t=" . $contacto_categoria->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_categoria;
		if ($contacto_categoria->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_categoria->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_categoria->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_categoria_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_categoria)
		$GLOBALS["contacto_categoria"] = new ccontacto_categoria();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_categoria', TRUE);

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
		global $contacto_categoria;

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
		global $objForm, $Language, $gsFormError, $contacto_categoria;

		// Load key from QueryString
		if (@$_GET["cca_cod"] <> "")
			$contacto_categoria->cca_cod->setQueryStringValue($_GET["cca_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$contacto_categoria->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$contacto_categoria->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$contacto_categoria->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$contacto_categoria->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($contacto_categoria->cca_cod->CurrentValue == "")
			$this->Page_Terminate("contacto_categorialist.php"); // Invalid key, return to list
		switch ($contacto_categoria->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("contacto_categorialist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$contacto_categoria->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $contacto_categoria->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$contacto_categoria->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$contacto_categoria->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $contacto_categoria;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $contacto_categoria;
		$contacto_categoria->cca_cod->setFormValue($objForm->GetValue("x_cca_cod"));
		$contacto_categoria->cca_nom->setFormValue($objForm->GetValue("x_cca_nom"));
		$contacto_categoria->cca_des->setFormValue($objForm->GetValue("x_cca_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $contacto_categoria;
		$this->LoadRow();
		$contacto_categoria->cca_cod->CurrentValue = $contacto_categoria->cca_cod->FormValue;
		$contacto_categoria->cca_nom->CurrentValue = $contacto_categoria->cca_nom->FormValue;
		$contacto_categoria->cca_des->CurrentValue = $contacto_categoria->cca_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_categoria;
		$sFilter = $contacto_categoria->KeyFilter();

		// Call Row Selecting event
		$contacto_categoria->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_categoria->CurrentFilter = $sFilter;
		$sSql = $contacto_categoria->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_categoria->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_categoria;
		$contacto_categoria->cca_cod->setDbValue($rs->fields('cca_cod'));
		$contacto_categoria->cca_nom->setDbValue($rs->fields('cca_nom'));
		$contacto_categoria->cca_des->setDbValue($rs->fields('cca_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_categoria;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_categoria->Row_Rendering();

		// Common render codes for all row types
		// cca_cod

		$contacto_categoria->cca_cod->CellCssStyle = ""; $contacto_categoria->cca_cod->CellCssClass = "";
		$contacto_categoria->cca_cod->CellAttrs = array(); $contacto_categoria->cca_cod->ViewAttrs = array(); $contacto_categoria->cca_cod->EditAttrs = array();

		// cca_nom
		$contacto_categoria->cca_nom->CellCssStyle = ""; $contacto_categoria->cca_nom->CellCssClass = "";
		$contacto_categoria->cca_nom->CellAttrs = array(); $contacto_categoria->cca_nom->ViewAttrs = array(); $contacto_categoria->cca_nom->EditAttrs = array();

		// cca_des
		$contacto_categoria->cca_des->CellCssStyle = ""; $contacto_categoria->cca_des->CellCssClass = "";
		$contacto_categoria->cca_des->CellAttrs = array(); $contacto_categoria->cca_des->ViewAttrs = array(); $contacto_categoria->cca_des->EditAttrs = array();
		if ($contacto_categoria->RowType == EW_ROWTYPE_VIEW) { // View row

			// cca_cod
			$contacto_categoria->cca_cod->ViewValue = $contacto_categoria->cca_cod->CurrentValue;
			$contacto_categoria->cca_cod->CssStyle = "";
			$contacto_categoria->cca_cod->CssClass = "";
			$contacto_categoria->cca_cod->ViewCustomAttributes = "";

			// cca_nom
			$contacto_categoria->cca_nom->ViewValue = $contacto_categoria->cca_nom->CurrentValue;
			$contacto_categoria->cca_nom->CssStyle = "";
			$contacto_categoria->cca_nom->CssClass = "";
			$contacto_categoria->cca_nom->ViewCustomAttributes = "";

			// cca_des
			$contacto_categoria->cca_des->ViewValue = $contacto_categoria->cca_des->CurrentValue;
			$contacto_categoria->cca_des->CssStyle = "";
			$contacto_categoria->cca_des->CssClass = "";
			$contacto_categoria->cca_des->ViewCustomAttributes = "";

			// cca_cod
			$contacto_categoria->cca_cod->HrefValue = "";
			$contacto_categoria->cca_cod->TooltipValue = "";

			// cca_nom
			$contacto_categoria->cca_nom->HrefValue = "";
			$contacto_categoria->cca_nom->TooltipValue = "";

			// cca_des
			$contacto_categoria->cca_des->HrefValue = "";
			$contacto_categoria->cca_des->TooltipValue = "";
		} elseif ($contacto_categoria->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// cca_cod
			$contacto_categoria->cca_cod->EditCustomAttributes = "";
			$contacto_categoria->cca_cod->EditValue = $contacto_categoria->cca_cod->CurrentValue;
			$contacto_categoria->cca_cod->CssStyle = "";
			$contacto_categoria->cca_cod->CssClass = "";
			$contacto_categoria->cca_cod->ViewCustomAttributes = "";

			// cca_nom
			$contacto_categoria->cca_nom->EditCustomAttributes = "";
			$contacto_categoria->cca_nom->EditValue = ew_HtmlEncode($contacto_categoria->cca_nom->CurrentValue);

			// cca_des
			$contacto_categoria->cca_des->EditCustomAttributes = "";
			$contacto_categoria->cca_des->EditValue = ew_HtmlEncode($contacto_categoria->cca_des->CurrentValue);

			// Edit refer script
			// cca_cod

			$contacto_categoria->cca_cod->HrefValue = "";

			// cca_nom
			$contacto_categoria->cca_nom->HrefValue = "";

			// cca_des
			$contacto_categoria->cca_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($contacto_categoria->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_categoria->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $contacto_categoria;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($contacto_categoria->cca_nom->FormValue) && $contacto_categoria->cca_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_categoria->cca_nom->FldCaption();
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
		global $conn, $Security, $Language, $contacto_categoria;
		$sFilter = $contacto_categoria->KeyFilter();
		$contacto_categoria->CurrentFilter = $sFilter;
		$sSql = $contacto_categoria->SQL();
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

			// cca_nom
			$contacto_categoria->cca_nom->SetDbValueDef($rsnew, $contacto_categoria->cca_nom->CurrentValue, "", FALSE);

			// cca_des
			$contacto_categoria->cca_des->SetDbValueDef($rsnew, $contacto_categoria->cca_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $contacto_categoria->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($contacto_categoria->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($contacto_categoria->CancelMessage <> "") {
					$this->setMessage($contacto_categoria->CancelMessage);
					$contacto_categoria->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$contacto_categoria->Row_Updated($rsold, $rsnew);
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
