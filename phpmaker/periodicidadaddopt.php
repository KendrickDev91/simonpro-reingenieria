<?php
session_start(); // Initialize Session data
ob_start(); // Turn on output buffering
?>
<?php include "ewcfg7.php" ?>
<?php include "ewmysql7.php" ?>
<?php include "phpfn7.php" ?>
<?php include "periodicidadinfo.php" ?>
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
$periodicidad_addopt = new cperiodicidad_addopt();
$Page =& $periodicidad_addopt;

// Page init
$periodicidad_addopt->Page_Init();

// Page main
$periodicidad_addopt->Page_Main();
?>
<script type="text/javascript">
<!--
var periodicidad_addopt = new ew_Page("periodicidad_addopt");

// page properties
periodicidad_addopt.PageID = "addopt"; // page ID
periodicidad_addopt.FormID = "fperiodicidadaddopt"; // form ID
var EW_PAGE_ID = periodicidad_addopt.PageID; // for backward compatibility

// extend page with ValidateForm function
periodicidad_addopt.ValidateForm = function(fobj) {
	return true; // ignore validation
}

//-->
</script>
<?php
if (EW_DEBUG_ENABLED)
	echo ew_DebugMsg();
$periodicidad_addopt->ShowMessage();
?>
<form name="fperiodicidadaddopt" id="fperiodicidadaddopt" action="periodicidadaddopt.php" method="post" onsubmit="return periodicidad_addopt.ValidateForm(this);">
<p>
<input type="hidden" name="t" id="t" value="periodicidad">
<input type="hidden" name="a_addopt" id="a_addopt" value="A">
<table class="ewTableAddOpt">
	<tr>
		<td><?php echo $periodicidad->ipe_nom->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td><span id="el_ipe_nom">
<input type="text" name="x_ipe_nom" id="x_ipe_nom" title="<?php echo $periodicidad->ipe_nom->FldTitle() ?>" size="30" maxlength="100" value="<?php echo $periodicidad->ipe_nom->EditValue ?>"<?php echo $periodicidad->ipe_nom->EditAttributes() ?>>
</span></td>
	</tr>
	<tr>
		<td><?php echo $periodicidad->ipe_dias->FldCaption() ?><?php echo $Language->Phrase("FieldRequiredIndicator") ?></td>
		<td><span id="el_ipe_dias">
<input type="text" name="x_ipe_dias" id="x_ipe_dias" title="<?php echo $periodicidad->ipe_dias->FldTitle() ?>" size="30" value="<?php echo $periodicidad->ipe_dias->EditValue ?>"<?php echo $periodicidad->ipe_dias->EditAttributes() ?>>
</span></td>
	</tr>
</table>
<p>
</form>
<?php
$periodicidad_addopt->Page_Terminate();
?>
<?php

//
// Page class
//
class cperiodicidad_addopt {

	// Page ID
	var $PageID = 'addopt';

	// Table name
	var $TableName = 'periodicidad';

	// Page object name
	var $PageObjName = 'periodicidad_addopt';

	// Page name
	function PageName() {
		return ew_CurrentPage();
	}

	// Page URL
	function PageUrl() {
		$PageUrl = ew_CurrentPage() . "?";
		global $periodicidad;
		if ($periodicidad->UseTokenInUrl) $PageUrl .= "t=" . $periodicidad->TableVar . "&"; // Add page token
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
		global $objForm, $periodicidad;
		if ($periodicidad->UseTokenInUrl) {
			if ($objForm)
				return ($periodicidad->TableVar == $objForm->GetValue("t"));
			if (@$_GET["t"] <> "")
				return ($periodicidad->TableVar == $_GET["t"]);
		} else {
			return TRUE;
		}
	}

	//
	// Page class constructor
	//
	function cperiodicidad_addopt() {
		global $conn, $Language;

		// Language object
		$Language = new cLanguage();

		// Table object (periodicidad)
		$GLOBALS["periodicidad"] = new cperiodicidad();

		// Page ID
		if (!defined("EW_PAGE_ID"))
			define("EW_PAGE_ID", 'addopt', TRUE);

		// Table name (for backward compatibility)
		if (!defined("EW_TABLE_NAME"))
			define("EW_TABLE_NAME", 'periodicidad', TRUE);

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
		global $periodicidad;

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

	//
	// Page main
	//
	function Page_Main() {
		global $objForm, $Language, $gsFormError, $periodicidad;

		// Process form if post back
		if ($objForm->GetValue("a_addopt") <> "") {
			$periodicidad->CurrentAction = $objForm->GetValue("a_addopt"); // Get form action
			$this->LoadFormValues(); // Load form values

			// Validate form
			if (!$this->ValidateForm()) {
				$periodicidad->CurrentAction = "I"; // Form error, reset action
				$this->setMessage($gsFormError);
			}
		} else { // Not post back
			$periodicidad->CurrentAction = "I"; // Display blank record
			$this->LoadDefaultValues(); // Load default values
		}

		// Perform action based on action code
		switch ($periodicidad->CurrentAction) {
			case "I": // Blank record, no action required
				break;
			case "A": // Add new record
				$periodicidad->SendEmail = TRUE; // Send email on add success
				if ($this->AddRow()) { // Add successful
					$XMLDoc = new cXMLDocument("utf-8");
					$XMLDoc->AddRoot("root");
					$XMLDoc->AddRow("result");
					$XMLDoc->AddField("x_ipe_cod", strval($periodicidad->ipe_cod->DbValue));
					$XMLDoc->AddField("x_ipe_nom", strval($periodicidad->ipe_nom->FormValue));
					$XMLDoc->AddField("x_ipe_dias", strval($periodicidad->ipe_dias->FormValue));
					header("Content-Type: text/xml");
					echo $XMLDoc->XML();
					$this->Page_Terminate();
					exit();
				} else {
					$this->RestoreFormValues(); // Add failed, restore form values
				}
		}

		// Render row
		$periodicidad->RowType = EW_ROWTYPE_ADD; // Render add type
		$this->RenderRow();
	}

	// Get upload files
	function GetUploadFiles() {
		global $objForm, $periodicidad;

		// Get upload data
	}

	// Load default values
	function LoadDefaultValues() {
		global $periodicidad;
	}

	// Load form values
	function LoadFormValues() {

		// Load from form
		global $objForm, $periodicidad;
		$periodicidad->ipe_nom->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_ipe_nom")));
		$periodicidad->ipe_dias->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_ipe_dias")));
		$periodicidad->ipe_cod->setFormValue(ew_ConvertFromUtf8($objForm->GetValue("x_ipe_cod")));
	}

	// Restore form values
	function RestoreFormValues() {
		global $objForm, $periodicidad;
		$periodicidad->ipe_cod->CurrentValue = ew_ConvertToUtf8($periodicidad->ipe_cod->FormValue);
		$periodicidad->ipe_nom->CurrentValue = ew_ConvertToUtf8($periodicidad->ipe_nom->FormValue);
		$periodicidad->ipe_dias->CurrentValue = ew_ConvertToUtf8($periodicidad->ipe_dias->FormValue);
	}

	// Load row based on key values
	function LoadRow() {
		global $conn, $Security, $periodicidad;
		$sFilter = $periodicidad->KeyFilter();

		// Call Row Selecting event
		$periodicidad->Row_Selecting($sFilter);

		// Load SQL based on filter
		$periodicidad->CurrentFilter = $sFilter;
		$sSql = $periodicidad->SQL();
		$res = FALSE;
		$rs = ew_LoadRecordset($sSql);
		if ($rs && !$rs->EOF) {
			$res = TRUE;
			$this->LoadRowValues($rs); // Load row values

			// Call Row Selected event
			$periodicidad->Row_Selected($rs);
			$rs->Close();
		}
		return $res;
	}

	// Load row values from recordset
	function LoadRowValues(&$rs) {
		global $conn, $periodicidad;
		$periodicidad->ipe_cod->setDbValue($rs->fields('ipe_cod'));
		$periodicidad->ipe_nom->setDbValue($rs->fields('ipe_nom'));
		$periodicidad->ipe_dias->setDbValue($rs->fields('ipe_dias'));
	}

	// Render row values based on field settings
	function RenderRow() {
		global $conn, $Security, $Language, $periodicidad;

		// Initialize URLs
		// Call Row_Rendering event

		$periodicidad->Row_Rendering();

		// Common render codes for all row types
		// ipe_nom

		$periodicidad->ipe_nom->CellCssStyle = ""; $periodicidad->ipe_nom->CellCssClass = "";
		$periodicidad->ipe_nom->CellAttrs = array(); $periodicidad->ipe_nom->ViewAttrs = array(); $periodicidad->ipe_nom->EditAttrs = array();

		// ipe_dias
		$periodicidad->ipe_dias->CellCssStyle = ""; $periodicidad->ipe_dias->CellCssClass = "";
		$periodicidad->ipe_dias->CellAttrs = array(); $periodicidad->ipe_dias->ViewAttrs = array(); $periodicidad->ipe_dias->EditAttrs = array();
		if ($periodicidad->RowType == EW_ROWTYPE_VIEW) { // View row

			// ipe_cod
			$periodicidad->ipe_cod->ViewValue = $periodicidad->ipe_cod->CurrentValue;
			$periodicidad->ipe_cod->CssStyle = "";
			$periodicidad->ipe_cod->CssClass = "";
			$periodicidad->ipe_cod->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->ViewValue = $periodicidad->ipe_nom->CurrentValue;
			$periodicidad->ipe_nom->CssStyle = "";
			$periodicidad->ipe_nom->CssClass = "";
			$periodicidad->ipe_nom->ViewCustomAttributes = "";

			// ipe_dias
			$periodicidad->ipe_dias->ViewValue = $periodicidad->ipe_dias->CurrentValue;
			$periodicidad->ipe_dias->ViewValue = ew_FormatNumber($periodicidad->ipe_dias->ViewValue, 0, -2, -2, -2);
			$periodicidad->ipe_dias->CssStyle = "";
			$periodicidad->ipe_dias->CssClass = "";
			$periodicidad->ipe_dias->ViewCustomAttributes = "";

			// ipe_nom
			$periodicidad->ipe_nom->HrefValue = "";
			$periodicidad->ipe_nom->TooltipValue = "";

			// ipe_dias
			$periodicidad->ipe_dias->HrefValue = "";
			$periodicidad->ipe_dias->TooltipValue = "";
		} elseif ($periodicidad->RowType == EW_ROWTYPE_ADD) { // Add row

			// ipe_nom
			$periodicidad->ipe_nom->EditCustomAttributes = "";
			$periodicidad->ipe_nom->EditValue = ew_HtmlEncode($periodicidad->ipe_nom->CurrentValue);

			// ipe_dias
			$periodicidad->ipe_dias->EditCustomAttributes = "";
			$periodicidad->ipe_dias->EditValue = ew_HtmlEncode($periodicidad->ipe_dias->CurrentValue);
		}

		// Call Row Rendered event
		if ($periodicidad->RowType <> EW_ROWTYPE_AGGREGATEINIT)
			$periodicidad->Row_Rendered();
	}

	// Validate form
	function ValidateForm() {
		global $Language, $gsFormError, $periodicidad;

		// Initialize form error message
		$gsFormError = "";
		if (!is_null($periodicidad->ipe_nom->FormValue) && $periodicidad->ipe_nom->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $periodicidad->ipe_nom->FldCaption();
		}
		if (!is_null($periodicidad->ipe_dias->FormValue) && $periodicidad->ipe_dias->FormValue == "") {
			$gsFormError .= ($gsFormError <> "") ? "<br>" : "";
			$gsFormError .= $Language->Phrase("EnterRequiredField") . " - " . $periodicidad->ipe_dias->FldCaption();
		}
		if (!ew_CheckInteger($periodicidad->ipe_dias->FormValue)) {
			if ($gsFormError <> "") $gsFormError .= "<br>";
			$gsFormError .= $periodicidad->ipe_dias->FldErrMsg();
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
		global $conn, $Language, $Security, $periodicidad;
		$rsnew = array();

		// ipe_nom
		$periodicidad->ipe_nom->SetDbValueDef($rsnew, $periodicidad->ipe_nom->CurrentValue, "", FALSE);

		// ipe_dias
		$periodicidad->ipe_dias->SetDbValueDef($rsnew, $periodicidad->ipe_dias->CurrentValue, 0, FALSE);

		// Call Row Inserting event
		$bInsertRow = $periodicidad->Row_Inserting($rsnew);
		if ($bInsertRow) {
			$conn->raiseErrorFn = 'ew_ErrorFn';
			$AddRow = $conn->Execute($periodicidad->InsertSQL($rsnew));
			$conn->raiseErrorFn = '';
		} else {
			if ($periodicidad->CancelMessage <> "") {
				$this->setMessage($periodicidad->CancelMessage);
				$periodicidad->CancelMessage = "";
			} else {
				$this->setMessage($Language->Phrase("InsertCancelled"));
			}
			$AddRow = FALSE;
		}
		if ($AddRow) {
			$periodicidad->ipe_cod->setDbValue($conn->Insert_ID());
			$rsnew['ipe_cod'] = $periodicidad->ipe_cod->DbValue;

			// Call Row Inserted event
			$periodicidad->Row_Inserted($rsnew);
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

	// Custom validate event
	// Form Custom Validate event
	function Form_CustomValidate(&$CustomError) {

		// Return error message in CustomError
		return TRUE;
	}
}
?>
