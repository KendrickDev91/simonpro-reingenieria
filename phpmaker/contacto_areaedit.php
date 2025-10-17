<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "contacto_areainfo.php" ?>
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
$contacto_area_edit = new ccontacto_area_edit();
$Page =& $contacto_area_edit;

// Page init
$contacto_area_edit->Page_Init();

// Page main
$contacto_area_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var contacto_area_edit = new ew_Page("contacto_area_edit");

// page properties
contacto_area_edit.PageID = "edit"; // page ID
contacto_area_edit.FormID = "fcontacto_areaedit"; // form ID
var EW_PAGE_ID = contacto_area_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
contacto_area_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_car_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($contacto_area->car_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
contacto_area_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
contacto_area_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
contacto_area_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $contacto_area->TableCaption() ?><br><br>
<a href="<?php echo $contacto_area->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$contacto_area_edit->ShowMessage();
?>
<form name="fcontacto_areaedit" id="fcontacto_areaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return contacto_area_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="contacto_area">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($contacto_area->car_cod->Visible) { // car_cod ?>
	<tr<?php echo $contacto_area->car_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_cod->FldCaption() ?></td>
		<td<?php echo $contacto_area->car_cod->CellAttributes() ?>><span id="el_car_cod">
<div<?php echo $contacto_area->car_cod->ViewAttributes() ?>><?php echo $contacto_area->car_cod->EditValue ?></div><input type="hidden" name="x_car_cod" id="x_car_cod" value="<?php echo ew_HtmlEncode($contacto_area->car_cod->CurrentValue) ?>">
</span><?php echo $contacto_area->car_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_area->car_nom->Visible) { // car_nom ?>
	<tr<?php echo $contacto_area->car_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $contacto_area->car_nom->CellAttributes() ?>><span id="el_car_nom">
<input type="text" name="x_car_nom" id="x_car_nom" title="<?php echo $contacto_area->car_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $contacto_area->car_nom->EditValue ?>"<?php echo $contacto_area->car_nom->EditAttributes() ?>>
</span><?php echo $contacto_area->car_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($contacto_area->car_des->Visible) { // car_des ?>
	<tr<?php echo $contacto_area->car_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $contacto_area->car_des->FldCaption() ?></td>
		<td<?php echo $contacto_area->car_des->CellAttributes() ?>><span id="el_car_des">
<input type="text" name="x_car_des" id="x_car_des" title="<?php echo $contacto_area->car_des->FldTitle() ?>" size="30" maxlength="250" value="<?php echo $contacto_area->car_des->EditValue ?>"<?php echo $contacto_area->car_des->EditAttributes() ?>>
</span><?php echo $contacto_area->car_des->CustomMsg ?></td>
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
$contacto_area_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class ccontacto_area_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'contacto_area';

	// Page object name
	var $PageObjName = 'contacto_area_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $contacto_area;
		if ($contacto_area->UseTokenInUrl) $PageUrl .= "t=" . $contacto_area->TableVar . "&"; // Add page token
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
		global $objForm, $contacto_area;
		if ($contacto_area->UseTokenInUrl) {
			if ($objForm)
				return ($contacto_area->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($contacto_area->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccontacto_area_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (contacto_area)
		$GLOBALS["contacto_area"] = new ccontacto_area();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'contacto_area', TRUE);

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
		global $contacto_area;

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
		global $objForm, $Language, $gsFormError, $contacto_area;

		// Load key from QueryString
		if (@$_GET["car_cod"] <> "")
			$contacto_area->car_cod->setQueryStringValue($_GET["car_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$contacto_area->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$contacto_area->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$contacto_area->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$contacto_area->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($contacto_area->car_cod->CurrentValue == "")
			$this->Page_Terminate("contacto_arealist.php"); // Invalid key, return to list
		switch ($contacto_area->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("contacto_arealist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$contacto_area->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $contacto_area->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$contacto_area->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$contacto_area->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $contacto_area;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $contacto_area;
		$contacto_area->car_cod->setFormValue($objForm->GetValue("x_car_cod"));
		$contacto_area->car_nom->setFormValue($objForm->GetValue("x_car_nom"));
		$contacto_area->car_des->setFormValue($objForm->GetValue("x_car_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $contacto_area;
		$this->LoadRow();
		$contacto_area->car_cod->CurrentValue = $contacto_area->car_cod->FormValue;
		$contacto_area->car_nom->CurrentValue = $contacto_area->car_nom->FormValue;
		$contacto_area->car_des->CurrentValue = $contacto_area->car_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $contacto_area;
		$sFilter = $contacto_area->KeyFilter();

		// Call Row Selecting event
		$contacto_area->Row_Selecting($sFilter);

		// Load SQL based on filter
		$contacto_area->CurrentFilter = $sFilter;
		$sSql = $contacto_area->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$contacto_area->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $contacto_area;
		$contacto_area->car_cod->setDbValue($rs->fields('car_cod'));
		$contacto_area->car_nom->setDbValue($rs->fields('car_nom'));
		$contacto_area->car_des->setDbValue($rs->fields('car_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $contacto_area;

		// Initialize URLs
		// Call Row_Rendering event

		$contacto_area->Row_Rendering();

		// Common render codes for all row types
		// car_cod

		$contacto_area->car_cod->CellCssStyle = ""; $contacto_area->car_cod->CellCssClass = "";
		$contacto_area->car_cod->CellAttrs = array(); $contacto_area->car_cod->ViewAttrs = array(); $contacto_area->car_cod->EditAttrs = array();

		// car_nom
		$contacto_area->car_nom->CellCssStyle = ""; $contacto_area->car_nom->CellCssClass = "";
		$contacto_area->car_nom->CellAttrs = array(); $contacto_area->car_nom->ViewAttrs = array(); $contacto_area->car_nom->EditAttrs = array();

		// car_des
		$contacto_area->car_des->CellCssStyle = ""; $contacto_area->car_des->CellCssClass = "";
		$contacto_area->car_des->CellAttrs = array(); $contacto_area->car_des->ViewAttrs = array(); $contacto_area->car_des->EditAttrs = array();
		if ($contacto_area->RowType == EW_ROWTYPE_VIEW) { // View row

			// car_cod
			$contacto_area->car_cod->ViewValue = $contacto_area->car_cod->CurrentValue;
			$contacto_area->car_cod->CssStyle = "";
			$contacto_area->car_cod->CssClass = "";
			$contacto_area->car_cod->ViewCustomAttributes = "";

			// car_nom
			$contacto_area->car_nom->ViewValue = $contacto_area->car_nom->CurrentValue;
			$contacto_area->car_nom->CssStyle = "";
			$contacto_area->car_nom->CssClass = "";
			$contacto_area->car_nom->ViewCustomAttributes = "";

			// car_des
			$contacto_area->car_des->ViewValue = $contacto_area->car_des->CurrentValue;
			$contacto_area->car_des->CssStyle = "";
			$contacto_area->car_des->CssClass = "";
			$contacto_area->car_des->ViewCustomAttributes = "";

			// car_cod
			$contacto_area->car_cod->HrefValue = "";
			$contacto_area->car_cod->TooltipValue = "";

			// car_nom
			$contacto_area->car_nom->HrefValue = "";
			$contacto_area->car_nom->TooltipValue = "";

			// car_des
			$contacto_area->car_des->HrefValue = "";
			$contacto_area->car_des->TooltipValue = "";
		} elseif ($contacto_area->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// car_cod
			$contacto_area->car_cod->EditCustomAttributes = "";
			$contacto_area->car_cod->EditValue = $contacto_area->car_cod->CurrentValue;
			$contacto_area->car_cod->CssStyle = "";
			$contacto_area->car_cod->CssClass = "";
			$contacto_area->car_cod->ViewCustomAttributes = "";

			// car_nom
			$contacto_area->car_nom->EditCustomAttributes = "";
			$contacto_area->car_nom->EditValue = ew_HtmlEncode($contacto_area->car_nom->CurrentValue);

			// car_des
			$contacto_area->car_des->EditCustomAttributes = "";
			$contacto_area->car_des->EditValue = ew_HtmlEncode($contacto_area->car_des->CurrentValue);

			// Edit refer script
			// car_cod

			$contacto_area->car_cod->HrefValue = "";

			// car_nom
			$contacto_area->car_nom->HrefValue = "";

			// car_des
			$contacto_area->car_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($contacto_area->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$contacto_area->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $contacto_area;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($contacto_area->car_nom->FormValue) && $contacto_area->car_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $contacto_area->car_nom->FldCaption();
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
		global $conn, $Security, $Language, $contacto_area;
		$sFilter = $contacto_area->KeyFilter();
		$contacto_area->CurrentFilter = $sFilter;
		$sSql = $contacto_area->SQL();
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

			// car_nom
			$contacto_area->car_nom->SetDbValueDef($rsnew, $contacto_area->car_nom->CurrentValue, "", FALSE);

			// car_des
			$contacto_area->car_des->SetDbValueDef($rsnew, $contacto_area->car_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $contacto_area->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($contacto_area->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($contacto_area->CancelMessage <> "") {
					$this->setMessage($contacto_area->CancelMessage);
					$contacto_area->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$contacto_area->Row_Updated($rsold, $rsnew);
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
