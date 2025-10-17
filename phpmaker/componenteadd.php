<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "componenteinfo.php" ?>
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
$componente_add = new ccomponente_add();
$Page =& $componente_add;

// Page init
$componente_add->Page_Init();

// Page main
$componente_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var componente_add = new ew_Page("componente_add");

// page properties
componente_add.PageID = "add"; // page ID
componente_add.FormID = "fcomponenteadd"; // form ID
var EW_PAGE_ID = componente_add.PageID; // for backward compatibility

// extend page with ValidateForm function
componente_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_cmp_fin"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($componente->cmp_fin->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_cmp_fin"];
		if (elm && !ew_CheckDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($componente->cmp_fin->FldErrMsg()) ?>");
		elm = fobj.elements["x" + infix + "_cmp_ffi"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($componente->cmp_ffi->FldCaption()) ?>");
		elm = fobj.elements["x" + infix + "_cmp_ffi"];
		if (elm && !ew_CheckDate(elm.value))
			return ew_OnError(this, elm, "<?php echo ew_JsEncode2($componente->cmp_ffi->FldErrMsg()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
componente_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
componente_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
componente_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $componente->TableCaption() ?><br><br>
<a href="<?php echo $componente->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$componente_add->ShowMessage();
?>
<form name="fcomponenteadd" id="fcomponenteadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return componente_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="componente">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($componente->cmp_nom->Visible) { // cmp_nom ?>
	<tr<?php echo $componente->cmp_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_nom->FldCaption() ?></td>
		<td<?php echo $componente->cmp_nom->CellAttributes() ?>><span id="el_cmp_nom">
<input type="text" name="x_cmp_nom" id="x_cmp_nom" title="<?php echo $componente->cmp_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $componente->cmp_nom->EditValue ?>"<?php echo $componente->cmp_nom->EditAttributes() ?>>
</span><?php echo $componente->cmp_nom->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_obs->Visible) { // cmp_obs ?>
	<tr<?php echo $componente->cmp_obs->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_obs->FldCaption() ?></td>
		<td<?php echo $componente->cmp_obs->CellAttributes() ?>><span id="el_cmp_obs">
<input type="text" name="x_cmp_obs" id="x_cmp_obs" title="<?php echo $componente->cmp_obs->FldTitle() ?>" size="30" maxlength="255" value="<?php echo $componente->cmp_obs->EditValue ?>"<?php echo $componente->cmp_obs->EditAttributes() ?>>
</span><?php echo $componente->cmp_obs->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_fin->Visible) { // cmp_fin ?>
	<tr<?php echo $componente->cmp_fin->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_fin->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $componente->cmp_fin->CellAttributes() ?>><span id="el_cmp_fin">
<input type="text" name="x_cmp_fin" id="x_cmp_fin" title="<?php echo $componente->cmp_fin->FldTitle() ?>" value="<?php echo $componente->cmp_fin->EditValue ?>"<?php echo $componente->cmp_fin->EditAttributes() ?>>
</span><?php echo $componente->cmp_fin->CustomMsg ?></td>
	</tr>
<?php } ?>
<?php if ($componente->cmp_ffi->Visible) { // cmp_ffi ?>
	<tr<?php echo $componente->cmp_ffi->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $componente->cmp_ffi->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $componente->cmp_ffi->CellAttributes() ?>><span id="el_cmp_ffi">
<input type="text" name="x_cmp_ffi" id="x_cmp_ffi" title="<?php echo $componente->cmp_ffi->FldTitle() ?>" value="<?php echo $componente->cmp_ffi->EditValue ?>"<?php echo $componente->cmp_ffi->EditAttributes() ?>>
</span><?php echo $componente->cmp_ffi->CustomMsg ?></td>
	</tr>
<?php } ?>
</table>
</div>
</td></tr></table>
<p>
<input type="submit" name="btnAction" id="btnAction" value="<?php echo ew_BtnCaption($Language->Phrase("AddBtn")) ?>">
</form>
<script language="JavaScript" type="text/javascript">
<!--

// Write your table-specific startup script here
// document.write("page loaded");
//-->

</script>
<?php include "footer.php" ?>
<?php
$componente_add->Page_Terminate();
?>
<?php

//
// Page class
//
class ccomponente_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'componente';

	// Page object name
	var $PageObjName = 'componente_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $componente;
		if ($componente->UseTokenInUrl) $PageUrl .= "t=" . $componente->TableVar . "&"; // Add page token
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
		global $objForm, $componente;
		if ($componente->UseTokenInUrl) {
			if ($objForm)
				return ($componente->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($componente->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function ccomponente_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (componente)
		$GLOBALS["componente"] = new ccomponente();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'componente', TRUE);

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
		global $componente;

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
	var $sDbMasterFilter = "";
	var $sDbDetailFilter = "";
	var $lPriv = 0;

	// 
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $componente;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["cmp_cod"] != "") {
		  $componente->cmp_cod->setQueryStringValue($_GET["cmp_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $componente->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$componente->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $componente->CurrentAction = "C"; // Copy record
		  } else {
		    $componente->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($componente->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("componentelist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$componente->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $componente->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$componente->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $componente;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $componente;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $componente;
		$componente->cmp_nom->setFormValue($objForm->GetValue("x_cmp_nom"));
		$componente->cmp_obs->setFormValue($objForm->GetValue("x_cmp_obs"));
		$componente->cmp_fin->setFormValue($objForm->GetValue("x_cmp_fin"));
		$componente->cmp_fin->CurrentValue = ew_UnFormatDateTime($componente->cmp_fin->CurrentValue, 5);
		$componente->cmp_ffi->setFormValue($objForm->GetValue("x_cmp_ffi"));
		$componente->cmp_ffi->CurrentValue = ew_UnFormatDateTime($componente->cmp_ffi->CurrentValue, 5);
		$componente->cmp_cod->setFormValue($objForm->GetValue("x_cmp_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $componente;
		$componente->cmp_cod->CurrentValue = $componente->cmp_cod->FormValue;
		$componente->cmp_nom->CurrentValue = $componente->cmp_nom->FormValue;
		$componente->cmp_obs->CurrentValue = $componente->cmp_obs->FormValue;
		$componente->cmp_fin->CurrentValue = $componente->cmp_fin->FormValue;
		$componente->cmp_fin->CurrentValue = ew_UnFormatDateTime($componente->cmp_fin->CurrentValue, 5);
		$componente->cmp_ffi->CurrentValue = $componente->cmp_ffi->FormValue;
		$componente->cmp_ffi->CurrentValue = ew_UnFormatDateTime($componente->cmp_ffi->CurrentValue, 5);
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $componente;
		$sFilter = $componente->KeyFilter();

		// Call Row Selecting event
		$componente->Row_Selecting($sFilter);

		// Load SQL based on filter
		$componente->CurrentFilter = $sFilter;
		$sSql = $componente->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$componente->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $componente;
		$componente->cmp_cod->setDbValue($rs->fields('cmp_cod'));
		$componente->cmp_nom->setDbValue($rs->fields('cmp_nom'));
		$componente->cmp_obs->setDbValue($rs->fields('cmp_obs'));
		$componente->cmp_fin->setDbValue($rs->fields('cmp_fin'));
		$componente->cmp_ffi->setDbValue($rs->fields('cmp_ffi'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $componente;

		// Initialize URLs
		// Call Row_Rendering event

		$componente->Row_Rendering();

		// Common render codes for all row types
		// cmp_nom

		$componente->cmp_nom->CellCssStyle = ""; $componente->cmp_nom->CellCssClass = "";
		$componente->cmp_nom->CellAttrs = array(); $componente->cmp_nom->ViewAttrs = array(); $componente->cmp_nom->EditAttrs = array();

		// cmp_obs
		$componente->cmp_obs->CellCssStyle = ""; $componente->cmp_obs->CellCssClass = "";
		$componente->cmp_obs->CellAttrs = array(); $componente->cmp_obs->ViewAttrs = array(); $componente->cmp_obs->EditAttrs = array();

		// cmp_fin
		$componente->cmp_fin->CellCssStyle = ""; $componente->cmp_fin->CellCssClass = "";
		$componente->cmp_fin->CellAttrs = array(); $componente->cmp_fin->ViewAttrs = array(); $componente->cmp_fin->EditAttrs = array();

		// cmp_ffi
		$componente->cmp_ffi->CellCssStyle = ""; $componente->cmp_ffi->CellCssClass = "";
		$componente->cmp_ffi->CellAttrs = array(); $componente->cmp_ffi->ViewAttrs = array(); $componente->cmp_ffi->EditAttrs = array();
		if ($componente->RowType == EW_ROWTYPE_VIEW) { // View row

			// cmp_cod
			$componente->cmp_cod->ViewValue = $componente->cmp_cod->CurrentValue;
			$componente->cmp_cod->CssStyle = "";
			$componente->cmp_cod->CssClass = "";
			$componente->cmp_cod->ViewCustomAttributes = "";

			// cmp_nom
			$componente->cmp_nom->ViewValue = $componente->cmp_nom->CurrentValue;
			$componente->cmp_nom->CssStyle = "";
			$componente->cmp_nom->CssClass = "";
			$componente->cmp_nom->ViewCustomAttributes = "";

			// cmp_obs
			$componente->cmp_obs->ViewValue = $componente->cmp_obs->CurrentValue;
			$componente->cmp_obs->CssStyle = "";
			$componente->cmp_obs->CssClass = "";
			$componente->cmp_obs->ViewCustomAttributes = "";

			// cmp_fin
			$componente->cmp_fin->ViewValue = $componente->cmp_fin->CurrentValue;
			$componente->cmp_fin->ViewValue = ew_FormatDateTime($componente->cmp_fin->ViewValue, 5);
			$componente->cmp_fin->CssStyle = "";
			$componente->cmp_fin->CssClass = "";
			$componente->cmp_fin->ViewCustomAttributes = "";

			// cmp_ffi
			$componente->cmp_ffi->ViewValue = $componente->cmp_ffi->CurrentValue;
			$componente->cmp_ffi->ViewValue = ew_FormatDateTime($componente->cmp_ffi->ViewValue, 5);
			$componente->cmp_ffi->CssStyle = "";
			$componente->cmp_ffi->CssClass = "";
			$componente->cmp_ffi->ViewCustomAttributes = "";

			// cmp_nom
			$componente->cmp_nom->HrefValue = "";
			$componente->cmp_nom->TooltipValue = "";

			// cmp_obs
			$componente->cmp_obs->HrefValue = "";
			$componente->cmp_obs->TooltipValue = "";

			// cmp_fin
			$componente->cmp_fin->HrefValue = "";
			$componente->cmp_fin->TooltipValue = "";

			// cmp_ffi
			$componente->cmp_ffi->HrefValue = "";
			$componente->cmp_ffi->TooltipValue = "";
		} elseif ($componente->RowType == EW_ROWTYPE_ADD) { // Add row

			// cmp_nom
			$componente->cmp_nom->EditCustomAttributes = "";
			$componente->cmp_nom->EditValue = ew_HtmlEncode($componente->cmp_nom->CurrentValue);

			// cmp_obs
			$componente->cmp_obs->EditCustomAttributes = "";
			$componente->cmp_obs->EditValue = ew_HtmlEncode($componente->cmp_obs->CurrentValue);

			// cmp_fin
			$componente->cmp_fin->EditCustomAttributes = "";
			$componente->cmp_fin->EditValue = ew_HtmlEncode(ew_FormatDateTime($componente->cmp_fin->CurrentValue, 5));

			// cmp_ffi
			$componente->cmp_ffi->EditCustomAttributes = "";
			$componente->cmp_ffi->EditValue = ew_HtmlEncode(ew_FormatDateTime($componente->cmp_ffi->CurrentValue, 5));
		}

		// Call Row Rendered event
		if ($componente->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$componente->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $componente;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($componente->cmp_fin->FormValue) && $componente->cmp_fin->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $componente->cmp_fin->FldCaption();
		}
		if (!ew_CheckDate($componente->cmp_fin->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $componente->cmp_fin->FldErrMsg();
		}
		if (!is_null($componente->cmp_ffi->FormValue) && $componente->cmp_ffi->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $componente->cmp_ffi->FldCaption();
		}
		if (!ew_CheckDate($componente->cmp_ffi->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $componente->cmp_ffi->FldErrMsg();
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

	// Add record
	function AddRow() {
		global $conn, $Language, $Security, $componente;
		$rsnew = array();

		// cmp_nom
		$componente->cmp_nom->SetDbValueDef($rsnew, $componente->cmp_nom->CurrentValue, NULL, FALSE);

		// cmp_obs
		$componente->cmp_obs->SetDbValueDef($rsnew, $componente->cmp_obs->CurrentValue, NULL, FALSE);

		// cmp_fin
		$componente->cmp_fin->SetDbValueDef($rsnew, ew_UnFormatDateTime($componente->cmp_fin->CurrentValue, 5, FALSE), ew_CurrentDate());

		// cmp_ffi
		$componente->cmp_ffi->SetDbValueDef($rsnew, ew_UnFormatDateTime($componente->cmp_ffi->CurrentValue, 5, FALSE), ew_CurrentDate());

		// Call Row Inserting event
		$bInsertRow = $componente->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($componente->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($componente->CancelMessage <> "") {
				$this->setMessage($componente->CancelMessage);
				$componente->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$componente->cmp_cod->setDbValue($conn->Insert_ID());
			$rsnew['cmp_cod'] = $componente->cmp_cod->DbValue;

			// Call Row Inserted event
			$componente->Row_Inserted($rsnew);
		}
		return $AddRow;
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
