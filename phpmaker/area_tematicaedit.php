<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "area_tematicainfo.php" ?>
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
$area_tematica_edit = new carea_tematica_edit();
$Page =& $area_tematica_edit;

// Page init
$area_tematica_edit->Page_Init();

// Page main
$area_tematica_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var area_tematica_edit = new ew_Page("area_tematica_edit");

// page properties
area_tematica_edit.PageID = "edit"; // page ID
area_tematica_edit.FormID = "farea_tematicaedit"; // form ID
var EW_PAGE_ID = area_tematica_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
area_tematica_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_ate_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($area_tematica->ate_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
area_tematica_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
area_tematica_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
area_tematica_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $area_tematica->TableCaption() ?><br><br>
<a href="<?php echo $area_tematica->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$area_tematica_edit->ShowMessage();
?>
<form name="farea_tematicaedit" id="farea_tematicaedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return area_tematica_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="area_tematica">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($area_tematica->ate_cod->Visible) { // ate_cod ?>
	<tr<?php echo $area_tematica->ate_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_cod->FldCaption() ?></td>
		<td<?php echo $area_tematica->ate_cod->CellAttributes() ?>><span id="el_ate_cod">
<div<?php echo $area_tematica->ate_cod->ViewAttributes() ?>><?php echo $area_tematica->ate_cod->EditValue ?></div><input type="hidden" name="x_ate_cod" id="x_ate_cod" value="<?php echo ew_HtmlEncode($area_tematica->ate_cod->CurrentValue) ?>">
</span><?php echo $area_tematica->ate_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($area_tematica->ate_nom->Visible) { // ate_nom ?>
	<tr<?php echo $area_tematica->ate_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $area_tematica->ate_nom->CellAttributes() ?>><span id="el_ate_nom">
<input type="text" name="x_ate_nom" id="x_ate_nom" title="<?php echo $area_tematica->ate_nom->FldTitle() ?>" size="30" maxlength="50" value="<?php echo $area_tematica->ate_nom->EditValue ?>"<?php echo $area_tematica->ate_nom->EditAttributes() ?>>
</span><?php echo $area_tematica->ate_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($area_tematica->ate_des->Visible) { // ate_des ?>
	<tr<?php echo $area_tematica->ate_des->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $area_tematica->ate_des->FldCaption() ?></td>
		<td<?php echo $area_tematica->ate_des->CellAttributes() ?>><span id="el_ate_des">
<textarea name="x_ate_des" id="x_ate_des" title="<?php echo $area_tematica->ate_des->FldTitle() ?>" cols="35" rows="4"<?php echo $area_tematica->ate_des->EditAttributes() ?>><?php echo $area_tematica->ate_des->EditValue ?></textarea>
</span><?php echo $area_tematica->ate_des->CustomMsg ?></td>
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
$area_tematica_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class carea_tematica_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'area_tematica';

	// Page object name
	var $PageObjName = 'area_tematica_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $area_tematica;
		if ($area_tematica->UseTokenInUrl) $PageUrl .= "t=" . $area_tematica->TableVar . "&"; // Add page token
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
		global $objForm, $area_tematica;
		if ($area_tematica->UseTokenInUrl) {
			if ($objForm)
				return ($area_tematica->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($area_tematica->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function carea_tematica_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (area_tematica)
		$GLOBALS["area_tematica"] = new carea_tematica();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'area_tematica', TRUE);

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
		global $area_tematica;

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
		global $objForm, $Language, $gsFormError, $area_tematica;

		// Load key from QueryString
		if (@$_GET["ate_cod"] <> "")
			$area_tematica->ate_cod->setQueryStringValue($_GET["ate_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$area_tematica->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$area_tematica->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$area_tematica->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$area_tematica->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($area_tematica->ate_cod->CurrentValue == "")
			$this->Page_Terminate("area_tematicalist.php"); // Invalid key, return to list
		switch ($area_tematica->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("area_tematicalist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$area_tematica->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $area_tematica->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$area_tematica->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$area_tematica->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $area_tematica;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $area_tematica;
		$area_tematica->ate_cod->setFormValue($objForm->GetValue("x_ate_cod"));
		$area_tematica->ate_nom->setFormValue($objForm->GetValue("x_ate_nom"));
		$area_tematica->ate_des->setFormValue($objForm->GetValue("x_ate_des"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $area_tematica;
		$this->LoadRow();
		$area_tematica->ate_cod->CurrentValue = $area_tematica->ate_cod->FormValue;
		$area_tematica->ate_nom->CurrentValue = $area_tematica->ate_nom->FormValue;
		$area_tematica->ate_des->CurrentValue = $area_tematica->ate_des->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $area_tematica;
		$sFilter = $area_tematica->KeyFilter();

		// Call Row Selecting event
		$area_tematica->Row_Selecting($sFilter);

		// Load SQL based on filter
		$area_tematica->CurrentFilter = $sFilter;
		$sSql = $area_tematica->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$area_tematica->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $area_tematica;
		$area_tematica->ate_cod->setDbValue($rs->fields('ate_cod'));
		$area_tematica->ate_nom->setDbValue($rs->fields('ate_nom'));
		$area_tematica->ate_des->setDbValue($rs->fields('ate_des'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $area_tematica;

		// Initialize URLs
		// Call Row_Rendering event

		$area_tematica->Row_Rendering();

		// Common render codes for all row types
		// ate_cod

		$area_tematica->ate_cod->CellCssStyle = ""; $area_tematica->ate_cod->CellCssClass = "";
		$area_tematica->ate_cod->CellAttrs = array(); $area_tematica->ate_cod->ViewAttrs = array(); $area_tematica->ate_cod->EditAttrs = array();

		// ate_nom
		$area_tematica->ate_nom->CellCssStyle = ""; $area_tematica->ate_nom->CellCssClass = "";
		$area_tematica->ate_nom->CellAttrs = array(); $area_tematica->ate_nom->ViewAttrs = array(); $area_tematica->ate_nom->EditAttrs = array();

		// ate_des
		$area_tematica->ate_des->CellCssStyle = ""; $area_tematica->ate_des->CellCssClass = "";
		$area_tematica->ate_des->CellAttrs = array(); $area_tematica->ate_des->ViewAttrs = array(); $area_tematica->ate_des->EditAttrs = array();
		if ($area_tematica->RowType == EW_ROWTYPE_VIEW) { // View row

			// ate_cod
			$area_tematica->ate_cod->ViewValue = $area_tematica->ate_cod->CurrentValue;
			$area_tematica->ate_cod->CssStyle = "";
			$area_tematica->ate_cod->CssClass = "";
			$area_tematica->ate_cod->ViewCustomAttributes = "";

			// ate_nom
			$area_tematica->ate_nom->ViewValue = $area_tematica->ate_nom->CurrentValue;
			$area_tematica->ate_nom->CssStyle = "";
			$area_tematica->ate_nom->CssClass = "";
			$area_tematica->ate_nom->ViewCustomAttributes = "";

			// ate_des
			$area_tematica->ate_des->ViewValue = $area_tematica->ate_des->CurrentValue;
			$area_tematica->ate_des->CssStyle = "";
			$area_tematica->ate_des->CssClass = "";
			$area_tematica->ate_des->ViewCustomAttributes = "";

			// ate_cod
			$area_tematica->ate_cod->HrefValue = "";
			$area_tematica->ate_cod->TooltipValue = "";

			// ate_nom
			$area_tematica->ate_nom->HrefValue = "";
			$area_tematica->ate_nom->TooltipValue = "";

			// ate_des
			$area_tematica->ate_des->HrefValue = "";
			$area_tematica->ate_des->TooltipValue = "";
		} elseif ($area_tematica->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// ate_cod
			$area_tematica->ate_cod->EditCustomAttributes = "";
			$area_tematica->ate_cod->EditValue = $area_tematica->ate_cod->CurrentValue;
			$area_tematica->ate_cod->CssStyle = "";
			$area_tematica->ate_cod->CssClass = "";
			$area_tematica->ate_cod->ViewCustomAttributes = "";

			// ate_nom
			$area_tematica->ate_nom->EditCustomAttributes = "";
			$area_tematica->ate_nom->EditValue = ew_HtmlEncode($area_tematica->ate_nom->CurrentValue);

			// ate_des
			$area_tematica->ate_des->EditCustomAttributes = "";
			$area_tematica->ate_des->EditValue = ew_HtmlEncode($area_tematica->ate_des->CurrentValue);

			// Edit refer script
			// ate_cod

			$area_tematica->ate_cod->HrefValue = "";

			// ate_nom
			$area_tematica->ate_nom->HrefValue = "";

			// ate_des
			$area_tematica->ate_des->HrefValue = "";
		}

		// Call Row Rendered event
		if ($area_tematica->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$area_tematica->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $area_tematica;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($area_tematica->ate_nom->FormValue) && $area_tematica->ate_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $area_tematica->ate_nom->FldCaption();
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
		global $conn, $Security, $Language, $area_tematica;
		$sFilter = $area_tematica->KeyFilter();
		$area_tematica->CurrentFilter = $sFilter;
		$sSql = $area_tematica->SQL();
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

			// ate_nom
			$area_tematica->ate_nom->SetDbValueDef($rsnew, $area_tematica->ate_nom->CurrentValue, "", FALSE);

			// ate_des
			$area_tematica->ate_des->SetDbValueDef($rsnew, $area_tematica->ate_des->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $area_tematica->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($area_tematica->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($area_tematica->CancelMessage <> "") {
					$this->setMessage($area_tematica->CancelMessage);
					$area_tematica->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$area_tematica->Row_Updated($rsold, $rsnew);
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
