<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "unidadinfo.php" ?>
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
$unidad_edit = new cunidad_edit();
$Page =& $unidad_edit;

// Page init
$unidad_edit->Page_Init();

// Page main
$unidad_edit->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var unidad_edit = new ew_Page("unidad_edit");

// page properties
unidad_edit.PageID = "edit"; // page ID
unidad_edit.FormID = "funidadedit"; // form ID
var EW_PAGE_ID = unidad_edit.PageID; // for backward compatibility

// extend page with ValidateForm function
unidad_edit.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_uni_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($unidad->uni_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
unidad_edit.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
unidad_edit.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
unidad_edit.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Edit") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $unidad->TableCaption() ?><br><br>
<a href="<?php echo $unidad->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$unidad_edit->ShowMessage();
?>
<form name="funidadedit" id="funidadedit" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return unidad_edit.ValidateForm(this);">
<p>
<input type="hidden" name="a_table" id="a_table" value="unidad">
<input type="hidden" name="a_edit" id="a_edit" value="U">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($unidad->uni_cod->Visible) { // uni_cod ?>
	<tr<?php echo $unidad->uni_cod->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_cod->FldCaption() ?></td>
		<td<?php echo $unidad->uni_cod->CellAttributes() ?>><span id="el_uni_cod">
<div<?php echo $unidad->uni_cod->ViewAttributes() ?>><?php echo $unidad->uni_cod->EditValue ?></div><input type="hidden" name="x_uni_cod" id="x_uni_cod" value="<?php echo ew_HtmlEncode($unidad->uni_cod->CurrentValue) ?>">
</span><?php echo $unidad->uni_cod->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($unidad->uni_nom->Visible) { // uni_nom ?>
	<tr<?php echo $unidad->uni_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $unidad->uni_nom->CellAttributes() ?>><span id="el_uni_nom">
<input type="text" name="x_uni_nom" id="x_uni_nom" title="<?php echo $unidad->uni_nom->FldTitle() ?>" size="30" maxlength="20" value="<?php echo $unidad->uni_nom->EditValue ?>"<?php echo $unidad->uni_nom->EditAttributes() ?>>
</span><?php echo $unidad->uni_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($unidad->uni_abr->Visible) { // uni_abr ?>
	<tr<?php echo $unidad->uni_abr->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $unidad->uni_abr->FldCaption() ?></td>
		<td<?php echo $unidad->uni_abr->CellAttributes() ?>><span id="el_uni_abr">
<input type="text" name="x_uni_abr" id="x_uni_abr" title="<?php echo $unidad->uni_abr->FldTitle() ?>" size="30" maxlength="3" value="<?php echo $unidad->uni_abr->EditValue ?>"<?php echo $unidad->uni_abr->EditAttributes() ?>>
</span><?php echo $unidad->uni_abr->CustomMsg ?></td>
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
$unidad_edit->Page_Terminate();
?>
<?php

//
// Page class
//
class cunidad_edit {

	// Page ID
	var $PageID = 'edit';

	// Table name
	var $TableName = 'unidad';

	// Page object name
	var $PageObjName = 'unidad_edit';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $unidad;
		if ($unidad->UseTokenInUrl) $PageUrl .= "t=" . $unidad->TableVar . "&"; // Add page token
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
		global $objForm, $unidad;
		if ($unidad->UseTokenInUrl) {
			if ($objForm)
				return ($unidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($unidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cunidad_edit() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (unidad)
		$GLOBALS["unidad"] = new cunidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'edit', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'unidad', TRUE);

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
		global $unidad;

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
		global $objForm, $Language, $gsFormError, $unidad;

		// Load key from QueryString
		if (@$_GET["uni_cod"] <> "")
			$unidad->uni_cod->setQueryStringValue($_GET["uni_cod"]);
		if (@$_POST["a_edit"] <> "") {
			$unidad->CurrentAction = $_POST["a_edit"]; // Get action code
			$this->LoadFormValues(); // Get form values

			// Validate form
			if (!$this->ValidateForm()) {
				$unidad->CurrentAction = ""; // Form error, reset action
				$this->setMessage($gsFormError);
				$unidad->EventCancelled = TRUE; // Event cancelled
				$this->RestoreFormValues();
			}
		} else {
			$unidad->CurrentAction = "I"; // Default action is display
		}

		// Check if valid key
		if ($unidad->uni_cod->CurrentValue == "")
			$this->Page_Terminate("unidadlist.php"); // Invalid key, return to list
		switch ($unidad->CurrentAction) {
			case "I": // Get a record to display
				if (!$this->LoadRow()) { // Load record based on key
					$this->setMessage($Language->Phrase("NoRecord")); // No record found
					$this->Page_Terminate("unidadlist.php"); // No matching record, return to list
				}
				break;
			Case "U": // Update
				$unidad->SendEmail = TRUE; // Send email on update success
				if ($this->EditRow()) { // Update record based on key
					$this->setMessage($Language->Phrase("UpdateSuccess")); // Update success
					$sReturnUrl = $unidad->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Return to caller
				} else {
					$unidad->EventCancelled = TRUE; // Event cancelled
					$this->RestoreFormValues(); // Restore form values if update failed
				}
		}

		// Render the record
		$unidad->RowType = EW_ROWTYPE_EDIT; // Render as Edit
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $unidad;

		// Get upload data
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $unidad;
		$unidad->uni_cod->setFormValue($objForm->GetValue("x_uni_cod"));
		$unidad->uni_nom->setFormValue($objForm->GetValue("x_uni_nom"));
		$unidad->uni_abr->setFormValue($objForm->GetValue("x_uni_abr"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $unidad;
		$this->LoadRow();
		$unidad->uni_cod->CurrentValue = $unidad->uni_cod->FormValue;
		$unidad->uni_nom->CurrentValue = $unidad->uni_nom->FormValue;
		$unidad->uni_abr->CurrentValue = $unidad->uni_abr->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $unidad;
		$sFilter = $unidad->KeyFilter();

		// Call Row Selecting event
		$unidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$unidad->CurrentFilter = $sFilter;
		$sSql = $unidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$unidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $unidad;
		$unidad->uni_cod->setDbValue($rs->fields('uni_cod'));
		$unidad->uni_nom->setDbValue($rs->fields('uni_nom'));
		$unidad->uni_abr->setDbValue($rs->fields('uni_abr'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $unidad;

		// Initialize URLs
		// Call Row_Rendering event

		$unidad->Row_Rendering();

		// Common render codes for all row types
		// uni_cod

		$unidad->uni_cod->CellCssStyle = ""; $unidad->uni_cod->CellCssClass = "";
		$unidad->uni_cod->CellAttrs = array(); $unidad->uni_cod->ViewAttrs = array(); $unidad->uni_cod->EditAttrs = array();

		// uni_nom
		$unidad->uni_nom->CellCssStyle = ""; $unidad->uni_nom->CellCssClass = "";
		$unidad->uni_nom->CellAttrs = array(); $unidad->uni_nom->ViewAttrs = array(); $unidad->uni_nom->EditAttrs = array();

		// uni_abr
		$unidad->uni_abr->CellCssStyle = ""; $unidad->uni_abr->CellCssClass = "";
		$unidad->uni_abr->CellAttrs = array(); $unidad->uni_abr->ViewAttrs = array(); $unidad->uni_abr->EditAttrs = array();
		if ($unidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// uni_cod
			$unidad->uni_cod->ViewValue = $unidad->uni_cod->CurrentValue;
			$unidad->uni_cod->CssStyle = "";
			$unidad->uni_cod->CssClass = "";
			$unidad->uni_cod->ViewCustomAttributes = "";

			// uni_nom
			$unidad->uni_nom->ViewValue = $unidad->uni_nom->CurrentValue;
			$unidad->uni_nom->CssStyle = "";
			$unidad->uni_nom->CssClass = "";
			$unidad->uni_nom->ViewCustomAttributes = "";

			// uni_abr
			$unidad->uni_abr->ViewValue = $unidad->uni_abr->CurrentValue;
			$unidad->uni_abr->CssStyle = "";
			$unidad->uni_abr->CssClass = "";
			$unidad->uni_abr->ViewCustomAttributes = "";

			// uni_cod
			$unidad->uni_cod->HrefValue = "";
			$unidad->uni_cod->TooltipValue = "";

			// uni_nom
			$unidad->uni_nom->HrefValue = "";
			$unidad->uni_nom->TooltipValue = "";

			// uni_abr
			$unidad->uni_abr->HrefValue = "";
			$unidad->uni_abr->TooltipValue = "";
		} elseif ($unidad->RowType == EW_ROWTYPE_EDIT) { // Edit row

			// uni_cod
			$unidad->uni_cod->EditCustomAttributes = "";
			$unidad->uni_cod->EditValue = $unidad->uni_cod->CurrentValue;
			$unidad->uni_cod->CssStyle = "";
			$unidad->uni_cod->CssClass = "";
			$unidad->uni_cod->ViewCustomAttributes = "";

			// uni_nom
			$unidad->uni_nom->EditCustomAttributes = "";
			$unidad->uni_nom->EditValue = ew_HtmlEncode($unidad->uni_nom->CurrentValue);

			// uni_abr
			$unidad->uni_abr->EditCustomAttributes = "";
			$unidad->uni_abr->EditValue = ew_HtmlEncode($unidad->uni_abr->CurrentValue);

			// Edit refer script
			// uni_cod

			$unidad->uni_cod->HrefValue = "";

			// uni_nom
			$unidad->uni_nom->HrefValue = "";

			// uni_abr
			$unidad->uni_abr->HrefValue = "";
		}

		// Call Row Rendered event
		if ($unidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$unidad->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $unidad;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($unidad->uni_nom->FormValue) && $unidad->uni_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $unidad->uni_nom->FldCaption();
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
		global $conn, $Security, $Language, $unidad;
		$sFilter = $unidad->KeyFilter();
			if ($unidad->uni_nom->CurrentValue <> "") { // Check field with unique index
			$sFilterChk = "(`uni_nom` = '" . ew_AdjustSql($unidad->uni_nom->CurrentValue) . "')";
			$sFilterChk .= " AND NOT (" . $sFilter . ")";
			$unidad->CurrentFilter = $sFilterChk;
			$sSqlChk = $unidad->SQL();
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$rsChk = $conn->Execute($sSqlChk);
			$conn->raiseErrorFn = '';
			if ($rsChk === FALSE) {
				return FALSE;
			} elseif (!$rsChk->EOF) {
				$sIdxErrMsg = str_replace("%f", 'uni_nom', $Language->Phrase("DupIndex"));
				$sIdxErrMsg = str_replace("%v", $unidad->uni_nom->CurrentValue, $sIdxErrMsg);
				$this->setMessage($sIdxErrMsg);				
				$rsChk->Close();
				return FALSE;
			}
			$rsChk->Close();
		}
			if ($unidad->uni_abr->CurrentValue <> "") { // Check field with unique index
			$sFilterChk = "(`uni_abr` = '" . ew_AdjustSql($unidad->uni_abr->CurrentValue) . "')";
			$sFilterChk .= " AND NOT (" . $sFilter . ")";
			$unidad->CurrentFilter = $sFilterChk;
			$sSqlChk = $unidad->SQL();
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$rsChk = $conn->Execute($sSqlChk);
			$conn->raiseErrorFn = '';
			if ($rsChk === FALSE) {
				return FALSE;
			} elseif (!$rsChk->EOF) {
				$sIdxErrMsg = str_replace("%f", 'uni_abr', $Language->Phrase("DupIndex"));
				$sIdxErrMsg = str_replace("%v", $unidad->uni_abr->CurrentValue, $sIdxErrMsg);
				$this->setMessage($sIdxErrMsg);				
				$rsChk->Close();
				return FALSE;
			}
			$rsChk->Close();
		}
		$unidad->CurrentFilter = $sFilter;
		$sSql = $unidad->SQL();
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

			// uni_nom
			$unidad->uni_nom->SetDbValueDef($rsnew, $unidad->uni_nom->CurrentValue, "", FALSE);

			// uni_abr
			$unidad->uni_abr->SetDbValueDef($rsnew, $unidad->uni_abr->CurrentValue, NULL, FALSE);

			// Call Row Updating event
			$bUpdateRow = $unidad->Row_Updating($rsold, $rsnew);
			if ($bUpdateRow) {
				$conn->raiseErrorFn = 'ew_ErrorFn';
				$EditRow = $conn->Execute($unidad->UpdateSQL($rsnew));
				$conn->raiseErrorFn = '';
			} else {
				if ($unidad->CancelMessage <> "") {
					$this->setMessage($unidad->CancelMessage);
					$unidad->CancelMessage = "";
				} else {
					$this->setMessage($Language->Phrase("UpdateCancelled"));
				}
				$EditRow = FALSE;
			}
		}

		// Call Row_Updated event
		if ($EditRow)
			$unidad->Row_Updated($rsold, $rsnew);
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
