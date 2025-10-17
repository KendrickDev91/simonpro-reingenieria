<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "financiamiento_tipoinfo.php" ?>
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
$financiamiento_tipo_add = new cfinanciamiento_tipo_add();
$Page =& $financiamiento_tipo_add;

// Page init
$financiamiento_tipo_add->Page_Init();

// Page main
$financiamiento_tipo_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var financiamiento_tipo_add = new ew_Page("financiamiento_tipo_add");

// page properties
financiamiento_tipo_add.PageID = "add"; // page ID
financiamiento_tipo_add.FormID = "ffinanciamiento_tipoadd"; // form ID
var EW_PAGE_ID = financiamiento_tipo_add.PageID; // for backward compatibility

// extend page with ValidateForm function
financiamiento_tipo_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_fti_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($financiamiento_tipo->fti_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
financiamiento_tipo_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
financiamiento_tipo_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
financiamiento_tipo_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $financiamiento_tipo->TableCaption() ?><br><br>
<a href="<?php echo $financiamiento_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$financiamiento_tipo_add->ShowMessage();
?>
<form name="ffinanciamiento_tipoadd" id="ffinanciamiento_tipoadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return financiamiento_tipo_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="financiamiento_tipo">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($financiamiento_tipo->fti_nom->Visible) { // fti_nom ?>
	<tr<?php echo $financiamiento_tipo->fti_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $financiamiento_tipo->fti_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $financiamiento_tipo->fti_nom->CellAttributes() ?>><span id="el_fti_nom">
<input type="text" name="x_fti_nom" id="x_fti_nom" title="<?php echo $financiamiento_tipo->fti_nom->FldTitle() ?>" size="30" maxlength="29" value="<?php echo $financiamiento_tipo->fti_nom->EditValue ?>"<?php echo $financiamiento_tipo->fti_nom->EditAttributes() ?>>
</span><?php echo $financiamiento_tipo->fti_nom->CustomMsg ?></td>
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
$financiamiento_tipo_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cfinanciamiento_tipo_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'financiamiento_tipo';

	// Page object name
	var $PageObjName = 'financiamiento_tipo_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $financiamiento_tipo;
		if ($financiamiento_tipo->UseTokenInUrl) $PageUrl .= "t=" . $financiamiento_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $financiamiento_tipo;
		if ($financiamiento_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($financiamiento_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($financiamiento_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cfinanciamiento_tipo_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (financiamiento_tipo)
		$GLOBALS["financiamiento_tipo"] = new cfinanciamiento_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'financiamiento_tipo', TRUE);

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
		global $financiamiento_tipo;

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
		global $objForm, $Language, $gsFormError, $financiamiento_tipo;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["fti_cod"] != "") {
		  $financiamiento_tipo->fti_cod->setQueryStringValue($_GET["fti_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $financiamiento_tipo->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$financiamiento_tipo->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $financiamiento_tipo->CurrentAction = "C"; // Copy record
		  } else {
		    $financiamiento_tipo->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($financiamiento_tipo->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("financiamiento_tipolist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$financiamiento_tipo->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $financiamiento_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$financiamiento_tipo->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $financiamiento_tipo;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $financiamiento_tipo;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $financiamiento_tipo;
		$financiamiento_tipo->fti_nom->setFormValue($objForm->GetValue("x_fti_nom"));
		$financiamiento_tipo->fti_cod->setFormValue($objForm->GetValue("x_fti_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $financiamiento_tipo;
		$financiamiento_tipo->fti_cod->CurrentValue = $financiamiento_tipo->fti_cod->FormValue;
		$financiamiento_tipo->fti_nom->CurrentValue = $financiamiento_tipo->fti_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $financiamiento_tipo;
		$sFilter = $financiamiento_tipo->KeyFilter();

		// Call Row Selecting event
		$financiamiento_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$financiamiento_tipo->CurrentFilter = $sFilter;
		$sSql = $financiamiento_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$financiamiento_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $financiamiento_tipo;
		$financiamiento_tipo->fti_cod->setDbValue($rs->fields('fti_cod'));
		$financiamiento_tipo->fti_nom->setDbValue($rs->fields('fti_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $financiamiento_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$financiamiento_tipo->Row_Rendering();

		// Common render codes for all row types
		// fti_nom

		$financiamiento_tipo->fti_nom->CellCssStyle = ""; $financiamiento_tipo->fti_nom->CellCssClass = "";
		$financiamiento_tipo->fti_nom->CellAttrs = array(); $financiamiento_tipo->fti_nom->ViewAttrs = array(); $financiamiento_tipo->fti_nom->EditAttrs = array();
		if ($financiamiento_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// fti_cod
			$financiamiento_tipo->fti_cod->ViewValue = $financiamiento_tipo->fti_cod->CurrentValue;
			$financiamiento_tipo->fti_cod->CssStyle = "";
			$financiamiento_tipo->fti_cod->CssClass = "";
			$financiamiento_tipo->fti_cod->ViewCustomAttributes = "";

			// fti_nom
			$financiamiento_tipo->fti_nom->ViewValue = $financiamiento_tipo->fti_nom->CurrentValue;
			$financiamiento_tipo->fti_nom->CssStyle = "";
			$financiamiento_tipo->fti_nom->CssClass = "";
			$financiamiento_tipo->fti_nom->ViewCustomAttributes = "";

			// fti_nom
			$financiamiento_tipo->fti_nom->HrefValue = "";
			$financiamiento_tipo->fti_nom->TooltipValue = "";
		} elseif ($financiamiento_tipo->RowType == EW_ROWTYPE_ADD) { // Add row

			// fti_nom
			$financiamiento_tipo->fti_nom->EditCustomAttributes = "";
			$financiamiento_tipo->fti_nom->EditValue = ew_HtmlEncode($financiamiento_tipo->fti_nom->CurrentValue);
		}

		// Call Row Rendered event
		if ($financiamiento_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$financiamiento_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $financiamiento_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($financiamiento_tipo->fti_nom->FormValue) && $financiamiento_tipo->fti_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $financiamiento_tipo->fti_nom->FldCaption();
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
		global $conn, $Language, $Security, $financiamiento_tipo;
		$rsnew = array();

		// fti_nom
		$financiamiento_tipo->fti_nom->SetDbValueDef($rsnew, $financiamiento_tipo->fti_nom->CurrentValue, "", FALSE);

		// Call Row Inserting event
		$bInsertRow = $financiamiento_tipo->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($financiamiento_tipo->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($financiamiento_tipo->CancelMessage <> "") {
				$this->setMessage($financiamiento_tipo->CancelMessage);
				$financiamiento_tipo->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$financiamiento_tipo->fti_cod->setDbValue($conn->Insert_ID());
			$rsnew['fti_cod'] = $financiamiento_tipo->fti_cod->DbValue;

			// Call Row Inserted event
			$financiamiento_tipo->Row_Inserted($rsnew);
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
