<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "beneficiario_tipoinfo.php" ?>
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
$beneficiario_tipo_add = new cbeneficiario_tipo_add();
$Page =& $beneficiario_tipo_add;

// Page init
$beneficiario_tipo_add->Page_Init();

// Page main
$beneficiario_tipo_add->Page_Main();
?>
<?php include "header.php" ?>
<script type="text/javascript">
<!--

// Create page object
var beneficiario_tipo_add = new ew_Page("beneficiario_tipo_add");

// page properties
beneficiario_tipo_add.PageID = "add"; // page ID
beneficiario_tipo_add.FormID = "fbeneficiario_tipoadd"; // form ID
var EW_PAGE_ID = beneficiario_tipo_add.PageID; // for backward compatibility

// extend page with ValidateForm function
beneficiario_tipo_add.ValidateForm = function(fobj) {
	ew_PostAutoSuggest(fobj);
	if (!this.ValidateRequired)
		return true; // ignore validation
	if (fobj.a_confirm && fobj.a_confirm.value == "F")
		return true;
	var i, elm, aelm, infix;
	var rowcnt = (fobj.key_count) ? Number(fobj.key_count.value) : 1;
	for (i=0; i<rowcnt; i++) {
		infix = (fobj.key_count) ? String(i+1) : "";
		elm = fobj.elements["x" + infix + "_bet_nom"];
		if (elm && !ew_HasValue(elm))
			return ew_OnError(this, elm, ewLanguage.Phrase("EnterRequiredField") + " - <?php echo ew_JsEncode2($beneficiario_tipo->bet_nom->FldCaption()) ?>");

		// Call Form Custom Validate event
		if (!this.Form_CustomValidate(fobj)) return false;
	}
	return true;
}

// extend page with Form_CustomValidate function
beneficiario_tipo_add.Form_CustomValidate =  
 function(fobj) { // DO NOT CHANGE THIS LINE!

 	// Your custom validation code here, return false if invalid. 
 	return true;
 }
<?php if (EW_CLIENT_VALIDATE) { ?>
beneficiario_tipo_add.ValidateRequired = true; // uses JavaScript validation
<?php } else { ?>
beneficiario_tipo_add.ValidateRequired = false; // no JavaScript validation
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
<p><span class="phpmaker"><?php echo $Language->Phrase("Add") ?>&nbsp;<?php echo $Language->Phrase("TblTypeTABLE") ?><?php echo $beneficiario_tipo->TableCaption() ?><br><br>
<a href="<?php echo $beneficiario_tipo->getReturnUrl() ?>"><?php echo $Language->Phrase("GoBack") ?></a></span></p>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$beneficiario_tipo_add->ShowMessage();
?>
<form name="fbeneficiario_tipoadd" id="fbeneficiario_tipoadd" action="<?php echo ew_CurrentPage() ?>" method="post" onsubmit="return beneficiario_tipo_add.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="beneficiario_tipo">
<input type="hidden" name="a_add" id="a_add" value="A">
<table cellspacing="0" class="ewGrid"><tr><td class="ewGridContent">
<div class="ewGridMiddlePanel">
<table cellspacing="0" class="ewTable">
<?php if ($beneficiario_tipo->bet_nom->Visible) { // bet_nom ?>
	<tr<?php echo $beneficiario_tipo->bet_nom->RowAttributes ?>>
		<td class="ewTableHeader"><?php echo $beneficiario_tipo->bet_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td<?php echo $beneficiario_tipo->bet_nom->CellAttributes() ?>><span id="el_bet_nom">
<input type="text" name="x_bet_nom" id="x_bet_nom" title="<?php echo $beneficiario_tipo->bet_nom->FldTitle() ?>" size="30" maxlength="150" value="<?php echo $beneficiario_tipo->bet_nom->EditValue ?>"<?php echo $beneficiario_tipo->bet_nom->EditAttributes() ?>>
</span><?php echo $beneficiario_tipo->bet_nom->CustomMsg ?></td>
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
$beneficiario_tipo_add->Page_Terminate();
?>
<?php

//
// Page class
//
class cbeneficiario_tipo_add {

	// Page ID
	var $PageID = 'add';

	// Table name
	var $TableName = 'beneficiario_tipo';

	// Page object name
	var $PageObjName = 'beneficiario_tipo_add';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $beneficiario_tipo;
		if ($beneficiario_tipo->UseTokenInUrl) $PageUrl .= "t=" . $beneficiario_tipo->TableVar . "&"; // Add page token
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
		global $objForm, $beneficiario_tipo;
		if ($beneficiario_tipo->UseTokenInUrl) {
			if ($objForm)
				return ($beneficiario_tipo->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($beneficiario_tipo->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cbeneficiario_tipo_add() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (beneficiario_tipo)
		$GLOBALS["beneficiario_tipo"] = new cbeneficiario_tipo();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'add', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'beneficiario_tipo', TRUE);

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
		global $beneficiario_tipo;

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
		global $objForm, $Language, $gsFormError, $beneficiario_tipo;

		// Load key values from QueryString
		$bCopy = TRUE;
		if (@$_GET["bet_cod"] != "") {
		  $beneficiario_tipo->bet_cod->setQueryStringValue($_GET["bet_cod"]);
		} else {
		  $bCopy = FALSE;
		}

		// Process form if post back
		if (@$_POST["a_add"] <> "") {
		   $beneficiario_tipo->CurrentAction = $_POST["a_add"]; // Get form action
		  $this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$beneficiario_tipo->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
		  if ($bCopy) {
		    $beneficiario_tipo->CurrentAction = "C"; // Copy record
		  } else {
		    $beneficiario_tipo->CurrentAction = "I"; // Display blank record
		    $this->LoadDefaultValues(); // Load default values
		  }
		}

		// Perform action based on action code
		switch ($beneficiario_tipo->CurrentAction) {
		  case "I": // Blank record, no action required
				break;
		  case "C": // Copy an existing record
		   if (!$this->LoadRow()) { // Load record based on key
		      $this->setMessage($Language->Phrase("NoRecord")); // No record found
		      $this->Page_Terminate("beneficiario_tipolist.php"); // No matching record, return to list
		    }
				break;
		  case "A": // ' Add new record
				$beneficiario_tipo->SendEmail = TRUE; // Send email on add success
		    if ($this->AddRow()) { // Add successful
		      $this->setMessage($Language->Phrase("AddSuccess")); // Set up success message
					$sReturnUrl = $beneficiario_tipo->getReturnUrl();
					$this->Page_Terminate($sReturnUrl); // Clean up and return
		    } else {
		      $this->RestoreFormValues(); // Add failed, restore form values
		    }
		}

		// Render row based on row type
		$beneficiario_tipo->RowType = EW_ROWTYPE_ADD;  // Render add type

		// Render row
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $beneficiario_tipo;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $beneficiario_tipo;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $beneficiario_tipo;
		$beneficiario_tipo->bet_nom->setFormValue($objForm->GetValue("x_bet_nom"));
		$beneficiario_tipo->bet_cod->setFormValue($objForm->GetValue("x_bet_cod"));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $beneficiario_tipo;
		$beneficiario_tipo->bet_cod->CurrentValue = $beneficiario_tipo->bet_cod->FormValue;
		$beneficiario_tipo->bet_nom->CurrentValue = $beneficiario_tipo->bet_nom->FormValue;
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $beneficiario_tipo;
		$sFilter = $beneficiario_tipo->KeyFilter();

		// Call Row Selecting event
		$beneficiario_tipo->Row_Selecting($sFilter);

		// Load SQL based on filter
		$beneficiario_tipo->CurrentFilter = $sFilter;
		$sSql = $beneficiario_tipo->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$beneficiario_tipo->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $beneficiario_tipo;
		$beneficiario_tipo->bet_cod->setDbValue($rs->fields('bet_cod'));
		$beneficiario_tipo->bet_nom->setDbValue($rs->fields('bet_nom'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $beneficiario_tipo;

		// Initialize URLs
		// Call Row_Rendering event

		$beneficiario_tipo->Row_Rendering();

		// Common render codes for all row types
		// bet_nom

		$beneficiario_tipo->bet_nom->CellCssStyle = ""; $beneficiario_tipo->bet_nom->CellCssClass = "";
		$beneficiario_tipo->bet_nom->CellAttrs = array(); $beneficiario_tipo->bet_nom->ViewAttrs = array(); $beneficiario_tipo->bet_nom->EditAttrs = array();
		if ($beneficiario_tipo->RowType == EW_ROWTYPE_VIEW) { // View row

			// bet_cod
			$beneficiario_tipo->bet_cod->ViewValue = $beneficiario_tipo->bet_cod->CurrentValue;
			$beneficiario_tipo->bet_cod->CssStyle = "";
			$beneficiario_tipo->bet_cod->CssClass = "";
			$beneficiario_tipo->bet_cod->ViewCustomAttributes = "";

			// bet_nom
			$beneficiario_tipo->bet_nom->ViewValue = $beneficiario_tipo->bet_nom->CurrentValue;
			$beneficiario_tipo->bet_nom->CssStyle = "";
			$beneficiario_tipo->bet_nom->CssClass = "";
			$beneficiario_tipo->bet_nom->ViewCustomAttributes = "";

			// bet_nom
			$beneficiario_tipo->bet_nom->HrefValue = "";
			$beneficiario_tipo->bet_nom->TooltipValue = "";
		} elseif ($beneficiario_tipo->RowType == EW_ROWTYPE_ADD) { // Add row

			// bet_nom
			$beneficiario_tipo->bet_nom->EditCustomAttributes = "";
			$beneficiario_tipo->bet_nom->EditValue = ew_HtmlEncode($beneficiario_tipo->bet_nom->CurrentValue);
		}

		// Call Row Rendered event
		if ($beneficiario_tipo->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$beneficiario_tipo->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $beneficiario_tipo;

		// Initialize form error message
		$gsFormError = "";

		// Check if validation required
		if (!EW_SERVER_VALIDATE)
			return ($gsFormError == "");
		if (!is_null($beneficiario_tipo->bet_nom->FormValue) && $beneficiario_tipo->bet_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $beneficiario_tipo->bet_nom->FldCaption();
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
		global $conn, $Language, $Security, $beneficiario_tipo;
		$rsnew = array();

		// bet_nom
		$beneficiario_tipo->bet_nom->SetDbValueDef($rsnew, $beneficiario_tipo->bet_nom->CurrentValue, "", FALSE);

		// Call Row Inserting event
		$bInsertRow = $beneficiario_tipo->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($beneficiario_tipo->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($beneficiario_tipo->CancelMessage <> "") {
				$this->setMessage($beneficiario_tipo->CancelMessage);
				$beneficiario_tipo->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$beneficiario_tipo->bet_cod->setDbValue($conn->Insert_ID());
			$rsnew['bet_cod'] = $beneficiario_tipo->bet_cod->DbValue;

			// Call Row Inserted event
			$beneficiario_tipo->Row_Inserted($rsnew);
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
